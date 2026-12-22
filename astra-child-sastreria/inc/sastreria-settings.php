<?php
/**
 * Sastreria — Configuración única de precios, monedas y tasas.
 *
 * Cada valor vive una sola vez en la opción `sastreria_settings`. En la primera
 * ejecución se importan los valores de la opción antigua `sastreria_pricing`
 * (versión anterior del propio tema) para no perder configuración.
 *
 * @package Astra_Child_Sastreria
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SASTRERIA_SETTINGS_OPTION', 'sastreria_settings' );
define( 'SASTRERIA_LEGACY_PRICING_OPTION', 'sastreria_pricing' );
define( 'SASTRERIA_CLIENT_COUNTRY_COOKIE', 'sastreria_browser_country' );

/**
 * Valores por defecto de la configuración unificada.
 *
 * @return array
 */
function sastreria_settings_defaults() {
	return array(
		'enabled'            => 1,
		'domestic_countries' => 'CO',
		'foreign_currency'   => 'USD',
		'fallback_currency'  => 'USD',
		'pack_product_id'    => 0,
		'rate_source'        => 'auto',
		'cache_ttl'          => 720,
		'manual_rate'        => '',
		'convert_shipping'   => 1,
		'convert_coupons'    => 1,
	);
}

/**
 * Configuración actual (defaults + valores guardados).
 *
 * Si la opción nueva todavía no existe, se migran los valores de las opciones
 * antiguas una sola vez.
 *
 * @return array
 */
function sastreria_settings() {
	$saved = get_option( SASTRERIA_SETTINGS_OPTION, null );

	if ( ! is_array( $saved ) ) {
		$saved = sastreria_migrate_legacy_settings();
		update_option( SASTRERIA_SETTINGS_OPTION, $saved );
	}

	$settings = wp_parse_args( $saved, sastreria_settings_defaults() );

	/**
	 * Permite ajustar la configuración efectiva sin escribirla en la base de datos.
	 *
	 * @param array $settings Configuración unificada.
	 */
	return (array) apply_filters( 'sastreria_settings', $settings );
}

/**
 * Importa los valores de la opción antigua del tema (`sastreria_pricing`).
 *
 * @return array
 */
function sastreria_migrate_legacy_settings() {
	$out = sastreria_settings_defaults();

	$legacy_sastreria = get_option( SASTRERIA_LEGACY_PRICING_OPTION );
	if ( is_array( $legacy_sastreria ) ) {
		if ( isset( $legacy_sastreria['display_currency'] ) ) {
			$out['foreign_currency'] = sastreria_validate_currency( $legacy_sastreria['display_currency'], 'USD' );
		}
		if ( isset( $legacy_sastreria['rate_source'] ) ) {
			$out['rate_source'] = sastreria_validate_rate_source( $legacy_sastreria['rate_source'], 'auto' );
		}
		if ( isset( $legacy_sastreria['cache_ttl'] ) ) {
			$out['cache_ttl'] = max( 1, absint( $legacy_sastreria['cache_ttl'] ) );
		}
		if ( array_key_exists( 'manual_rate', $legacy_sastreria ) ) {
			$out['manual_rate'] = sastreria_validate_manual_rate( $legacy_sastreria['manual_rate'] );
		}
	}


	$legacy_qrspace = get_option( 'qrspace_settings' );
	if ( is_array( $legacy_qrspace ) ) {
		foreach ( array( 'enabled', 'domestic_countries', 'foreign_currency', 'fallback_currency', 'rate_source', 'cache_ttl', 'manual_rate', 'convert_shipping', 'convert_coupons' ) as $field ) {
			if ( array_key_exists( $field, $legacy_qrspace ) ) {
				$out[ $field ] = $legacy_qrspace[ $field ];
			}
		}
	}
	if ( false === get_option( 'sastreria_last_rates', false ) ) {
		$legacy_rates = get_option( 'qrspace_last_rates' );
		if ( is_array( $legacy_rates ) ) {
			update_option( 'sastreria_last_rates', $legacy_rates, false );
		}
	}

	return $out;
}

/**
 * Sanea la configuración enviada desde el formulario.
 *
 * @param array $input Valores enviados.
 * @return array
 */
