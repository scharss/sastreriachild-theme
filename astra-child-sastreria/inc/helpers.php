<?php
/**
 * Utilidades compartidas: URL del producto, WhatsApp, iconos y botones.
 *
 * @package Sastreria_Child
 */

defined( 'ABSPATH' ) || exit;

/**
 * URL de compra del Mega Paquete.
 *
 * Todos los botones de compra del tema apuntan al checkout con el producto
 * añadido (compra directa). Si WooCommerce no puede preparar esa URL, se usa
 * la ficha del producto como respaldo. Se puede cambiar con el filtro
 * `sastreria_url_producto` o con `sastreria_url_compra`.
 *
 * @return string
 */
function sastreria_url_producto() {
	$url = '';

	if ( function_exists( 'sastreria_url_compra' ) ) {
		$url = sastreria_url_compra();
	}

	if ( '' === $url ) {
		$url = 'https://sastreria.xyz/producto/sastreria-completa-398-patrones-de-costura-en-pdf-73-disenos-y-tallas-xs-xxl/';

		if ( defined( 'SASTRERIA_PRODUCTO_URL' ) && SASTRERIA_PRODUCTO_URL ) {
			$url = SASTRERIA_PRODUCTO_URL;
		} elseif ( function_exists( 'sastreria_get_product_url' ) ) {
			$url = sastreria_get_product_url();
		}
	}

	return esc_url( apply_filters( 'sastreria_url_producto', $url ) );
}

/**
 * Número de WhatsApp en formato internacional, sin signos.
 *
 * @return string
 */
function sastreria_numero_whatsapp() {
	$numero = defined( 'SASTRERIA_WHATSAPP' ) ? SASTRERIA_WHATSAPP : '573117379576';
	$numero = apply_filters( 'sastreria_numero_whatsapp', $numero );

	return preg_replace( '/\D+/', '', (string) $numero );
}

/**
 * Enlace de WhatsApp con mensaje prellenado.
 *
 * @param string $mensaje Texto opcional.
 * @return string
 */
function sastreria_url_whatsapp( $mensaje = '' ) {
	if ( '' === $mensaje ) {
		$mensaje = 'Hola, quiero información del pack de 398 patrones de costura de Sastreria.xyz';
	}

	$mensaje = apply_filters( 'sastreria_mensaje_whatsapp', $mensaje );

	return esc_url_raw(
		'https://wa.me/' . sastreria_numero_whatsapp() . '?text=' . rawurlencode( $mensaje )
	);
}

/**
 * Ruta absoluta a un recurso dentro de assets/.
 *
 * @param string $ruta Ruta relativa, por ejemplo "css/sastreria.css".
 * @return string
 */
function sastreria_asset( $ruta ) {
	return SASTRERIA_CHILD_URI . '/assets/' . ltrim( $ruta, '/' );
}

/**
 * Trazos de los iconos (viewBox 24 × 24, trazo).
 *
 * @return array<string,string>
 */
function sastreria_iconos() {
	return array(
		'arrow'    => '<path d="M5 12h14"/><path d="M13 6l6 6-6 6"/>',
		'check'    => '<path d="M20 6L9 17l-5-5"/>',
		'docs'     => '<path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8z"/><path d="M14 3v5h5"/><path d="M9 13h6M9 17h4"/>',
		'ruler'    => '<path d="M3.5 14.6L14.6 3.5l5.9 5.9L9.4 20.5z"/><path d="M7 11.2l2.1 2.1M10 8.2l2.1 2.1M13 5.2l2.1 2.1"/>',
		'tag'      => '<path d="M20.6 13.4l-7.2 7.2a2 2 0 0 1-2.8 0L3 13V3h10l7.6 7.6a2 2 0 0 1 0 2.8z"/><circle cx="7.5" cy="7.5" r="1.4"/>',
		'map'      => '<path d="M9 4L3 6.2v13.6L9 17.6l6 2.2 6-2.2V4l-6 2.2z"/><path d="M9 4v13.6M15 6.2v13.6"/>',
		'printer'  => '<path d="M6.5 9V3.5h11V9"/><rect x="3" y="9" width="18" height="8.5" rx="2"/><path d="M6.5 14.5h11V21h-11z"/>',
		'download' => '<path d="M12 3v12"/><path d="M7 10l5 5 5-5"/><path d="M4 20h16"/>',
		'folder'   => '<path d="M3 7.5A2 2 0 0 1 5 5.5h4l2 2h8a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>',
		'scissors' => '<circle cx="6" cy="6.5" r="2.4"/><circle cx="6" cy="17.5" r="2.4"/><path d="M8.2 8.2L20 18M8.2 15.8L20 6"/>',
		'star'     => '<path d="M12 3.4l2.5 5.3 5.8.8-4.2 4 1 5.8-5.1-2.8-5.1 2.8 1-5.8-4.2-4 5.8-.8z"/>',
		'shield'   => '<path d="M12 3l7 2.8v5.7c0 4.4-2.9 7.4-7 9-4.1-1.6-7-4.6-7-9V5.8z"/><path d="M9 12l2 2 4-4"/>',
		'spark'    => '<path d="M12 3v3.5M12 17.5V21M3 12h3.5M17.5 12H21M6 6l2.4 2.4M15.6 15.6L18 18M18 6l-2.4 2.4M8.4 15.6L6 18"/>',
		'clock'    => '<circle cx="12" cy="12" r="8.5"/><path d="M12 7.5V12l3 2"/>',
		'globe'    => '<circle cx="12" cy="12" r="8.5"/><path d="M3.5 12h17"/><path d="M12 3.5c2.6 3 2.6 14 0 17-2.6-3-2.6-14 0-17z"/>',
		'layers'   => '<path d="M12 3.5l8.5 4.6L12 12.7 3.5 8.1z"/><path d="M3.5 12.2l8.5 4.6 8.5-4.6"/><path d="M3.5 16.2l8.5 4.6 8.5-4.6"/>',
	);
}

