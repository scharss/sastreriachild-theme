<?php
/**
 * Sastreria — Moneda por país para WooCommerce.
 *
 * Los países domésticos usan la moneda base de la tienda, el resto usa la
 * moneda extranjera y, si no se detecta el país, se aplica la moneda de
 * respaldo. La conversión es real: moneda, productos, carrito, pedido, envíos
 * y cupones fijos.
 *
 * Detección por petición (sin valores guardados que tapen el país actual):
 *   1. Servidor: cabeceras de proxy/CDN (CF-IPCountry, X-Forwarded-For, etc.)
 *      o la IP pública real del visitante. Nunca se usa la IP del servidor
 *      como sustituto (en localhost/Docker eso devolvería el país del hosting).
 *   2. Navegador: cookie sastreria_browser_country con el país de salida real
 *      detectado por js/geo-country.js (necesario con VPN en localhost).
 *   3. Si no hay país: moneda de respaldo (USD).
 *
 * @package Astra_Child_Sastreria
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * ¿Estamos en una página real del administrador (no AJAX ni REST)?
 *
 * @return bool
 */
function sastreria_is_admin_context() {
	if ( ! is_admin() ) {
		return false;
	}
	if ( function_exists( 'wp_doing_ajax' ) && wp_doing_ajax() ) {
		return false;
	}
	if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
		return false;
	}
	return true;
}

/**
 * Detecta el país del visitante en el servidor.
 *
 * Usa la geolocalización de WooCommerce con el respaldo de IP externa
 * desactivado ($fallback = false): así, cuando la IP de la petición es
 * privada o local (localhost, Docker, proxy interno), devuelve cadena vacía
 * en lugar de geolocalizar la IP pública del propio servidor. Las cabeceras
 * de proxy/CDN (CF-IPCountry, X-Forwarded-For, X-Real-IP, etc.) y la IP
 * pública real del visitante se siguen resolviendo igual.
 *
 * @return string Código ISO-2 o cadena vacía.
 */
function sastreria_geolocate_country() {
	if ( ! class_exists( 'WC_Geolocation' ) ) {
		return '';
	}
	$geo     = WC_Geolocation::geolocate_ip( '', false, true );
	$country = isset( $geo['country'] ) ? strtoupper( (string) $geo['country'] ) : '';
	if ( ! preg_match( '/^[A-Z]{2}$/', $country ) || in_array( $country, array( 'XX', 'T1' ), true ) ) {
		return '';
	}
	return $country;
}

/**
 * ¿Estamos en un entorno local de desarrollo? (localhost, 127.0.0.1, .local,
 * o entorno WordPress "local"/"development"). El override de país solo se
 * permite aquí; en producción nunca se acepta.
 *
 * @return bool
 */
function sastreria_is_local_env() {
	$host = isset( $_SERVER['HTTP_HOST'] ) ? strtolower( (string) $_SERVER['HTTP_HOST'] ) : '';
	$host = preg_replace( '/:\d+$/', '', $host );
	$local = in_array( $host, array( 'localhost', '127.0.0.1', '::1', '[::1]' ), true )
		|| '.local' === substr( $host, -6 )
		|| '.localhost' === substr( $host, -10 );

	if ( ! $local && function_exists( 'wp_get_environment_type' ) ) {
		$local = in_array( wp_get_environment_type(), array( 'local', 'development' ), true );
	}

	return (bool) apply_filters( 'sastreria_permite_pais_forzado', $local );
}

/**
 * País forzado para pruebas locales (por ejemplo con una VPN que no tuneliza
 * las peticiones del navegador). Solo funciona en entorno local.
 *
 * Uso: ?sastreria_pais=US  (guarda cookie 2 horas)  |  ?sastreria_pais=auto para volver a la detección normal.
 *
 * @return string Código ISO-2 o cadena vacía.
 */