function sastreria_sanitize_settings( $input ) {
	$input     = is_array( $input ) ? $input : array();
	$defaults  = sastreria_settings_defaults();
	$out       = $defaults;

	$out['enabled']          = ! empty( $input['enabled'] ) ? 1 : 0;
	$out['convert_shipping'] = ! empty( $input['convert_shipping'] ) ? 1 : 0;
	$out['convert_coupons']  = ! empty( $input['convert_coupons'] ) ? 1 : 0;

	if ( isset( $input['domestic_countries'] ) ) {
		$out['domestic_countries'] = sastreria_parse_domestic_countries( $input['domestic_countries'] );
	}

	if ( isset( $input['foreign_currency'] ) ) {
		$out['foreign_currency'] = sastreria_validate_currency( $input['foreign_currency'], $defaults['foreign_currency'] );
	}
	if ( isset( $input['fallback_currency'] ) ) {
		$out['fallback_currency'] = sastreria_validate_currency( $input['fallback_currency'], $defaults['fallback_currency'] );
	}

	$out['pack_product_id'] = isset( $input['pack_product_id'] ) ? sastreria_validate_product_id( $input['pack_product_id'] ) : 0;

	if ( isset( $input['rate_source'] ) ) {
		$out['rate_source'] = sastreria_validate_rate_source( $input['rate_source'], 'auto' );
	}
	if ( isset( $input['cache_ttl'] ) ) {
		$out['cache_ttl'] = max( 1, absint( $input['cache_ttl'] ) );
	}
	if ( array_key_exists( 'manual_rate', $input ) ) {
		$out['manual_rate'] = sastreria_validate_manual_rate( $input['manual_rate'] );
	}

	// Si cambia cualquier ajuste, la próxima consulta debe recalcular las tasas.
	if ( function_exists( 'sastreria_clear_rate_cache' ) ) {
		sastreria_clear_rate_cache();
	}

	return $out;
}

/**
 * Valida un código de moneda contra las monedas de WooCommerce.
 *
 * @param string $code     Código ISO.
 * @param string $fallback Código de respaldo.
 * @return string
 */
function sastreria_validate_currency( $code, $fallback = 'USD' ) {
	$code       = strtoupper( sanitize_text_field( (string) $code ) );
	$currencies = sastreria_currencies();
	if ( isset( $currencies[ $code ] ) ) {
		return $code;
	}
	$fallback = strtoupper( (string) $fallback );
	return isset( $currencies[ $fallback ] ) ? $fallback : 'USD';
}

/**
 * Valida la fuente de la tasa.
 *
 * @param string $source   Fuente.
 * @param string $fallback Respaldo.
 * @return string
 */
function sastreria_validate_rate_source( $source, $fallback = 'auto' ) {
	$source = sanitize_key( (string) $source );
	return in_array( $source, array( 'auto', 'yahoo', 'er_api', 'google' ), true ) ? $source : $fallback;
}

/**
 * Valida la tasa manual.
 *
 * @param mixed $value Valor.
 * @return string|float
 */
function sastreria_validate_manual_rate( $value ) {
	if ( is_numeric( $value ) && (float) $value > 0 ) {
		return (float) $value;
	}
	return '';
}

/**
 * Valida el ID de un producto publicado de WooCommerce.
 *
 * @param mixed $product_id ID.
 * @return int
 */
function sastreria_validate_product_id( $product_id ) {
	$product_id = absint( $product_id );
	if ( ! $product_id || 'product' !== get_post_type( $product_id ) || 'publish' !== get_post_status( $product_id ) ) {
		return 0;
	}
	return $product_id;
}

/**
 * Normaliza la lista de países domésticos (ISO-2 separados por coma).
 *
 * @param string $value Lista.
 * @return string
 */
function sastreria_parse_domestic_countries( $value ) {
	$parts = explode( ',', strtoupper( sanitize_text_field( (string) $value ) ) );
	$valid = array();
	foreach ( $parts as $part ) {
		$part = trim( $part );
		if ( preg_match( '/^[A-Z]{2}$/', $part ) ) {
			$valid[] = $part;
		}
	}
	$valid = array_values( array_unique( $valid ) );
	return ! empty( $valid ) ? implode( ',', $valid ) : 'CO';
}

/**
 * Lista de monedas disponibles (código => nombre).
 *
 * @return array
 */
function sastreria_currencies() {
	if ( function_exists( 'get_woocommerce_currencies' ) ) {
		$currencies = get_woocommerce_currencies();
		if ( is_array( $currencies ) && ! empty( $currencies ) ) {
			return $currencies;
		}
	}
	return array(
		'USD' => 'Dólar estadounidense',
		'COP' => 'Peso colombiano',
		'EUR' => 'Euro',
		'MXN' => 'Peso mexicano',
		'PEN' => 'Sol peruano',
		'CLP' => 'Peso chileno',
		'ARS' => 'Peso argentino',
		'BRL' => 'Real brasileño',
		'CNY' => 'Yuan chino',
		'GBP' => 'Libra esterlina',
		'CAD' => 'Dólar canadiense',
		'AUD' => 'Dólar australiano',
	);
}

