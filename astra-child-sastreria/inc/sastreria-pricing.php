<?php
/**
 * Sastreria — Precios del Mega Paquete, monedas y tasas.
 *
 * Punto de entrada del módulo unificado. Reúne la configuración, el motor de
 * tasas, la moneda por país de WooCommerce y la pantalla de administración.
 *
 * @package Astra_Child_Sastreria
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/sastreria-settings.php';
require_once __DIR__ . '/sastreria-rates.php';
require_once __DIR__ . '/sastreria-currency.php';

/**
 * Convierte un importe entre dos monedas.
 *
 * @param float  $amount Importe.
 * @param string $base   Moneda base.
 * @param string $target Moneda destino.
 * @return float
 */
function sastreria_convert( $amount, $base, $target ) {
	$amount = (float) $amount;
	$base   = strtoupper( (string) $base );
	$target = strtoupper( (string) $target );

	if ( $base === $target ) {
		return $amount;
	}
	$rate = sastreria_get_rate( $base, $target );
	if ( ! $rate || $rate <= 0 ) {
		return $amount;
	}
	return $amount * (float) $rate;
}

/**
 * Lista de productos publicados para los selectores del administrador.
 *
 * @return array ID => título.
 */
function sastreria_get_product_options() {
	if ( ! post_type_exists( 'product' ) ) {
		return array();
	}
	$posts = get_posts(
		array(
			'post_type'      => 'product',
			'post_status'    => 'publish',
			'posts_per_page' => 200,
			'orderby'        => 'title',
			'order'          => 'ASC',
			'no_found_rows'  => true,
		)
	);
	$options = array();
	foreach ( $posts as $post ) {
		$options[ $post->ID ] = $post->post_title;
	}
	return $options;
}

/**
 * ID del producto del Mega Paquete configurado o detectado.
 *
 * @return int
 */
function sastreria_get_pricing_product_id() {
	$settings = sastreria_settings();

	if ( ! empty( $settings['pack_product_id'] ) ) {
		$selected = sastreria_validate_product_id( $settings['pack_product_id'] );
		if ( $selected ) {
			return $selected;
		}
	}

	return sastreria_detect_pricing_product_id();
}

/**
 * Detecta automáticamente el producto del Mega Paquete.
 *
 * Prioriza el ID de la ficha de Sastrería, el SKU del pack y el slug/título.
 *
 * @return int
 */
function sastreria_detect_pricing_product_id() {
	$candidates = array(
		get_post( 7652 ),
	);

	foreach ( $candidates as $post ) {
		if ( $post instanceof WP_Post && 'product' === $post->post_type && 'publish' === $post->post_status ) {
			return (int) $post->ID;
		}
	}

	if ( function_exists( 'wc_get_product_id_by_sku' ) ) {
		$by_sku = (int) wc_get_product_id_by_sku( 'SAST-398-PDF' );
		if ( $by_sku && 'product' === get_post_type( $by_sku ) && 'publish' === get_post_status( $by_sku ) ) {
			return $by_sku;
		}
	}

	$slugs = array(
		'sastreria-completa-398-patrones-de-costura-en-pdf-73-disenos-y-tallas-xs-xxl',
		'sastreria-completa-398-patrones-de-costura-en-pdf',
	);
	foreach ( $slugs as $slug ) {
		$post = get_page_by_path( $slug, OBJECT, 'product' );
		if ( $post instanceof WP_Post && 'publish' === $post->post_status ) {
			return (int) $post->ID;
		}
	}

	$posts = get_posts(
		array(
			'post_type'      => 'product',
			'post_status'    => 'publish',
			'posts_per_page' => 200,
			'no_found_rows'  => true,
		)
	);
	foreach ( $posts as $post ) {
		$haystack = remove_accents( strtolower( $post->post_title . ' ' . $post->post_name ) );
		if ( false !== strpos( $haystack, 'sastreria' ) && ( false !== strpos( $haystack, '398' ) || false !== strpos( $haystack, 'patron' ) ) ) {
			return (int) $post->ID;
		}
	}

	return 0;
}

/**
 * Precio base guardado del producto (en la moneda de WooCommerce).
 *
 * @param int $product_id ID del producto.
 * @return float|false
 */
function sastreria_get_product_base_price( $product_id ) {
	$product_id = absint( $product_id );
	if ( ! $product_id ) {
		return false;
	}
	$price = get_post_meta( $product_id, '_price', true );
	if ( '' === $price || ! is_numeric( $price ) ) {
		$price = get_post_meta( $product_id, '_regular_price', true );
	}
	if ( '' === $price || ! is_numeric( $price ) ) {
		return false;
	}
	return (float) $price;
}

/**
 * URL de compra del Mega Paquete.
 *
 * @return string
 */
function sastreria_get_product_url() {
	$product_id = sastreria_get_pricing_product_id();
	if ( $product_id ) {
		$url = get_permalink( $product_id );
		if ( $url ) {
			return $url;
		}
	}

	$fallback = defined( 'SASTRERIA_PRODUCTO_URL' ) ? SASTRERIA_PRODUCTO_URL : 'https://sastreria.xyz/producto/sastreria-completa-398-patrones-de-costura-en-pdf-73-disenos-y-tallas-xs-xxl/';
	return apply_filters( 'sastreria_url_producto', $fallback );
}

