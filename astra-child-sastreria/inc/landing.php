<?php
/**
 * Detección de la landing, clases de body y barra de compra fija.
 *
 * @package Sastreria_Child
 */

defined( 'ABSPATH' ) || exit;

/**
 * ¿La portada debe mostrar la landing automáticamente?
 *
 * @return bool
 */
function sastreria_landing_en_inicio() {
	return (bool) apply_filters( 'sastreria_landing_en_inicio', true );
}

/**
 * Devuelve el modo de landing: "plantilla", "inicio", "shortcode" o cadena vacía.
 *
 * @return string
 */
function sastreria_modo_landing() {
	static $modo = null;

	if ( null !== $modo ) {
		return $modo;
	}

	$modo = '';

	if ( is_page_template( 'page-landing-sastreria.php' ) ) {
		$modo = 'plantilla';
	} elseif ( is_front_page() && sastreria_landing_en_inicio() ) {
		$modo = 'inicio';
	} elseif ( is_singular() ) {
		$post = get_post();
		if ( $post && has_shortcode( $post->post_content, 'sastreria_398' ) ) {
			$modo = 'shortcode';
		}
	}

	return $modo;
}

/**
 * ¿Estamos en una página con la landing?
 *
 * @return bool
 */
function sastreria_es_landing() {
	return '' !== sastreria_modo_landing();
}

/**
 * Clases de body para ajustar los contenedores de Astra.
 *
 * @param array $clases Clases actuales.
 * @return array
 */
function sastreria_body_class( $clases ) {
	if ( sastreria_es_landing() ) {
		$clases[] = 'sas-landing-page';
		if ( 'shortcode' === sastreria_modo_landing() ) {
			$clases[] = 'sas-landing-embed';
		}
	}

	return $clases;
}
add_filter( 'body_class', 'sastreria_body_class' );

/**
 * Fuerza la plantilla de portada aunque Elementor u otro builder intente
 * imponer la suya. Prioridad alta para ganar al Theme Builder.
 *
 * @param string $plantilla Ruta de la plantilla elegida por WordPress.
 * @return string
 */
function sastreria_plantilla_inicio( $plantilla ) {
	if ( is_front_page() && sastreria_landing_en_inicio() ) {
		$archivo = SASTRERIA_CHILD_DIR . '/front-page.php';

		if ( is_readable( $archivo ) ) {
			return $archivo;
		}
	}

	return $plantilla;
}
add_filter( 'template_include', 'sastreria_plantilla_inicio', 999 );

/**
 * Título del documento en la portada.
 *
 * @param array $partes Partes del título.
 * @return array
 */
function sastreria_titulo_inicio( $partes ) {
	if ( is_front_page() && sastreria_landing_en_inicio() ) {
		$partes['title'] = apply_filters(
			'sastreria_titulo_inicio',
			'Sastrería Completa: 398 Patrones de Costura en PDF'
		);
	}

	return $partes;
}
add_filter( 'document_title_parts', 'sastreria_titulo_inicio', 20 );

/**
 * Barra de compra fija para móvil. Sin precios: solo el gancho y el botón.
 *
 * @return void
 */
function sastreria_barra_compra() {
	if ( ! sastreria_es_landing() ) {
		return;
	}

	if ( ! apply_filters( 'sastreria_mostrar_barra_compra', true ) ) {
		return;
	}
	?>
	<div class="sas-sticky" data-sas-sticky aria-hidden="true" inert>
		<div class="sas-sticky__texto">
			<strong>398 patrones en PDF</strong>
			<span>73 diseños · Tallas XS–XXL</span>
		</div>
		<?php
		echo sastreria_boton( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			'Comprar',
			array(
				'estilo' => 'primary',
				'tamano' => 'sm',
				'icono'  => 'arrow',
				'clase'  => 'sas-sticky__btn',
			)
		);
		?>
	</div>
	<?php
}
add_action( 'wp_footer', 'sastreria_barra_compra', 15 );
