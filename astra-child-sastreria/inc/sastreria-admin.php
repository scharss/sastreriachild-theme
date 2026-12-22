<?php
/**
 * Sastreria — Pantalla única de administración.
 *
 * Reúne en el menú Sastreria los precios de portada, la moneda por país, la
 * conversión y las tasas de cambio en una única configuración.
 *
 * @package Astra_Child_Sastreria
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'admin_menu', 'sastreria_admin_menu' );
add_action( 'admin_init', 'sastreria_register_settings' );
add_action( 'admin_post_sastreria_refresh_rate', 'sastreria_handle_refresh_rate' );

/**
 * Añade el único menú lateral de Sastreria.
 */
function sastreria_admin_menu() {
	add_menu_page(
		'Sastreria',
		'Sastreria',
		'manage_options',
		'sastreria-pricing',
		'sastreria_render_settings_page',
		'dashicons-tag',
		58
	);
}

/**
 * Registra la configuración unificada.
 */
function sastreria_register_settings() {
	register_setting(
		'sastreria_settings_group',
		SASTRERIA_SETTINGS_OPTION,
		array(
			'type'              => 'array',
			'sanitize_callback' => 'sastreria_sanitize_settings',
			'default'           => sastreria_settings_defaults(),
		)
	);
}

/**
 * Actualiza las tasas de todos los pares usados por la tienda y la portada.
 */
function sastreria_handle_refresh_rate() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html( 'Sin permisos.' ) );
	}
	check_admin_referer( 'sastreria_refresh_rate' );

	sastreria_clear_rate_cache();
	foreach ( sastreria_rate_pairs() as $pair ) {
		sastreria_get_rate( $pair['base'], $pair['target'], true );
	}

	wp_safe_redirect( add_query_arg( 'refreshed', '1', admin_url( 'admin.php?page=sastreria-pricing' ) ) );
	exit;
}

/**
 * Selector de monedas reutilizable.
 *
 * @param string $name       Nombre del campo.
 * @param string $selected   Moneda seleccionada.
 * @param array  $currencies Monedas disponibles.
 * @param string $id         Id del campo.
 */
function sastreria_currency_select( $name, $selected, $currencies, $id = '' ) {
	if ( '' === $id ) {
		$id = preg_replace( '/[^a-zA-Z0-9_\-]/', '_', $name );
	}
	?>
	<select id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $name ); ?>">
		<?php foreach ( $currencies as $code => $label ) : ?>
			<option value="<?php echo esc_attr( $code ); ?>" <?php selected( strtoupper( (string) $selected ), strtoupper( (string) $code ) ); ?>>
				<?php echo esc_html( $code . ' — ' . $label ); ?>
			</option>
		<?php endforeach; ?>
	</select>
	<?php
}

/**
 * Selector de productos reutilizable.
 *
 * @param string $name     Nombre del campo.
 * @param int    $selected ID seleccionado (0 = automático).
 * @param array  $products Productos disponibles.
 * @param string $id       Id del campo.
 */
function sastreria_product_select( $name, $selected, $products, $id = '' ) {
	if ( '' === $id ) {
		$id = preg_replace( '/[^a-zA-Z0-9_\-]/', '_', $name );
	}
	?>
	<select id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $name ); ?>">
		<option value="0" <?php selected( (int) $selected, 0 ); ?>><?php echo esc_html( 'Detección automática (por nombre del producto)' ); ?></option>
		<?php foreach ( $products as $product_id => $label ) : ?>
			<option value="<?php echo esc_attr( $product_id ); ?>" <?php selected( (int) $selected, (int) $product_id ); ?>>
				<?php echo esc_html( $label . ' (#' . $product_id . ')' ); ?>
			</option>
		<?php endforeach; ?>
	</select>
	<?php
}

/**
 * Renderiza la pantalla única de precios, monedas y tasas.
 */