/**
 * Símbolo de una moneda.
 *
 * @param string $code Código ISO.
 * @return string
 */
function sastreria_currency_symbol( $code ) {
	$code = strtoupper( (string) $code );

	if ( function_exists( 'get_woocommerce_currency_symbol' ) ) {
		$symbol = get_woocommerce_currency_symbol( $code );
		if ( $symbol ) {
			return html_entity_decode( $symbol, ENT_QUOTES, 'UTF-8' );
		}
	}

	$map = array(
		'USD' => '$',
		'COP' => '$',
		'EUR' => '€',
		'GBP' => '£',
		'MXN' => '$',
		'PEN' => 'S/',
		'CLP' => '$',
		'ARS' => '$',
		'BRL' => 'R$',
		'CNY' => '¥',
		'JPY' => '¥',
		'CAD' => '$',
		'AUD' => '$',
	);
	return isset( $map[ $code ] ) ? $map[ $code ] : $code;
}

/**
 * Decimales que corresponden a una moneda (0 para monedas sin decimales).
 *
 * @param string $currency Código ISO.
 * @return int
 */
function sastreria_currency_decimals( $currency ) {
	$currency = strtoupper( (string) $currency );
	$zero     = array( 'COP', 'CLP', 'JPY', 'KRW', 'VND', 'PYG', 'XOF', 'XAF', 'BIF', 'DJF', 'GNF', 'ISK', 'KMF', 'RWF', 'UGX', 'VUV', 'XPF' );
	return in_array( $currency, $zero, true ) ? 0 : 2;
}

/**
 * Formatea un importe con el s�mbolo de la moneda y sus decimales.
 *
 * @param float  $amount   Importe.
 * @param string $currency C�digo ISO.
 * @return string
 */
function sastreria_format_money( $amount, $currency ) {
	$currency = strtoupper( (string) $currency );
	$thousand = function_exists( 'wc_get_price_thousand_separator' ) ? wc_get_price_thousand_separator() : ',';
	$decimal  = function_exists( 'wc_get_price_decimal_separator' ) ? wc_get_price_decimal_separator() : '.';
	$decimals = sastreria_currency_decimals( $currency );
	$number   = number_format( (float) $amount, $decimals, $decimal, $thousand );
	$symbol   = sastreria_currency_symbol( $currency );

	$pos = get_option( 'woocommerce_currency_pos', 'left' );
	switch ( $pos ) {
		case 'right':
			return $number . $symbol;
		case 'left_space':
			return $symbol . ' ' . $number;
		case 'right_space':
			return $number . ' ' . $symbol;
		default:
			return $symbol . $number;
	}
}

/**
 * Moneda base real de WooCommerce (sin pasar por el filtro de moneda).
 *
 * @return string
 */
function sastreria_base_currency() {
	$currency = strtoupper( (string) get_option( 'woocommerce_currency', 'USD' ) );
	return preg_match( '/^[A-Z]{3}$/', $currency ) ? $currency : 'USD';
}

/**
 * Moneda extranjera para visitantes fuera de los países domésticos.
 *
 * @return string
 */
function sastreria_display_currency() {
	$settings = sastreria_settings();
	$currency = strtoupper( (string) $settings['foreign_currency'] );
	return $currency ? $currency : sastreria_base_currency();
}

/**
 * Lista de países domésticos normalizada.
 *
 * @return array
 */
function sastreria_domestic_countries() {
	$settings = sastreria_settings();
	$parts    = explode( ',', strtoupper( (string) $settings['domestic_countries'] ) );
	$parts    = array_filter( array_map( 'trim', $parts ) );
	return array_values( array_unique( $parts ) );
}

/**
 * Indica si un país es doméstico según la configuración.
 *
 * @param string $country Código ISO-2.
 * @return bool
 */
function sastreria_is_domestic_country( $country ) {
	$country = strtoupper( trim( (string) $country ) );
	return '' !== $country && in_array( $country, sastreria_domestic_countries(), true );
}

/**
 * Moneda que corresponde a un país según la configuración unificada.
 *
 * @param string $country Código ISO-2.
 * @return string
 */
function sastreria_currency_for_country( $country ) {
	$settings = sastreria_settings();
	$country  = strtoupper( trim( (string) $country ) );

	if ( '' === $country ) {
		$fallback = strtoupper( (string) $settings['fallback_currency'] );
		return $fallback ? $fallback : sastreria_base_currency();
	}

	if ( sastreria_is_domestic_country( $country ) ) {
		return sastreria_base_currency();
	}

	$foreign = strtoupper( (string) $settings['foreign_currency'] );
	return $foreign ? $foreign : sastreria_base_currency();
}