/**
 * Moneda que corresponde al visitante actual.
 *
 * En administración se usa siempre la moneda base. En la tienda se usa la
 * moneda resuelta por país (COP en Colombia, USD fuera).
 *
 * @return string
 */
function sastreria_current_currency() {
	if ( function_exists( 'sastreria_is_admin_context' ) && sastreria_is_admin_context() ) {
		return sastreria_base_currency();
	}
	if ( class_exists( 'Sastreria_Currency' ) ) {
		$currency = Sastreria_Currency::instance()->currency();
		if ( $currency ) {
			return strtoupper( (string) $currency );
		}
	}
	return sastreria_base_currency();
}

/**
 * Datos de precio del Mega Paquete en la moneda indicada.
 *
 * Si no se indica moneda, usa la del visitante actual. En administración se
 * puede pasar la moneda extranjera para la vista previa.
 *
 * @param string|null $currency Moneda destino opcional.
 * @return array
 */
function sastreria_get_price( $currency = null ) {
	$product_id = sastreria_get_pricing_product_id();
	$base       = sastreria_base_currency();
	$target     = $currency ? strtoupper( (string) $currency ) : sastreria_current_currency();
	$rate       = 1.0;

	$empty = array(
		'raw'          => 0,
		'base'         => $base,
		'currency'     => $target,
		'amount'       => 0,
		'rate'         => 1.0,
		'display'      => '—',
		'converted'    => false,
		'found'        => false,
		'product_id'   => 0,
		'product_name' => '',
		'product_url'  => '',
	);

	if ( ! $product_id ) {
		return $empty;
	}

	$amount = sastreria_get_product_base_price( $product_id );
	if ( false === $amount ) {
		return $empty;
	}

	if ( $base !== $target ) {
		$found_rate = sastreria_get_rate( $base, $target );
		if ( $found_rate && $found_rate > 0 ) {
			$rate = (float) $found_rate;
		} else {
			$target = $base;
		}
	}

	$converted = (float) $amount * $rate;

	return array(
		'raw'          => (float) $amount,
		'base'         => $base,
		'currency'     => $target,
		'amount'       => $converted,
		'rate'         => $rate,
		'display'      => sastreria_format_money( $converted, $target ),
		'converted'    => ( $base !== $target ),
		'found'        => true,
		'product_id'   => $product_id,
		'product_name' => get_the_title( $product_id ),
		'product_url'  => get_permalink( $product_id ),
	);
}

/**
 * URL de compra directa: añade el Mega Paquete al carrito y lleva al checkout.
 *
 * Si WooCommerce no está disponible o no se detecta el producto, devuelve
 * cadena vacía para que se use la URL de la ficha como respaldo.
 *
 * @return string
 */
function sastreria_url_compra() {
	$product_id = sastreria_get_pricing_product_id();
	$url        = '';

	if ( $product_id && function_exists( 'wc_get_checkout_url' ) ) {
		$checkout = wc_get_checkout_url();
		if ( $checkout ) {
			$url = add_query_arg(
				array(
					'add-to-cart'        => $product_id,
					'quantity'           => 1,
					'sastreria_checkout' => 1,
				),
				$checkout
			);
		}
	}

	/**
	 * Permite cambiar la URL de compra directa (por ejemplo, devolver la ficha
	 * del producto para desactivar el checkout directo).
	 *
	 * @param string $url        URL de checkout con add-to-cart.
	 * @param int    $product_id ID del producto del Mega Paquete.
	 */
	return (string) apply_filters( 'sastreria_url_compra', $url, $product_id );
}

/**
 * Procesa los botones "Comprar" del tema: deja el Mega Paquete en el carrito
 * (cantidad 1) y redirige al formulario de pago sin pasar por la ficha.
 *
 * Solo actúa cuando la URL trae `sastreria_checkout=1`; el resto de enlaces
 * add-to-cart de la tienda siguen su comportamiento normal.
 *
 * @return void
 */
function sastreria_checkout_directo() {
	if ( is_admin() || ! isset( $_GET['sastreria_checkout'], $_GET['add-to-cart'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		return;
	}
	if ( ! function_exists( 'WC' ) || ! WC()->cart || ! function_exists( 'wc_get_checkout_url' ) ) {
		return;
	}

	$product_id = absint( wp_unslash( $_GET['add-to-cart'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$product    = $product_id ? wc_get_product( $product_id ) : false;
	$fallback   = sastreria_get_product_url();

	if ( ! $product || ! $product->is_purchasable() || ! $product->is_in_stock() ) {
		wp_safe_redirect( $fallback );
		exit;
	}

	if ( function_exists( 'wc_nocache_headers' ) ) {
		wc_nocache_headers();
	}

	$cart_id = WC()->cart->generate_cart_id( $product_id );
	$key     = WC()->cart->find_product_in_cart( $cart_id );

	if ( $key ) {
		WC()->cart->set_quantity( $key, 1, false );
	} else {
		$added = WC()->cart->add_to_cart( $product_id, 1 );
		if ( ! $added ) {
			wp_safe_redirect( $fallback );
			exit;
		}
	}

	wp_safe_redirect( wc_get_checkout_url() );
	exit;
}
add_action( 'wp_loaded', 'sastreria_checkout_directo', 15 );

require_once __DIR__ . '/sastreria-admin.php';
