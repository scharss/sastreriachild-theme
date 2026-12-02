<?php
/**
 * Botón flotante de WhatsApp y su animación.
 *
 * @package Sastreria_Child
 */

defined( 'ABSPATH' ) || exit;

/**
 * Pinta el botón en el pie de página.
 *
 * @return void
 */
function sastreria_boton_whatsapp() {
	if ( is_admin() || is_feed() ) {
		return;
	}

	if ( ! apply_filters( 'sastreria_mostrar_whatsapp', true ) ) {
		return;
	}

	$url = sastreria_url_whatsapp();
	?>
	<a class="sas-wa"
		href="<?php echo esc_url( $url ); ?>"
		target="_blank"
		rel="noopener"
		aria-label="<?php esc_attr_e( 'Escribir por WhatsApp para pedir información del pack de patrones', 'sastreria-child' ); ?>">
		<span class="sas-wa__ring" aria-hidden="true"></span>
		<?php echo sastreria_icon_whatsapp(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		<span class="sas-wa__tooltip" aria-hidden="true">¿Te ayudo?</span>
	</a>
	<?php
}
add_action( 'wp_footer', 'sastreria_boton_whatsapp', 20 );
