<?php
/**
 * Astra Child — Sastrería
 *
 * Punto de entrada del tema hijo. Carga los módulos de la landing, la tienda
 * y el sistema de monedas por país.
 *
 * @package Sastreria_Child
 */

defined( 'ABSPATH' ) || exit;

if ( ! defined( 'SASTRERIA_CHILD_VERSION' ) ) {
	define( 'SASTRERIA_CHILD_VERSION', '1.0.10' );
}
if ( ! defined( 'SASTRERIA_CHILD_DIR' ) ) {
	define( 'SASTRERIA_CHILD_DIR', get_stylesheet_directory() );
}
if ( ! defined( 'SASTRERIA_CHILD_URI' ) ) {
	define( 'SASTRERIA_CHILD_URI', get_stylesheet_directory_uri() );
}

require_once SASTRERIA_CHILD_DIR . '/inc/helpers.php';
require_once SASTRERIA_CHILD_DIR . '/inc/enqueue.php';
require_once SASTRERIA_CHILD_DIR . '/inc/landing.php';
require_once SASTRERIA_CHILD_DIR . '/inc/whatsapp.php';
require_once SASTRERIA_CHILD_DIR . '/inc/shortcodes.php';
require_once SASTRERIA_CHILD_DIR . '/inc/sastreria-pricing.php';

/**
 * Registra los menús gestionables desde Apariencia → Menús.
 */
function sastreria_register_menus() {
	register_nav_menus(
		array(
			'sastreria_principal' => 'Sastrería: menú principal',
			'sastreria_lateral'   => 'Sastrería: menú lateral móvil',
			'sastreria_pie'       => 'Sastrería: menú del pie',
		)
	);
}
add_action( 'after_setup_theme', 'sastreria_register_menus' );

add_action(
	'after_setup_theme',
	function () {
		load_child_theme_textdomain( 'sastreria-child', SASTRERIA_CHILD_DIR . '/languages' );
	}
);

/**
 * Detección del país desde el navegador como respaldo de la geolocalización
 * del servidor (VPN, localhost o proxies que ocultan la IP real).
 */
function sastreria_geo_country_enqueue_assets() {
	if ( ! class_exists( 'Sastreria_Currency' ) || ! Sastreria_Currency::is_active() ) {
		return;
	}

	$js_file = SASTRERIA_CHILD_DIR . '/assets/js/geo-country.js';
	$js_ver  = file_exists( $js_file ) ? (string) filemtime( $js_file ) : SASTRERIA_CHILD_VERSION;

	wp_enqueue_script(
		'sastreria-geo-country',
		SASTRERIA_CHILD_URI . '/assets/js/geo-country.js',
		array(),
		$js_ver,
		true
	);

	wp_localize_script(
		'sastreria-geo-country',
		'sastreriaGeo',
		array(
			'country'           => sastreria_current_visitor_country(),
			'serverCountry'     => sastreria_geolocate_country(),
			'domesticCountries' => sastreria_domestic_countries(),
			'cookieName'        => SASTRERIA_CLIENT_COUNTRY_COOKIE,
			'endpoints'         => array(
				'https://ipwho.is/',
				'https://get.geojs.io/v1/ip/country.json',
				'https://ipinfo.io/json',
				'https://www.cloudflare.com/cdn-cgi/trace',
				'https://api.country.is/',
			),
			'locateUrl'         => admin_url( 'admin-ajax.php' ),
			'nonce'             => wp_create_nonce( 'sastreria_locate_ip' ),
			'reloadCooldown'    => 30000,
			'debug'             => (bool) apply_filters( 'sastreria_geo_debug', false ),
			'logUrl'            => admin_url( 'admin-ajax.php' ),
			'logNonce'          => wp_create_nonce( 'sastreria_geo_log' ),
			'forced'            => function_exists( 'sastreria_get_forced_country' ) ? sastreria_get_forced_country() : '',
		)
	);
}
add_action( 'wp_enqueue_scripts', 'sastreria_geo_country_enqueue_assets', 22 );

/**
 * Quita estilos y scripts de Astra solo en la portada, que usa su propio
 * navbar, catálogo y pie.
 */
function sastreria_strip_astra_on_front() {
	if ( ! is_front_page() ) {
		return;
	}
	global $wp_styles, $wp_scripts;
	$astra_base = get_template_directory_uri() . '/';

	$remove = array(
		'styles'  => array(),
		'scripts' => array(),
	);
	if ( $wp_styles ) {
		foreach ( $wp_styles->registered as $handle => $style ) {
			if ( ! empty( $style->src ) && 0 === strpos( $style->src, $astra_base ) ) {
				$remove['styles'][] = $handle;
			}
		}
	}
	if ( $wp_scripts ) {
		foreach ( $wp_scripts->registered as $handle => $script ) {
			if ( ! empty( $script->src ) && 0 === strpos( $script->src, $astra_base ) ) {
				$remove['scripts'][] = $handle;
			}
		}
	}
	foreach ( $remove['styles'] as $handle ) {
		wp_dequeue_style( $handle );
		wp_deregister_style( $handle );
	}
	foreach ( $remove['scripts'] as $handle ) {
		wp_dequeue_script( $handle );
		wp_deregister_script( $handle );
	}
}
add_action( 'wp_enqueue_scripts', 'sastreria_strip_astra_on_front', 100 );