function sastreria_render_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$settings       = sastreria_settings();
	$currencies     = sastreria_currencies();
	$base           = sastreria_base_currency();
	$product_options = sastreria_get_product_options();
	$pack_product_id = sastreria_get_pricing_product_id();
	$price_base      = sastreria_get_price( $base );
	$price_foreign   = sastreria_get_price( sastreria_display_currency() );
	$pairs           = sastreria_rate_pairs();
	$manual          = sastreria_manual_rate();

	if ( $pack_product_id && ! isset( $product_options[ $pack_product_id ] ) && sastreria_validate_product_id( $pack_product_id ) ) {
		$product_options[ $pack_product_id ] = get_the_title( $pack_product_id );
	}

	$detected_country  = sastreria_geolocate_country();
	$detected_currency = sastreria_currency_for_country( $detected_country );
	?>
	<div class="wrap">
		<h1>Sastreria — Precios y moneda</h1>

		<?php if ( isset( $_GET['refreshed'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification.Recommended ?>
			<div class="notice notice-success is-dismissible"><p>Tasas actualizadas.</p></div>
		<?php endif; ?>
		<?php if ( isset( $_GET['settings-updated'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification.Recommended ?>
			<div class="notice notice-success is-dismissible"><p>Cambios guardados.</p></div>
		<?php endif; ?>

		<p>
			Configura aquí el producto del Mega Paquete, la moneda por país de la tienda y las tasas de cambio.
			La portada muestra el precio en la moneda del visitante: moneda base en los países domésticos y moneda extranjera fuera de ellos.
		</p>

		<?php if ( ! $price_base['found'] ) : ?>
			<div class="notice notice-warning">
				<p><?php echo esc_html( 'No se encontró automáticamente el producto del Mega Paquete. Selecciónalo en la sección «Producto del Mega Paquete».' ); ?></p>
			</div>
		<?php endif; ?>

		<form method="post" action="options.php">
			<?php settings_fields( 'sastreria_settings_group' ); ?>

			<h2 class="title">Producto del Mega Paquete</h2>
			<table class="form-table" role="presentation">
				<tbody>
					<tr>
						<th scope="row"><label for="sastreria_pack_product_id">Producto</label></th>
						<td>
							<?php sastreria_product_select( 'sastreria_settings[pack_product_id]', $settings['pack_product_id'], $product_options, 'sastreria_pack_product_id' ); ?>
							<p class="description">Producto de WooCommerce que alimenta el precio del Mega Paquete. Autodetección: ID 7652, SKU <code>SAST-398-PDF</code> o slug del producto.</p>
						</td>
					</tr>

					<tr>
						<th scope="row">Vista previa</th>
						<td>
							<p>
								<strong>Precio base:</strong>
								<?php if ( $price_base['found'] ) : ?>
									<?php echo esc_html( $price_base['product_name'] ); ?> -
									<?php echo esc_html( $price_base['display'] . ' ' . $price_base['currency'] ); ?>
								<?php else : ?>
									<?php echo esc_html( 'No se encontró el producto.' ); ?>
								<?php endif; ?>
								<br />
								<strong>Visitantes fuera de los países domésticos:</strong>
								<?php if ( $price_foreign['found'] ) : ?>
									<?php echo esc_html( $price_foreign['display'] . ' ' . $price_foreign['currency'] ); ?>
								<?php else : ?>
									<?php echo esc_html( '—' ); ?>
								<?php endif; ?>
							</p>
							<p class="description">La portada y la tienda usan la moneda del visitante: COP en Colombia y USD fuera. El precio sale del producto real de WooCommerce; si lo cambias, ambos se actualizan.</p>
						</td>
					</tr>
				</tbody>
			</table>

			<h2 class="title">Moneda por país</h2>
			<table class="form-table" role="presentation">
				<tbody>
					<tr>
						<th scope="row">Activar la moneda por país</th>
						<td>
							<label>
								<input type="checkbox" name="sastreria_settings[enabled]" value="1" <?php checked( ! empty( $settings['enabled'] ) ); ?> />
								Aplicar la moneda del visitante y convertir los precios de WooCommerce.
							</label>
							<p class="description">Si se desactiva, la tienda y la portada usan la moneda base.</p>
						</td>
					</tr>

					<tr>
						<th scope="row">Moneda base de la tienda</th>
						<td>
							<strong><?php echo esc_html( $base ); ?></strong>
							— <a href="<?php echo esc_url( admin_url( 'admin.php?page=wc-settings' ) ); ?>"><?php echo esc_html( 'se configura en WooCommerce' ); ?></a>.
							<p class="description">Los visitantes de los países domésticos ven y pagan en esta moneda. La portada también muestra esta moneda para ellos.</p>
						</td>
					</tr>

					<tr>
						<th scope="row"><label for="sastreria_domestic_countries">Países domésticos</label></th>
						<td>
							<input type="text" id="sastreria_domestic_countries" name="sastreria_settings[domestic_countries]" value="<?php echo esc_attr( $settings['domestic_countries'] ); ?>" class="regular-text" />
							<p class="description">Códigos ISO-2 separados por coma. Ejemplo: CO. Estos países usan la moneda base.</p>
						</td>
					</tr>

					<tr>
						<th scope="row"><label for="sastreria_foreign_currency">Moneda para visitantes fuera de los países domésticos</label></th>
						<td>
							<?php sastreria_currency_select( 'sastreria_settings[foreign_currency]', $settings['foreign_currency'], $currencies, 'sastreria_foreign_currency' ); ?>
							<p class="description">
								Los visitantes fuera de los países domésticos verán y pagarán en esta moneda. La portada también muestra esta moneda para ellos.
								Así, los productos y la portada se ven en COP dentro de Colombia y en USD fuera. Las pasarelas procesan el pedido en la moneda del visitante.
							</p>
						</td>
					</tr>

					<tr>
						<th scope="row"><label for="sastreria_fallback_currency">Moneda si no se detecta el país</label></th>
						<td>
							<?php sastreria_currency_select( 'sastreria_settings[fallback_currency]', $settings['fallback_currency'], $currencies, 'sastreria_fallback_currency' ); ?>
							<p class="description">Se usa cuando la geolocalización no puede determinar el país (VPN o IP no válida).</p>
						</td>
					</tr>

					<tr>
						<th scope="row">Conversión de importes</th>
						<td>
							<label>
								<input type="checkbox" name="sastreria_settings[convert_shipping]" value="1" <?php checked( ! empty( $settings['convert_shipping'] ) ); ?> />
								Convertir los costos de envío y sus impuestos.
							</label><br />
							<label>
								<input type="checkbox" name="sastreria_settings[convert_coupons]" value="1" <?php checked( ! empty( $settings['convert_coupons'] ) ); ?> />
								Convertir los cupones de descuento fijo (fixed_cart / fixed_product).
							</label>
						</td>
					</tr>
				</tbody>
			</table>

			<h2 class="title">Tasas de cambio</h2>
			<table class="form-table" role="presentation">
				<tbody>
					<tr>
						<th scope="row"><label for="sastreria_rate_source">Fuente de la tasa</label></th>
						<td>
							<select id="sastreria_rate_source" name="sastreria_settings[rate_source]">
								<option value="auto" <?php selected( $settings['rate_source'], 'auto' ); ?>>Automática (Yahoo → er-api → Google)</option>
								<option value="yahoo" <?php selected( $settings['rate_source'], 'yahoo' ); ?>>Solo Yahoo Finance</option>
								<option value="er_api" <?php selected( $settings['rate_source'], 'er_api' ); ?>>Solo open.er-api.com</option>
								<option value="google" <?php selected( $settings['rate_source'], 'google' ); ?>>Solo Google Finance (scraping)</option>
							</select>
							<p class="description">La misma fuente se usa para la tienda y para la portada.</p>
						</td>
					</tr>

					<tr>
						<th scope="row"><label for="sastreria_cache_ttl">Caché (minutos)</label></th>
						<td>
							<input type="number" min="1" step="1" id="sastreria_cache_ttl" name="sastreria_settings[cache_ttl]" value="<?php echo esc_attr( $settings['cache_ttl'] ); ?>" class="small-text" />
							<p class="description">720 = 12 horas (dos actualizaciones al día).</p>
						</td>
					</tr>

					<tr>
						<th scope="row"><label for="sastreria_manual_rate">Tasa manual (opcional)</label></th>
						<td>
							<input type="text" inputmode="decimal" id="sastreria_manual_rate" name="sastreria_settings[manual_rate]" value="<?php echo esc_attr( $settings['manual_rate'] ); ?>" class="regular-text" />
							<p class="description">
								Unidades de la moneda de destino por 1 unidad de la moneda base de la tienda (por ejemplo, USD por 1 COP). Si se indica, sustituye a las APIs en las conversiones.
							</p>
						</td>
					</tr>

					<tr>
						<th scope="row">Detección actual</th>
						<td>
							<p>
								País detectado por IP:
								<strong><?php echo esc_html( $detected_country ? $detected_country : '—' ); ?></strong>
								→ moneda para ese país:
								<strong><?php echo esc_html( $detected_currency ); ?></strong>
							</p>
							<p class="description">Los administradores siempre ven el área de administración en la moneda base.</p>
						</td>
					</tr>
				</tbody>
			</table>

			<h2 class="title">Estado de las tasas</h2>
			<table class="widefat striped" style="max-width: 980px;">
				<thead>
					<tr>
						<th>Conversión</th>
						<th>Par</th>
						<th>Tasa</th>
						<th>Fuente</th>
						<th>Actualizada</th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ( $pairs as $pair ) : ?>
						<?php
						$pair_rate   = sastreria_peek_rate( $pair['base'], $pair['target'] );
						$last_record = sastreria_get_last_rate_record( $pair['base'], $pair['target'] );
						$is_manual   = ( false !== $manual && $pair['base'] !== $pair['target'] );
						$source      = '';
						if ( $pair['base'] === $pair['target'] ) {
							$source = '—';
						} elseif ( $is_manual ) {
							$source = 'manual';
						} elseif ( is_array( $last_record ) && isset( $last_record['source'] ) ) {
							$source = (string) $last_record['source'];
						}
						?>
						<tr>
							<td><?php echo esc_html( $pair['label'] ); ?></td>
							<td><?php echo esc_html( $pair['base'] . ' → ' . $pair['target'] ); ?></td>
							<td>
								<?php
								if ( false !== $pair_rate ) {
									echo esc_html( number_format_i18n( (float) $pair_rate, 6 ) );
								} else {
									echo esc_html( 'Sin tasa' );
								}
								?>
							</td>
							<td><?php echo esc_html( '' !== $source ? sastreria_rate_source_label( $source ) : '—' ); ?></td>
							<td>
								<?php
								if ( ! $is_manual && $pair['base'] !== $pair['target'] && is_array( $last_record ) && isset( $last_record['time'] ) ) {
									echo esc_html( date_i18n( get_option( 'date_format' ) . ' ' . get_option( 'time_format' ), (int) $last_record['time'] ) );
								} else {
									echo esc_html( '—' );
								}
								?>
							</td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
			<p class="description">Pulsa «Actualizar tasas ahora» para consultar las fuentes y limpiar la caché.</p>

			<?php submit_button( 'Guardar cambios' ); ?>
		</form>

		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="sastreria_refresh_rate" />
			<?php wp_nonce_field( 'sastreria_refresh_rate' ); ?>
			<?php submit_button( 'Actualizar tasas ahora', 'secondary', 'submit', false ); ?>
		</form>

		<?php
		$foreign  = sastreria_display_currency();
		$gateways = array();
		if ( function_exists( 'WC' ) && WC()->payment_gateways() ) {
			foreach ( WC()->payment_gateways()->payment_gateways() as $gateway ) {
				if ( 'yes' !== $gateway->enabled ) {
					continue;
				}
				$supported = method_exists( $gateway, 'get_supported_currencies' ) ? (array) $gateway->get_supported_currencies() : array();
				$gateways[] = array(
					'title'     => $gateway->get_title(),
					'supports'  => empty( $supported ) || in_array( $foreign, $supported, true ),
				);
			}
		}
		?>
		<h2 class="title">Pasarelas de pago</h2>
		<?php if ( empty( $gateways ) ) : ?>
			<p class="description">No hay pasarelas de pago activas o WooCommerce no está disponible. Cuando actives una, aquí verás si acepta <?php echo esc_html( $foreign ); ?>.</p>
		<?php else : ?>
			<table class="widefat striped" style="max-width: 720px;">
				<thead><tr><th>Pasarela</th><th>Acepta <?php echo esc_html( $foreign ); ?></th></tr></thead>
				<tbody>
					<?php foreach ( $gateways as $gateway ) : ?>
						<tr>
							<td><?php echo esc_html( $gateway['title'] ); ?></td>
							<td><?php echo $gateway['supports'] ? esc_html( 'Sí' ) : esc_html( 'No - habilita ' . $foreign . ' en la pasarela' ); ?></td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		<?php endif; ?>
		<p class="description">El tema crea el pedido en la moneda del visitante; la pasarela recibe esa moneda. Para cobrar en <?php echo esc_html( $foreign ); ?> fuera de los países domésticos, la pasarela debe tener <?php echo esc_html( $foreign ); ?> habilitado.</p>
	</div>
	<?php
}
