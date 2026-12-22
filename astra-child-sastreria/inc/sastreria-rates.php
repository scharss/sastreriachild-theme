<?php
/**
 * Sastreria — Motor único de tasas de cambio.
 *
 * Fuentes: Yahoo Finance → open.er-api.com → Google Finance (scraping) →
 * última tasa conocida. La tasa manual tiene prioridad absoluta. Las tasas se
 * cachean en transients y se comparten entre la tienda y la portada.
 *
 * @package Astra_Child_Sastreria
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SASTRERIA_RATE_PREFIX', 'sastreria_rate_' );
define( 'SASTRERIA_RATE_KEYS_OPTION', 'sastreria_rate_keys' );
define( 'SASTRERIA_LAST_RATES_OPTION', 'sastreria_last_rates' );
define( 'SASTRERIA_LAST_RATE_OPTION', 'sastreria_last_rate' ); // Compatibilidad con la versión anterior del tema.

/**
 * Tasa manual configurada, si existe.
 *
 * @return float|false
 */
function sastreria_manual_rate() {
	$settings = sastreria_settings();
	if ( isset( $settings['manual_rate'] ) && is_numeric( $settings['manual_rate'] ) && (float) $settings['manual_rate'] > 0 ) {
		return (float) $settings['manual_rate'];
	}
	return false;
}

/**
 * Devuelve la tasa (unidades de destino por 1 unidad de base).
 *
 * @param string $base   Moneda base.
 * @param string $target Moneda destino.
 * @param bool   $force  Ignorar caché.
 * @return float|false
 */
function sastreria_get_rate( $base, $target, $force = false ) {
	$base   = strtoupper( (string) $base );
	$target = strtoupper( (string) $target );

	if ( '' === $base || '' === $target ) {
		return false;
	}
	if ( $base === $target ) {
		return 1.0;
	}

	$manual = sastreria_manual_rate();
	if ( false !== $manual ) {
		return $manual;
	}

	if ( ! isset( $GLOBALS['sastreria_rate_memo'] ) || ! is_array( $GLOBALS['sastreria_rate_memo'] ) ) {
		$GLOBALS['sastreria_rate_memo'] = array();
	}
	$memo_key = $base . '_' . $target;
	if ( ! $force && isset( $GLOBALS['sastreria_rate_memo'][ $memo_key ] ) ) {
		return (float) $GLOBALS['sastreria_rate_memo'][ $memo_key ];
	}

	$key = SASTRERIA_RATE_PREFIX . $memo_key;
	if ( ! $force ) {
		$cached = get_transient( $key );
		if ( false !== $cached && is_numeric( $cached ) && (float) $cached > 0 ) {
			$GLOBALS['sastreria_rate_memo'][ $memo_key ] = (float) $cached;
			return (float) $cached;
		}
	}

	$settings = sastreria_settings();
	$rate     = false;
	$used     = '';
	$source   = isset( $settings['rate_source'] ) ? (string) $settings['rate_source'] : 'auto';
	$sources  = ( 'auto' === $source ) ? array( 'yahoo', 'er_api', 'google' ) : array( $source );

	foreach ( $sources as $candidate ) {
		if ( 'yahoo' === $candidate ) {
			$candidate_rate = sastreria_fetch_yahoo( $base, $target );
		} elseif ( 'er_api' === $candidate ) {
			$candidate_rate = sastreria_fetch_er_api( $base, $target );
		} elseif ( 'google' === $candidate ) {
			$candidate_rate = sastreria_fetch_google( $base, $target );
		} else {
			$candidate_rate = false;
		}

		if ( $candidate_rate && $candidate_rate > 0 ) {
			$rate = (float) $candidate_rate;
			$used = $candidate;
			break;
		}
	}

	if ( $rate && $rate > 0 ) {
		$ttl = max( 60, absint( $settings['cache_ttl'] ) * MINUTE_IN_SECONDS );
		set_transient( $key, $rate, $ttl );
		sastreria_register_rate_key( $key );

		sastreria_store_last_rate(
			array(
				'base'   => $base,
				'target' => $target,
				'rate'   => $rate,
				'time'   => time(),
				'source' => $used,
			)
		);

		$GLOBALS['sastreria_rate_memo'][ $memo_key ] = $rate;
		return $rate;
	}

	$last = sastreria_get_last_rate_record( $base, $target );
	if ( is_array( $last ) && isset( $last['rate'] ) && (float) $last['rate'] > 0 ) {
		$GLOBALS['sastreria_rate_memo'][ $memo_key ] = (float) $last['rate'];
		return (float) $last['rate'];
	}

	return false;
}

/**
 * Tasa disponible en caché o en el último registro, sin consultar APIs.
 *
 * @param string $base   Moneda base.
 * @param string $target Moneda destino.
 * @return float|false
 */