function sastreria_get_forced_country() {
	if ( ! sastreria_is_local_env() ) {
		return '';
	}

	$name = 'sastreria_pais_forzado';
	$code = '';

	if ( isset( $_GET['sastreria_pais'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$raw = strtoupper( sanitize_text_field( wp_unslash( $_GET['sastreria_pais'] ) ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		if ( in_array( $raw, array( '', 'AUTO', 'OFF' ), true ) ) {
			if ( ! headers_sent() ) {
				setcookie( $name, '', time() - HOUR_IN_SECONDS, '/' );
			}
			unset( $_COOKIE[ $name ] );
			return '';
		}
		if ( preg_match( '/^[A-Z]{2}$/', $raw ) && ! in_array( $raw, array( 'XX', 'T1' ), true ) ) {
			$code = $raw;
			if ( ! headers_sent() ) {
				setcookie( $name, $code, time() + 2 * HOUR_IN_SECONDS, '/' );
			}
			$_COOKIE[ $name ] = $code;
		}
	} elseif ( isset( $_COOKIE[ $name ] ) ) {
		$raw = strtoupper( sanitize_text_field( wp_unslash( $_COOKIE[ $name ] ) ) );
		if ( preg_match( '/^[A-Z]{2}$/', $raw ) && ! in_array( $raw, array( 'XX', 'T1' ), true ) ) {
			$code = $raw;
		}
	}

	return $code;
}

/**
 * Resuelve y aplica la moneda del visitante.
 */
final class Sastreria_Currency {

	/**
	 * Instancia única.
	 *
	 * @var Sastreria_Currency|null
	 */
	private static $instance = null;

	/**
	 * País resuelto.
	 *
	 * @var string
	 */
	private $country = '';

	/**
	 * Moneda resuelta.
	 *
	 * @var string
	 */
	private $currency = '';

	/**
	 * Si ya se resolvió en esta petición.
	 *
	 * @var bool
	 */
	private $resolved = false;

	/**
	 * Devuelve la instancia única.
	 *
	 * @return Sastreria_Currency
	 */
	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Indica si el cambio de moneda del tema ya está activo.
	 *
	 * @return bool
	 */
	public static function is_active() {
		return null !== self::$instance;
	}

	/**
	 * Registra hooks.
	 */
	private function __construct() {
		add_action( 'init', array( $this, 'resolve' ), 20 );
		add_action( 'wp', array( $this, 'resolve' ), 1 );

		// Prioridad 999: debe ejecutarse después de WooPayments Multi-Currency (900).
		add_filter( 'woocommerce_currency', array( $this, 'filter_currency' ), 999 );
		add_filter( 'wc_get_price_decimals', array( $this, 'filter_price_decimals' ), 100 );

		$price_filters = array(
			'woocommerce_product_get_price',
			'woocommerce_product_get_regular_price',
			'woocommerce_product_get_sale_price',
			'woocommerce_product_variation_get_price',
			'woocommerce_product_variation_get_regular_price',
			'woocommerce_product_variation_get_sale_price',
		);
		foreach ( $price_filters as $filter ) {
			add_filter( $filter, array( $this, 'convert_price' ), 100, 2 );
		}

		add_filter( 'woocommerce_package_rates', array( $this, 'convert_shipping' ), 100, 2 );
		add_filter( 'woocommerce_coupon_get_amount', array( $this, 'convert_coupon_amount' ), 100, 2 );
	}

	/**
	 * Resuelve país y moneda una sola vez por petición.
	 */
	public function resolve() {
		if ( $this->resolved ) {
			return;
		}
		$this->resolved = true;

		// En el admin real se usa la moneda base; AJAX y REST sí convierten.
		if ( sastreria_is_admin_context() ) {
			$this->country  = '';
			$this->currency = sastreria_base_currency();
			return;
		}

		// Override de pruebas locales (?sastreria_pais=US). En producción no aplica.
		$forced_country = sastreria_get_forced_country();
		if ( '' !== $forced_country ) {
			$this->country  = $forced_country;
			$this->currency = sastreria_currency_for_country( $forced_country );
			return;
		}

		$server_country = sastreria_geolocate_country();
		$client_country = $this->get_client_country();

		// El servidor manda cuando conoce la IP real (o la cabecera del CDN).
		// Si no puede determinarlo (localhost, Docker, red privada), se usa el
		// país de salida que el navegador deja en sastreria_browser_country.
		// Sin ninguno de los dos, el país queda vacío y aplica la moneda de
		// respaldo. No se guardan valores de país/moneda en sesión ni cookies
		// del servidor: cada petición resuelve el país actual.
		$country = '' !== $server_country ? $server_country : $client_country;

		$this->country  = $country;
		$this->currency = sastreria_currency_for_country( $country );
	}

	/**
	 * País detectado (puede ser cadena vacía).
	 *
	 * @return string
	 */
	public function country() {
		$this->resolve();
		return $this->country;
	}

	/**
	 * Moneda del visitante.
	 *
	 * @return string
	 */
	public function currency() {
		$this->resolve();
		return $this->currency ? $this->currency : sastreria_base_currency();
	}

	/**
	 * Moneda que corresponde a un país.
	 *
	 * @param string $country Código ISO-2.
	 * @return string
	 */
	public function currency_for_country( $country ) {
		return sastreria_currency_for_country( $country );
	}

	/**
	 * Indica si se debe convertir en este contexto.
	 *
	 * @return bool
	 */
	public function should_convert() {
		$settings = sastreria_settings();
		if ( empty( $settings['enabled'] ) ) {
			return false;
		}
		if ( sastreria_is_admin_context() ) {
			return false;
		}

		$base   = sastreria_base_currency();
		$target = $this->currency();
		if ( '' === $target || $base === $target ) {
			return false;
		}

		$rate = sastreria_get_rate( $base, $target );
		if ( ! $rate || $rate <= 0 ) {
			return false;
		}

		/** Permite desactivar la conversión en un contexto concreto. */
		return (bool) apply_filters( 'sastreria_should_convert', true );
	}

	/**
	 * Cambia la moneda de WooCommerce por la del visitante.
	 *
	 * @param string $currency Moneda actual.
	 * @return string
	 */
	public function filter_currency( $currency ) {
		if ( ! $this->should_convert() ) {
			return $currency;
		}
		return $this->currency();
	}

	/**
	 * Convierte el precio de un producto.
	 *
	 * @param mixed $price   Precio.
	 * @param mixed $product Producto.
	 * @return mixed
	 */
	public function convert_price( $price, $product = null ) {
		if ( ! $this->should_convert() ) {
			return $price;
		}
		return $this->convert_amount( $price );
	}

	/**
	 * Usa los decimales de la moneda del visitante al formatear en WooCommerce.
	 *
	 * @param int $decimals Decimales actuales.
	 * @return int
	 */
	public function filter_price_decimals( $decimals ) {
		if ( ! $this->should_convert() ) {
			return $decimals;
		}
		return sastreria_currency_decimals( $this->currency() );
	}

	/**
	 * Convierte un importe a la moneda del visitante.
	 *
	 * @param mixed $amount Importe.
	 * @return mixed
	 */
	private function convert_amount( $amount ) {
		if ( null === $amount || '' === $amount || ! is_numeric( $amount ) ) {
			return $amount;
		}
		$rate = sastreria_get_rate( sastreria_base_currency(), $this->currency() );
		if ( ! $rate || $rate <= 0 ) {
			return $amount;
		}
		$decimals = sastreria_currency_decimals( $this->currency() );
		return round( (float) $amount * (float) $rate, $decimals );
	}

	/**
	 * Convierte los costos e impuestos del envío.
	 *
	 * @param array $rates   Tarifas.
	 * @param array $package Paquete.
	 * @return array
	 */
	public function convert_shipping( $rates, $package ) {
		$settings = sastreria_settings();
		if ( ! $this->should_convert() || empty( $settings['convert_shipping'] ) ) {
			return $rates;
		}
		$rate = sastreria_get_rate( sastreria_base_currency(), $this->currency() );
		if ( ! $rate ) {
			return $rates;
		}
		$decimals = sastreria_currency_decimals( $this->currency() );

		foreach ( $rates as $key => $rate_obj ) {
			if ( isset( $rate_obj->cost ) && is_numeric( $rate_obj->cost ) ) {
				$rates[ $key ]->cost = round( (float) $rate_obj->cost * (float) $rate, $decimals );
			}
			if ( ! empty( $rate_obj->taxes ) && is_array( $rate_obj->taxes ) ) {
				foreach ( $rate_obj->taxes as $tax_id => $tax ) {
					$rates[ $key ]->taxes[ $tax_id ] = round( (float) $tax * (float) $rate, $decimals );
				}
			}
		}
		return $rates;
	}

	/**
	 * Convierte cupones de descuento fijo (no porcentuales).
	 *
	 * @param mixed     $amount Importe.
	 * @param WC_Coupon $coupon Cupón.
	 * @return mixed
	 */
	public function convert_coupon_amount( $amount, $coupon = null ) {
		$settings = sastreria_settings();
		if ( ! $this->should_convert() || empty( $settings['convert_coupons'] ) ) {
			return $amount;
		}
		if ( ! class_exists( 'WC_Coupon' ) || ! ( $coupon instanceof WC_Coupon ) ) {
			return $amount;
		}
		$type = $coupon->get_discount_type();
		if ( ! in_array( $type, array( 'fixed_cart', 'fixed_product' ), true ) ) {
			return $amount;
		}
		$rate = sastreria_get_rate( sastreria_base_currency(), $this->currency() );
		if ( ! $rate ) {
			return $amount;
		}
		$decimals = sastreria_currency_decimals( $this->currency() );
		return round( (float) $amount * (float) $rate, $decimals );
	}

	/**
	 * País detectado por el navegador a partir de su IP de salida real.
	 *
	 * Lo escribe y refresca js/geo-country.js en cada carga. Se usa cuando el
	 * servidor no puede determinar el país (localhost, Docker, red privada,
	 * VPN que solo afecta al navegador).
	 *
	 * @return string
	 */
	private function get_client_country() {
		if ( ! isset( $_COOKIE[ SASTRERIA_CLIENT_COUNTRY_COOKIE ] ) || ! is_string( $_COOKIE[ SASTRERIA_CLIENT_COUNTRY_COOKIE ] ) ) {
			return '';
		}
		$country = strtoupper( sanitize_text_field( wp_unslash( $_COOKIE[ SASTRERIA_CLIENT_COUNTRY_COOKIE ] ) ) );
		if ( ! preg_match( '/^[A-Z]{2}$/', $country ) || in_array( $country, array( 'XX', 'T1' ), true ) ) {
			return '';
		}
		return $country;
	}
}

/**
 * Geolocaliza un país a partir de una IP pública concreta.
 *
 * Respaldo para cuando el navegador obtiene su IP de salida (VPN) pero no
 * puede consultar directamente un API de país.
 *
 * @param string $ip IP.
 * @return string Código ISO-2 o cadena vacía.
 */
function sastreria_lookup_ip_country( $ip ) {
	$ip = trim( (string) $ip );
	if ( ! filter_var( $ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE ) ) {
		return '';
	}

	$cache_key = 'sastreria_ip_country_' . md5( $ip );
	$cached    = get_transient( $cache_key );
	if ( $cached && preg_match( '/^[A-Z]{2}$/', $cached ) ) {
		return $cached;
	}

	$endpoints = array(
		'https://api.country.is/' . rawurlencode( $ip ),
		'https://ipwho.is/' . rawurlencode( $ip ),
	);
	foreach ( $endpoints as $endpoint ) {
		$response = wp_safe_remote_get(
			$endpoint,
			array(
				'timeout'    => 6,
				'user-agent' => 'Sastreria/1.0',
			)
		);
		if ( is_wp_error( $response ) || 200 !== (int) wp_remote_retrieve_response_code( $response ) ) {
			continue;
		}
		$data    = json_decode( wp_remote_retrieve_body( $response ), true );
		$country = '';
		if ( is_array( $data ) ) {
			$country = isset( $data['country_code'] ) ? $data['country_code'] : ( isset( $data['country'] ) ? $data['country'] : '' );
		}
		$country = strtoupper( sanitize_text_field( (string) $country ) );
		if ( preg_match( '/^[A-Z]{2}$/', $country ) && ! in_array( $country, array( 'XX', 'T1' ), true ) ) {
			set_transient( $cache_key, $country, 12 * HOUR_IN_SECONDS );
			return $country;
		}
	}

	return '';
}

/**
 * AJAX: devuelve el país de la IP pública indicada por el navegador.
 */
function sastreria_ajax_locate_ip() {
	if ( ! check_ajax_referer( 'sastreria_locate_ip', 'nonce', false ) ) {
		wp_send_json_error( array( 'message' => 'Nonce inválido.' ), 403 );
	}

	$ip      = isset( $_GET['ip'] ) ? sanitize_text_field( wp_unslash( $_GET['ip'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$country = sastreria_lookup_ip_country( $ip );
	if ( '' === $country ) {
		wp_send_json_error( array( 'message' => 'No se pudo detectar el país.' ), 404 );
	}

	wp_send_json_success( array( 'country' => $country ) );
}
add_action( 'wp_ajax_nopriv_sastreria_locate_ip', 'sastreria_ajax_locate_ip' );
add_action( 'wp_ajax_sastreria_locate_ip', 'sastreria_ajax_locate_ip' );

/**
 * País resuelto para el visitante actual.
 *
 * @return string
 */
function sastreria_current_visitor_country() {
	if ( class_exists( 'Sastreria_Currency' ) && Sastreria_Currency::is_active() ) {
		return Sastreria_Currency::instance()->country();
	}
	return '';
}

/**
 * Inicializa el cambio de moneda del tema.
 */
function sastreria_init_currency_switcher() {
	if ( ! class_exists( 'WooCommerce' ) ) {
		return;
	}

	Sastreria_Currency::instance();
}
add_action( 'after_setup_theme', 'sastreria_init_currency_switcher', 20 );

/**
 * Compatibilidad con WooPayments Multi-Currency.
 *
 * El tema ya convierte precios, envíos y cupones a la moneda del visitante.
 * Si WooPayments Multi-Currency también convierte (por geolocalización o por
 * una moneda guardada en sesión), el precio se convierte dos veces:
 * 35.000 COP -> 10,19 USD -> 0,00 USD. Neutralizamos su conversión y su
 * cambio automático de moneda para que la única conversión sea la del tema.
 *
 * @return void
 */
function sastreria_compat_wcpay_multicurrency() {
	if ( is_admin() && ! wp_doing_ajax() ) {
		return;
	}

	if ( ! class_exists( 'WC_Payments_Features' ) && ! function_exists( 'WC_Payments_Multi_Currency' ) && ! class_exists( 'WCPay\\MultiCurrency\\MultiCurrency' ) ) {
		return;
	}

	add_filter( 'wcpay_multi_currency_override_selected_currency', 'sastreria_wcpay_selected_currency_base' );
	add_filter( 'wcpay_multi_currency_should_disable_currency_switching', '__return_true' );
	add_filter( 'wcpay_multi_currency_should_convert_product_price', '__return_false' );
	add_filter( 'wcpay_multi_currency_should_convert_shipping_amount', '__return_false' );
	add_filter( 'wcpay_multi_currency_should_convert_coupon_amount', '__return_false' );
	add_filter( 'wcpay_multi_currency_should_convert_coupon_min_max_amount', '__return_false' );
}
add_action( 'after_setup_theme', 'sastreria_compat_wcpay_multicurrency', 5 );

/**
 * Compatibilidad con IPCoin.
 *
 * IPCoin implementa el mismo cambio de moneda y la misma conversión de precios
 * que el tema. Si ambos están activos, el precio se convierte dos veces
 * (35.000 COP -> 10,19 USD -> 0,00 USD). Neutralizamos la conversión de IPCoin
 * mediante su filtro `ipcoin_should_convert` para que la única conversión sea
 * la del tema. Si IPCoin no está activo, el filtro simplemente no se usa.
 *
 * @return void
 */
function sastreria_compat_ipcoin() {
	add_filter( 'ipcoin_should_convert', '__return_false' );
}
add_action( 'after_setup_theme', 'sastreria_compat_ipcoin', 5 );

/**
 * Fuerza que WooPayments Multi-Currency trabaje con la moneda base de la tienda
 * y no convierta importes por su cuenta.
 *
 * @param mixed $currency Moneda impuesta por WooPayments.
 * @return string
 */
function sastreria_wcpay_selected_currency_base( $currency = false ) {
	return sastreria_base_currency();
}