/**
 * Devuelve un icono SVG inline.
 *
 * @param string $nombre Clave del icono.
 * @param string $clase  Clase adicional.
 * @return string
 */
function sastreria_icon( $nombre, $clase = '' ) {
	$iconos = sastreria_iconos();

	if ( ! isset( $iconos[ $nombre ] ) ) {
		return '';
	}

	$clases = 'sas-icon';
	if ( $clase ) {
		$clases .= ' ' . $clase;
	}

	return '<svg class="' . esc_attr( $clases ) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $iconos[ $nombre ] . '</svg>';
}

/**
 * Icono de WhatsApp (relleno).
 *
 * @param string $clase Clase adicional.
 * @return string
 */
function sastreria_icon_whatsapp( $clase = '' ) {
	$clases = 'sas-icon-wa';
	if ( $clase ) {
		$clases .= ' ' . $clase;
	}

	return '<svg class="' . esc_attr( $clases ) . '" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="currentColor" d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>';
}

/**
 * Botón reutilizable.
 *
 * @param string $texto Texto visible.
 * @param array  $args  Opciones: url, estilo, tamano, icono, clase, target, rel.
 * @return string
 */
function sastreria_boton( $texto, $args = array() ) {
	$args = array_merge(
		array(
			'url'    => sastreria_url_producto(),
			'estilo' => 'primary',
			'tamano' => '',
			'icono'  => 'arrow',
			'clase'  => '',
			'target' => '',
			'rel'    => '',
		),
		$args
	);

	$clases = array( 'sas-btn', 'sas-btn--' . $args['estilo'] );

	if ( $args['tamano'] ) {
		$clases[] = 'sas-btn--' . $args['tamano'];
	}
	if ( $args['clase'] ) {
		$clases[] = $args['clase'];
	}

	$salida = '<a class="' . esc_attr( implode( ' ', $clases ) ) . '" href="' . esc_url( $args['url'] ) . '"';

	if ( $args['target'] ) {
		$salida .= ' target="' . esc_attr( $args['target'] ) . '" rel="' . esc_attr( $args['rel'] ? $args['rel'] : 'noopener' ) . '"';
	}

	$salida .= '>' . esc_html( $texto );

	if ( $args['icono'] ) {
		$salida .= sastreria_icon( $args['icono'] );
	}

	$salida .= '</a>';

	return $salida;
}


/**
 * Menú de respaldo cuando no hay un menú asignado en Apariencia → Menús.
 *
 * @param array $args Argumentos de wp_nav_menu.
 * @return void
 */
function sastreria_menu_fallback( $args = array() ) {
	$location = isset( $args['theme_location'] ) ? $args['theme_location'] : 'sastreria_principal';
	$menu_class = ! empty( $args['menu_class'] ) ? $args['menu_class'] : 'sas-menu';
	$links    = array(
		'#catalogo'  => 'Catálogo',
		'#incluye'   => 'Lo que recibes',
		'#imprimir'  => 'Cómo imprimir',
		'#faq'       => 'Preguntas',
	);
	if ( 'sastreria_pie' === $location ) {
		echo '<ul class="sas-footer__menu">';
		echo '<li><a href="' . esc_url( home_url( '/' ) ) . '">Inicio</a></li>';
		foreach ( $links as $href => $label ) {
			echo '<li><a href="' . esc_attr( $href ) . '">' . esc_html( $label ) . '</a></li>';
		}
		echo '</ul>';
		return;
	}
	echo '<ul class="' . esc_attr( $menu_class ) . '">';
	foreach ( $links as $href => $label ) {
		echo '<li><a href="' . esc_attr( $href ) . '">' . esc_html( $label ) . '</a></li>';
	}
	echo '</ul>';
}