function sastreria_peek_rate( $base, $target ) {
	$base   = strtoupper( (string) $base );
	$target = strtoupper( (string) $target );

	if ( '' === $base || '' === $target ) {
		return false;
	}
	if ( $base === $target ) {
		return 1.0;
	}

	$manual = sastreria_manual_rate();
	if ( false !== $manual ) {
		return $manual;
	}

	$key    = SASTRERIA_RATE_PREFIX . $base . '_' . $target;
	$cached = get_transient( $key );
	if ( false !== $cached && is_numeric( $cached ) && (float) $cached > 0 ) {
		return (float) $cached;
	}

	$last = sastreria_get_last_rate_record( $base, $target );
	if ( is_array( $last ) && isset( $last['rate'] ) && (float) $last['rate'] > 0 ) {
		return (float) $last['rate'];
	}

	return false;
}

/**
 * Último registro exitoso de un par.
 *
 * @param string $base   Moneda base.
 * @param string $target Moneda destino.
 * @return array|false
 */
function sastreria_get_last_rate_record( $base, $target ) {
	$base   = strtoupper( (string) $base );
	$target = strtoupper( (string) $target );
	$key    = $base . '_' . $target;

	$records = get_option( SASTRERIA_LAST_RATES_OPTION, array() );
	if ( is_array( $records ) && isset( $records[ $key ] ) && is_array( $records[ $key ] ) ) {
		$record = $records[ $key ];
		if ( isset( $record['rate'] ) && (float) $record['rate'] > 0 ) {
			$record['base']   = isset( $record['base'] ) ? strtoupper( (string) $record['base'] ) : $base;
			$record['target'] = isset( $record['target'] ) ? strtoupper( (string) $record['target'] ) : $target;
			return $record;
		}
	}

	// Compatibilidad con el registro de la versión anterior del tema.
	$last = get_option( SASTRERIA_LAST_RATE_OPTION );
	if ( is_array( $last ) && isset( $last['base'], $last['target'], $last['rate'] )
		&& strtoupper( (string) $last['base'] ) === $base
		&& strtoupper( (string) $last['target'] ) === $target
		&& (float) $last['rate'] > 0 ) {
		$last['base']   = $base;
		$last['target'] = $target;
		$last['source'] = isset( $last['source'] ) ? (string) $last['source'] : 'stale';
		return $last;
	}

	return false;
}

/**
 * Guarda el último registro de un par.
 *
 * @param array $record Registro.
 */
function sastreria_store_last_rate( $record ) {
	$key     = $record['base'] . '_' . $record['target'];
	$records = get_option( SASTRERIA_LAST_RATES_OPTION, array() );
	if ( ! is_array( $records ) ) {
		$records = array();
	}
	$records[ $key ] = $record;

	if ( count( $records ) > 50 ) {
		uasort(
			$records,
			function ( $a, $b ) {
				return (int) $b['time'] <=> (int) $a['time'];
			}
		);
		$records = array_slice( $records, 0, 50, true );
	}

	update_option( SASTRERIA_LAST_RATES_OPTION, $records, false );
	update_option( SASTRERIA_LAST_RATE_OPTION, $record, false );
}

/**
 * Registra una clave de transient para poder limpiarla después.
 *
 * @param string $key Clave.
 */
function sastreria_register_rate_key( $key ) {
	$keys = get_option( SASTRERIA_RATE_KEYS_OPTION, array() );
	if ( ! is_array( $keys ) ) {
		$keys = array();
	}
	if ( ! in_array( $key, $keys, true ) ) {
		$keys[] = $key;
		update_option( SASTRERIA_RATE_KEYS_OPTION, $keys, false );
	}
}

/**
 * Limpia todas las tasas cacheadas del tema.
 */
function sastreria_clear_rate_cache() {
	$keys = get_option( SASTRERIA_RATE_KEYS_OPTION, array() );
	if ( is_array( $keys ) ) {
		foreach ( $keys as $key ) {
			delete_transient( $key );
		}
	}
	update_option( SASTRERIA_RATE_KEYS_OPTION, array(), false );

	$GLOBALS['sastreria_rate_memo'] = array();
}

/**
 * Pares de moneda que usan la tienda y la portada.
 *
 * @return array
 */
function sastreria_rate_pairs() {
	$settings = sastreria_settings();
	$base     = sastreria_base_currency();
	$display  = sastreria_display_currency();

	$pairs = array(
		'store'    => array(
			'label'  => 'Tienda y portada: moneda base → moneda extranjera',
			'base'   => $base,
			'target' => $display,
		),
		'fallback' => array(
			'label'  => 'Tienda: moneda base → moneda de respaldo',
			'base'   => $base,
			'target' => strtoupper( (string) $settings['fallback_currency'] ),
		),
	);

	$unique = array();
	foreach ( $pairs as $pair ) {
		$id = $pair['base'] . '_' . $pair['target'];
		if ( ! isset( $unique[ $id ] ) ) {
			$unique[ $id ] = $pair;
		}
	}
	return array_values( $unique );
}

/**
 * Etiqueta legible de una fuente de tasa.
 *
 * @param string $source Fuente.
 * @return string
 */
function sastreria_rate_source_label( $source ) {
	$labels = array(
		'auto'   => 'Automática (Yahoo → er-api → Google)',
		'yahoo'  => 'Yahoo Finance',
		'er_api' => 'open.er-api.com',
		'google' => 'Google Finance',
		'manual' => 'Tasa manual',
		'stale'  => 'Última tasa conocida',
	);
	return isset( $labels[ $source ] ) ? $labels[ $source ] : (string) $source;
}

