/**
 * Sastreria — País del visitante desde el navegador.
 *
 * Se usa como respaldo cuando el servidor no puede determinar el país de la
 * petición (IP privada/local en localhost o Docker, o una VPN que solo afecta
 * al navegador). Consulta la IP de salida real del navegador y la guarda en
 * la cookie sastreria_browser_country; si el país resuelto cambia, recarga una
 * vez. Si el servidor ya detectó un país extranjero, se respeta ese resultado.
 */
(function () {
  'use strict';

  var config = window.sastreriaGeo;
  if (!config || !config.cookieName || !Array.isArray(config.endpoints) || !config.endpoints.length) {
    return;
  }
  if (!window.fetch || typeof window.AbortController === 'undefined') {
    return;
  }

  // Override local de pruebas (?sastreria_pais=US): no detectar ni recargar.
  if (config.forced && /^[A-Z]{2}$/.test(String(config.forced).toUpperCase())) {
    return;
  }

  var cookieName = config.cookieName;
  var endpoints = config.endpoints;
  var resolvedCountry = String(config.country || '').toUpperCase();
  var serverCountry = String(config.serverCountry || '').toUpperCase();
  var domestic = Array.isArray(config.domesticCountries)
    ? config.domesticCountries.map(function (country) {
        return String(country).toUpperCase();
      })
    : [];
  var cooldown = Number(config.reloadCooldown) || 30000;
  var guardKey = 'sastreriaGeoReload:' + cookieName;
  var geoDiag = [];

  function sendGeoLog(payload) {
    if (!config.debug || !config.logUrl) {
      return;
    }
    try {
      var fd = new FormData();
      fd.append('action', 'sastreria_geo_log');
      fd.append('nonce', config.logNonce || '');
      fd.append('data', JSON.stringify(payload));
      if (navigator.sendBeacon) {
        navigator.sendBeacon(config.logUrl, fd);
      } else {
        fetch(config.logUrl, { method: 'POST', body: fd, credentials: 'same-origin', cache: 'no-store' });
      }
    } catch (error) {
      // El registro de diagnóstico nunca debe afectar la detección.
    }
  }

  function isValidCountry(code) {
    return /^[A-Z]{2}$/.test(code) && 'XX' !== code;
  }

  // Si la geolocalización del servidor ya resolvió un país extranjero,
  // confiamos en ella y no consultamos APIs externas.
  if (isValidCountry(serverCountry) && domestic.length && domestic.indexOf(serverCountry) === -1) {
    return;
  }

  function setCookie(country) {
    var cookie = cookieName + '=' + encodeURIComponent(country) + '; path=/; max-age=900; SameSite=Lax';
    if ('https:' === window.location.protocol) {
      cookie += '; Secure';
    }
    document.cookie = cookie;
  }

  function getCookie(name) {
    var prefix = name + '=';
    var parts = document.cookie ? document.cookie.split('; ') : [];

    for (var i = 0; i < parts.length; i++) {
      if (0 === parts[i].indexOf(prefix)) {
        return decodeURIComponent(parts[i].slice(prefix.length));
      }
    }
    return '';
  }

  function jsonpRequest(url) {
    return new Promise(function (resolve) {
      var callbackName = 'sastreriaJsonp' + Date.now() + Math.floor(Math.random() * 100000);
      var script = document.createElement('script');
      var timer = window.setTimeout(function () {
        cleanup();
        resolve(null);
      }, 6000);

      function cleanup() {
        window.clearTimeout(timer);
        try {
          delete window[callbackName];
        } catch (error) {
          window[callbackName] = undefined;
        }
        if (script.parentNode) {
          script.parentNode.removeChild(script);
        }
      }

      window[callbackName] = function (data) {
        cleanup();
        resolve(data);
      };
      script.onerror = function () {
        cleanup();
        resolve(null);
      };
      script.async = true;
      script.src = url + (url.indexOf('?') === -1 ? '?' : '&') + 'callback=' + encodeURIComponent(callbackName);
      (document.head || document.getElementsByTagName('head')[0] || document.body).appendChild(script);
    });
  }

  function fetchCountryViaServer() {
    if (!config.locateUrl || !config.nonce) {
      return Promise.resolve('');
    }

    function fetchIp() {
      return fetch('https://api.ipify.org/?format=json', { credentials: 'omit', cache: 'no-store' })
        .then(function (response) { return response.ok ? response.json() : null; })
        .then(function (data) { return data && data.ip ? data.ip : ''; })
        .catch(function () { return ''; });
    }

    return fetchIp().then(function (ip) {
      if (ip) {
        return ip;
      }
      return jsonpRequest('https://api.ipify.org?format=jsonp').then(function (data) {
        return data && data.ip ? data.ip : '';
      });
    }).then(function (ip) {
      geoDiag.push('ipify=' + (ip || 'ERR'));
      if (!ip) {
        return '';
      }

      var separator = config.locateUrl.indexOf('?') === -1 ? '?' : '&';
      var locateUrl = config.locateUrl + separator +
        'action=sastreria_locate_ip&ip=' + encodeURIComponent(ip) +
        '&nonce=' + encodeURIComponent(config.nonce);

      return fetch(locateUrl, {
        credentials: 'same-origin',
        cache: 'no-store'
      })
        .then(function (response) {
          return response.ok ? response.json() : null;
        })
        .then(function (json) {
          if (!json || !json.success || !json.data || !json.data.country) {
            geoDiag.push('server=ERR');
            return '';
          }
          var country = String(json.data.country).toUpperCase();
          geoDiag.push('server=' + country);
          return isValidCountry(country) ? country : '';
        })
        .catch(function () {
          geoDiag.push('server=ERR');
          return '';
        });
    });
  }

  function fetchCountry() {
    var attempts = endpoints.map(function (endpoint) {
      var host = endpoint.replace(/^https?:\/\//, '').split('/')[0];
      var controller = new AbortController();
      var timer = window.setTimeout(function () {
        controller.abort();
      }, 5000);

      return fetch(endpoint, {
        credentials: 'omit',
        cache: 'no-store',
        referrerPolicy: 'no-referrer',
        signal: controller.signal
      })
        .then(function (response) {
          window.clearTimeout(timer);
          return response.ok ? response.text() : '';
        })
        .then(function (body) {
          var country = '';
          var data = null;

          try {
            data = body ? JSON.parse(body) : null;
          } catch (error) {
            data = null;
          }

          if (data) {
            // Preferir siempre el código ISO-2: ipwho.is devuelve en `country`
            // el nombre completo ("United States") y el código en `country_code`.
            country = String(data.country_code || data.country || '').toUpperCase();
          } else if (body) {
            var match = body.match(/(?:^|\n)loc=([A-Za-z]{2})(?:\n|$)/);
            if (match) {
              country = match[1].toUpperCase();
            }
          }

          geoDiag.push(host + '=' + (isValidCountry(country) ? country : 'invalid:' + String(country).slice(0, 14)));
          return isValidCountry(country) ? country : '';
        })
        .catch(function () {
          window.clearTimeout(timer);
          geoDiag.push(host + '=ERR');
          return '';
        });
    });

    return Promise.all(attempts).then(function (results) {
      var valid = results.filter(isValidCountry);
      if (!valid.length) {
        return '';
      }
      // Si alguna fuente ve un país distinto al doméstico (VPN, proxy), se prefiere
      // ese resultado; así una fuente que salga por la red local no tapa a la VPN.
      var foreign = valid.filter(function (country) {
        return domestic.indexOf(country) === -1;
      });
      var pool = foreign.length ? foreign : valid;
      var counts = {};
      pool.forEach(function (country) {
        counts[country] = (counts[country] || 0) + 1;
      });
      var best = pool[0];
      Object.keys(counts).forEach(function (country) {
        if (counts[country] > counts[best]) {
          best = country;
        }
      });
      return best;
    });
  }

  function applyCountry(country) {
    // La cookie se refresca SIEMPRE con el país detectado ahora mismo, aunque
    // el país resuelto por el servidor aún sea otro: así un cambio de VPN o
    // de red nunca queda tapado por un valor anterior.
    setCookie(country);

    if (country === resolvedCountry) {
      try {
        window.sessionStorage.removeItem(guardKey);
      } catch (error) {
        // sessionStorage puede estar bloqueado; no es necesario para funcionar.
      }
      return;
    }

    var lastReload = 0;
    try {
      lastReload = parseInt(window.sessionStorage.getItem(guardKey) || '0', 10);
    } catch (error) {
      lastReload = 0;
    }

    if (lastReload && (Date.now() - lastReload) < cooldown) {
      return;
    }

    try {
      window.sessionStorage.setItem(guardKey, String(Date.now()));
    } catch (error) {
      // Si no hay sessionStorage, se recarga una vez y el servidor ya leerá la cookie.
    }
    window.location.reload();
  }

  function checkCountry() {
    geoDiag = [];
    var viaServer = false;
    return fetchCountry()
      .then(function (country) {
        if (country) {
          return country;
        }
        viaServer = true;
        return fetchCountryViaServer();
      })
      .then(function (country) {
        sendGeoLog({
          detected: country || '',
          cookie: getCookie(cookieName) || '',
          resolved: resolvedCountry || '',
          server: serverCountry || '',
          viaServer: viaServer,
          diag: geoDiag.join(' ; '),
          href: window.location.href,
          ua: navigator.userAgent
        });
        if (!country) {
          return;
        }
        if (country === getCookie(cookieName) && country === resolvedCountry) {
          try {
            window.sessionStorage.removeItem(guardKey);
          } catch (error) {
            // sessionStorage puede estar bloqueado; no es necesario para funcionar.
          }
          return;
        }
        applyCountry(country);
      });
  }

  var lastGeoCheck = Date.now();

  // Revalida el país cuando la página vuelve a estar visible o con foco
  // (por ejemplo, al encender o cambiar una VPN con el checkout ya abierto).
  function recheckCountry() {
    if (Date.now() - lastGeoCheck < 3000) {
      return;
    }
    lastGeoCheck = Date.now();
    checkCountry();
  }

  document.addEventListener('visibilitychange', function () {
    if ('visible' === document.visibilityState) {
      recheckCountry();
    }
  });
  window.addEventListener('focus', recheckCountry);
  window.addEventListener('pageshow', function (event) {
    if (event.persisted) {
      recheckCountry();
    }
  });
  window.setInterval(function () {
    if ('visible' === document.visibilityState) {
      recheckCountry();
    }
  }, 20000);

  checkCountry();
})();
