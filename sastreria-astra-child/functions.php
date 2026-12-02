<?php
/**
 * Sastrería 398 — Astra Child
 *
 * Punto de entrada del tema hijo. Solo carga módulos y define constantes.
 *
 * @package Sastreria_Child
 */

defined( 'ABSPATH' ) || exit;

if ( ! defined( 'SASTRERIA_CHILD_VERSION' ) ) {
	define( 'SASTRERIA_CHILD_VERSION', '1.6.1' );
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

add_action(
	'after_setup_theme',
	function () {
		load_child_theme_textdomain( 'sastreria-child', SASTRERIA_CHILD_DIR . '/languages' );
	}
);
