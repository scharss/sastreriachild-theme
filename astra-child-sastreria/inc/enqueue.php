<?php
/**
 * Carga de estilos y scripts.
 *
 * @package Sastreria_Child
 */

defined( 'ABSPATH' ) || exit;

/**
 * Encola los recursos del tema.
 *
 * @return void
 */
function sastreria_enqueue_assets() {
	$version = SASTRERIA_CHILD_VERSION;

	// Estilos mínimos (botón de WhatsApp y ajustes de Astra) en todo el sitio.
	wp_enqueue_style(
		'sastreria-global',
		sastreria_asset( 'css/global.css' ),
		array(),
		$version
	);

	// La landing y la barra de compra solo donde se usan.
	if ( sastreria_es_landing() ) {
		wp_enqueue_style(
			'sastreria-landing',
			sastreria_asset( 'css/sastreria.css' ),
			array( 'sastreria-global' ),
			$version
		);

		wp_enqueue_script(
			'sastreria-catalogo',
			sastreria_asset( 'js/catalogo.js' ),
			array(),
			$version,
			true
		);
	}

	if ( apply_filters( 'sastreria_cargar_fuentes', sastreria_es_landing() ) ) {
		wp_enqueue_style(
			'sastreria-fuentes',
			'https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,500;0,9..144,600;0,9..144,700;1,9..144,500&family=Inter:wght@400;500;600;700&display=swap',
			array(),
			null
		);
	}

	wp_enqueue_script(
		'sastreria-ui',
		sastreria_asset( 'js/sastreria.js' ),
		array(),
		$version,
		true
	);
}
add_action( 'wp_enqueue_scripts', 'sastreria_enqueue_assets' );

/**
 * Añade preconnect para las fuentes cuando se cargan.
 *
 * @param array  $urls     Recursos.
 * @param string $relation Tipo de relación.
 * @return array
 */
function sastreria_resource_hints( $urls, $relation ) {
	if ( 'preconnect' === $relation && apply_filters( 'sastreria_cargar_fuentes', sastreria_es_landing() ) ) {
		$urls[] = array(
			'href'        => 'https://fonts.googleapis.com',
			'crossorigin' => 'anonymous',
		);
		$urls[] = array(
			'href'        => 'https://fonts.gstatic.com',
			'crossorigin' => 'anonymous',
		);
	}

	return $urls;
}
add_filter( 'wp_resource_hints', 'sastreria_resource_hints', 10, 2 );