/* -------------------------------------------------------------------------
 * Fuentes
 * ---------------------------------------------------------------------- */

/**
 * Precio de un símbolo en Yahoo Finance.
 *
 * @param string $symbol Símbolo (ej. USDCOP).
 * @return float|false
 */
function sastreria_yahoo_price( $symbol ) {
	$url  = 'https://query1.finance.yahoo.com/v8/finance/chart/' . rawurlencode( strtoupper( $symbol ) . '=X' ) . '?interval=1d&range=1d';
	$json = sastreria_http_json( $url, array( 'User-Agent' => 'Mozilla/5.0 (compatible; Sastreria/1.0)' ) );

	if ( is_array( $json ) && isset( $json['chart']['result'][0]['meta']['regularMarketPrice'] ) ) {
		$price = (float) $json['chart']['result'][0]['meta']['regularMarketPrice'];
		if ( $price > 0 ) {
			return $price;
		}
	}
	return false;
}

/**
 * Tasa desde Yahoo Finance (directa o inversa).
 *
 * @param string $base   Base.
 * @param string $target Destino.
 * @return float|false
 */
function sastreria_fetch_yahoo( $base, $target ) {
	$direct = sastreria_yahoo_price( $base . $target );
	if ( $direct && $direct >= 0.01 ) {
		return $direct;
	}
	$inverse = sastreria_yahoo_price( $target . $base );
	if ( $inverse && $inverse > 0 ) {
		$rate = 1 / $inverse;
		if ( $rate > 0 ) {
			return $rate;
		}
	}
	return $direct ? $direct : false;
}

/**
 * Tasa desde open.er-api.com.
 *
 * @param string $base   Base.
 * @param string $target Destino.
 * @return float|false
 */
function sastreria_fetch_er_api( $base, $target ) {
	$url  = 'https://open.er-api.com/v6/latest/' . rawurlencode( strtoupper( $base ) );
	$json = sastreria_http_json( $url );

	if ( is_array( $json ) && isset( $json['rates'][ strtoupper( $target ) ] ) ) {
		$rate = (float) $json['rates'][ strtoupper( $target ) ];
		if ( $rate > 0 ) {
			return $rate;
		}
	}
	return false;
}

/**
 * Tasa desde Google Finance (scraping, último respaldo).
 *
 * @param string $base   Base.
 * @param string $target Destino.
 * @return float|false
 */
function sastreria_fetch_google( $base, $target ) {
	$direct = sastreria_google_price( $base, $target );
	if ( $direct && $direct >= 0.01 ) {
		return $direct;
	}
	$inverse = sastreria_google_price( $target, $base );
	if ( $inverse && $inverse > 0 ) {
		$rate = 1 / $inverse;
		if ( $rate > 0 ) {
			return $rate;
		}
	}
	return $direct ? $direct : false;
}

/**
 * Precio de un par en Google Finance.
 *
 * @param string $from Base.
 * @param string $to   Destino.
 * @return float|false
 */
function sastreria_google_price( $from, $to ) {
	$url  = 'https://www.google.com/finance/quote/' . rawurlencode( strtoupper( $from ) . '-' . strtoupper( $to ) );
	$body = sastreria_http_get(
		$url,
		array(
			'User-Agent'      => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0 Safari/537.36',
			'Accept-Language' => 'en-US,en;q=0.9',
		)
	);

	if ( ! $body ) {
		return false;
	}

	if ( preg_match( '/data-last-price="([0-9.]+)"/', $body, $matches ) ) {
		$price = (float) $matches[1];
		if ( $price > 0 ) {
			return $price;
		}
	}

	if ( preg_match( '/class="YMlKec fxKbKc"[^>]*>\s*([0-9.,]+)\s*</', $body, $matches ) ) {
		$price = (float) str_replace( ',', '', $matches[1] );
		if ( $price > 0 ) {
			return $price;
		}
	}

	return false;
}

/* -------------------------------------------------------------------------
 * HTTP
 * ---------------------------------------------------------------------- */

/**
 * GET y devuelve el JSON decodificado.
 *
 * @param string $url     URL.
 * @param array  $headers Cabeceras.
 * @return array|null
 */
function sastreria_http_json( $url, $headers = array() ) {
	$body = sastreria_http_get( $url, array_merge( array( 'Accept' => 'application/json' ), $headers ) );
	if ( ! $body ) {
		return null;
	}
	$json = json_decode( $body, true );
	return is_array( $json ) ? $json : null;
}

/**
 * GET y devuelve el cuerpo de la respuesta.
 *
 * @param string $url     URL.
 * @param array  $headers Cabeceras.
 * @return string|false
 */
function sastreria_http_get( $url, $headers = array() ) {
	$response = wp_remote_get(
		$url,
		array(
			'timeout' => 12,
			'headers' => $headers,
		)
	);
	if ( is_wp_error( $response ) || 200 !== (int) wp_remote_retrieve_response_code( $response ) ) {
		return false;
	}
	return (string) wp_remote_retrieve_body( $response );
}
