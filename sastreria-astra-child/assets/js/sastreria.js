/**
 * Sastrería 398 — interacciones mínimas.
 *
 * Muestra la barra de compra fija en móvil cuando el hero queda atrás y la
 * oculta al llegar al cierre. Sin dependencias.
 */
(function () {
	'use strict';

	var barra = document.querySelector('[data-sas-sticky]');

	if (!barra) {
		return;
	}

	var hero = document.querySelector('.sas-hero');
	var cierre = document.querySelector('.sas-final');
	var visible = false;
	var pendiente = false;
	var umbral = 520;

	function medir() {
		if (hero) {
			var caja = hero.getBoundingClientRect();
			umbral = caja.top + window.scrollY + hero.offsetHeight * 0.55;
		}
	}

	function actualizar() {
		var y = window.scrollY || window.pageYOffset || 0;
		var mostrar = y > umbral;

		if (cierre) {
			var caja = cierre.getBoundingClientRect();
			if (caja.top < window.innerHeight * 0.85 && caja.bottom > 0) {
				mostrar = false;
			}
		}

		if (mostrar !== visible) {
			visible = mostrar;
			barra.classList.toggle('is-on', visible);
			barra.setAttribute('aria-hidden', visible ? 'false' : 'true');

			if (visible) {
				barra.removeAttribute('inert');
			} else {
				barra.setAttribute('inert', '');
			}

			document.body.classList.toggle('sas-sticky-on', visible);
		}

		pendiente = false;
	}

	function solicitar() {
		if (pendiente) {
			return;
		}
		pendiente = true;
		window.requestAnimationFrame(actualizar);
	}

	window.addEventListener('scroll', solicitar, { passive: true });
	window.addEventListener('resize', function () {
		medir();
		solicitar();
	});

	medir();
	actualizar();
})();
