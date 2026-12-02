<?php
/**
 * Shortcodes para insertar la landing y los botones desde el editor.
 *
 * @package Sastreria_Child
 */

defined( 'ABSPATH' ) || exit;

/**
 * [sastreria_398] — Landing completa.
 *
 * @param array $atts Atributos: embedded (si/no).
 * @return string
 */
function sastreria_shortcode_landing( $atts ) {
	$atts = shortcode_atts(
		array(
			'embedded' => 'si',
		),
		$atts,
		'sastreria_398'
	);

	$args = array(
		'embedded' => in_array( strtolower( $atts['embedded'] ), array( 'si', 'sí', '1', 'true' ), true ),
	);

	ob_start();
	include SASTRERIA_CHILD_DIR . '/template-parts/landing-398.php';

	return ob_get_clean();
}
add_shortcode( 'sastreria_398', 'sastreria_shortcode_landing' );

/**
 * [sastreria_boton] — Botón de compra.
 *
 * @param array $atts Atributos: texto, estilo, tamano, icono.
 * @return string
 */
function sastreria_shortcode_boton( $atts ) {
	$atts = shortcode_atts(
		array(
			'texto'  => 'Comprar el pack',
			'estilo' => 'primary',
			'tamano' => '',
			'icono'  => 'arrow',
		),
		$atts,
		'sastreria_boton'
	);

	return sastreria_boton(
		$atts['texto'],
		array(
			'estilo' => $atts['estilo'],
			'tamano' => $atts['tamano'],
			'icono'  => $atts['icono'],
		)
	);
}
add_shortcode( 'sastreria_boton', 'sastreria_shortcode_boton' );

/**
 * [sastreria_whatsapp] — Enlace de texto a WhatsApp.
 *
 * @param array $atts Atributos: texto.
 * @return string
 */
function sastreria_shortcode_whatsapp( $atts ) {
	$atts = shortcode_atts(
		array(
			'texto' => '¿Tienes dudas? Escríbenos por WhatsApp',
		),
		$atts,
		'sastreria_whatsapp'
	);

	return '<a class="sas-link-wa" href="' . esc_url( sastreria_url_whatsapp() ) . '" target="_blank" rel="noopener">'
		. sastreria_icon_whatsapp()
		. '<span>' . esc_html( $atts['texto'] ) . '</span></a>';
}
add_shortcode( 'sastreria_whatsapp', 'sastreria_shortcode_whatsapp' );
