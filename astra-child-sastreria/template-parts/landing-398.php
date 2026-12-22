<?php
/**
 * Landing del pack de 398 patrones de costura.
 *
 * @package Sastreria_Child
 *
 * @var array $args Argumentos: embedded (bool).
 */

defined( 'ABSPATH' ) || exit;

$args     = isset( $args ) && is_array( $args ) ? $args : array();
$embedded = ! empty( $args['embedded'] );
$url_wa   = sastreria_url_whatsapp();

$precio = function_exists( 'sastreria_get_price' ) ? sastreria_get_price() : array( 'found' => false );
$catalogo_file = SASTRERIA_CHILD_DIR . '/data/catalogo.json';
$catalogo_data = is_readable( $catalogo_file ) ? json_decode( file_get_contents( $catalogo_file ), true ) : array();
$catalogo      = isset( $catalogo_data['disenos'] ) && is_array( $catalogo_data['disenos'] ) ? $catalogo_data['disenos'] : array();

$catalogo_por_slug = array();
foreach ( $catalogo as $catalogo_item ) {
	if ( ! empty( $catalogo_item['slug'] ) ) {
		$catalogo_por_slug[ $catalogo_item['slug'] ] = $catalogo_item;
	}
}

$especificaciones = array(
	'Formato'            => 'PDF',
	'Tamaño de página'   => 'Letter 8.5 × 11 pulgadas',
	'Escala'             => '1:1, imprimir al 100 %',
	'Sistema'            => 'Mosaico con portada, mapa de hojas y etiquetas',
	'Idioma'             => 'Español',
	'Marca'              => 'Sastreria.xyz',
	'Contenido'          => '398 PDFs / 73 diseños / 10.480 páginas',
	'Peso del pack'      => '20,93 MB',
	'Entrega'            => 'Descarga digital inmediata',
);

$pasos = array(
	'Descarga el archivo y descomprímelo.',
	'Abre la carpeta del diseño y elige el PDF de tu talla.',
	'Imprime en Letter al 100 %; no uses “ajustar a la página”.',
	'Une las hojas siguiendo las etiquetas A1, B2, etc.',
	'Corta, marca y cose.',
);

$perfiles = array(
	array(
		'icono' => 'scissors',
		'titulo' => 'Coses para ti o para tu familia',
		'texto'  => 'Encuentra la talla y el diseño que necesitas sin encargar patrones por separado.',
	),
	array(
		'icono' => 'tag',
		'titulo' => 'Confeccionas y vendes',
		'texto'  => 'Amplía tu catálogo con 73 diseños listos para producir en varias tallas.',
	),
	array(
		'icono' => 'layers',
		'titulo' => 'Talleres y academias',
		'texto'  => 'Una base completa para clase, práctica y demostración con patrones en escala real.',
	),
	array(
		'icono' => 'spark',
		'titulo' => 'Diseñadores y marcas',
		'texto'  => 'Bloques base y prendas para desarrollar prototipos y colecciones.',
	),
);

$faq = array(
	array(
		'p' => '¿Qué recibo al comprar?',
		'r' => 'Un archivo ZIP con 398 PDFs organizados en 73 carpetas, una por diseño.',
	),
	array(
		'p' => '¿Qué tallas incluye?',
		'r' => '65 diseños con tallas XS, S, M, L, XL y XXL (390 PDFs), 7 diseños de talla única (7 PDFs) y 1 diseño a medida.',
	),
	array(
		'p' => '¿Cómo imprimo a escala real?',
		'r' => 'Configura la impresora en tamaño carta (Letter) e imprime al 100 %, sin la opción “ajustar a la página”.',
	),
	array(
		'p' => '¿Cuántas páginas son?',
		'r' => '10.480 páginas en total, distribuidas en los 398 PDFs.',
	),
	array(
		'p' => '¿Los textos están en español?',
		'r' => 'Sí. Las instrucciones y etiquetas están en español, y la marca Sastreria.xyz aparece en la portada y en el pie de página.',
	),
	array(
		'p' => '¿Cómo recibo el archivo?',
		'r' => 'La entrega es digital e inmediata. El pack completo pesa 20,93 MB.',
	),
);
?>
<div class="sas-landing__inner<?php echo $embedded ? ' sas-landing--embedded' : ''; ?>">

	<!-- ============================== HERO ============================== -->
	<section class="sas-hero" aria-labelledby="sas-hero-title">
		<div class="sas-hero__lines" aria-hidden="true"></div>
		<div class="sas-wrap sas-hero__inner">
			<div class="sas-hero__copy">
				<p class="sas-eyebrow sas-eyebrow--light">Sastreria.xyz · Mega Paquete</p>
				<h1 id="sas-hero-title" class="sas-hero__title">398 patrones<br>de costura <em>en PDF</em></h1>
				<p class="sas-hero__claim">Tu taller completo, en un solo archivo.</p>
				<p class="sas-hero__lead">398 patrones organizados en 73 carpetas: una por diseño. Tallas XS–XXL y talla única. 10.480 páginas listas para imprimir, cortar y coser.</p>

				<ul class="sas-ticks">
					<li><?php echo sastreria_icon( 'check' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>Tallas XS–XXL</li>
					<li><?php echo sastreria_icon( 'check' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>Letter 1:1</li>
					<li><?php echo sastreria_icon( 'check' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>Textos en español</li>
					<li><?php echo sastreria_icon( 'check' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>Descarga inmediata</li>
				</ul>

				<?php if ( ! empty( $precio['found'] ) ) : ?>
				<p class="sas-precio">
					<span class="sas-precio__label">Mega Paquete</span>
					<strong class="sas-precio__valor"><?php echo esc_html( $precio['display'] ); ?></strong>
					<span class="sas-precio__moneda"><?php echo esc_html( $precio['currency'] ); ?></span>
				</p>
				<?php endif; ?>

				<div class="sas-actions">
					<?php
					echo sastreria_boton( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
						'Comprar el Mega Paquete',
						array(
							'estilo' => 'primary',
							'tamano' => 'lg',
						)
					);
					?>
					<a class="sas-btn sas-btn--ghost" href="#incluye">Ver qué incluye</a>
				</div>

				<p class="sas-hero__meta">Descarga digital inmediata · ZIP de 20,93 MB</p>
			</div>

			<div class="sas-hero__art sas-hero__art--sketches" aria-hidden="true">
				<span class="sas-hero__glow"></span>
				<?php
				// Collage de patrones: 9 bocetos reales en variante oscura, todos visibles a la vez.
				$hero_columns = array(
					array(
						array( 'slug' => 'abrigo-largo-mujer', 'peso' => 2.2, 'giro' => -1.6 ),
						array( 'slug' => 'pantalon-chino', 'peso' => 1.5, 'giro' => 1.1 ),
						array( 'slug' => 'bolso-de-mano', 'peso' => 1.3, 'giro' => -1.0 ),
					),
					array(
						array( 'slug' => 'sudadera-con-capucha', 'peso' => 1.7, 'giro' => 1.5 ),
						array( 'slug' => 'camisa-de-botones-hombre', 'peso' => 1.9, 'giro' => -1.2 ),
						array( 'slug' => 'falda-lapiz', 'peso' => 1.4, 'giro' => 1.2 ),
					),
					array(
						array( 'slug' => 'vestido-lencero', 'peso' => 2.0, 'giro' => -1.2 ),
						array( 'slug' => 'chaqueta-bomber', 'peso' => 1.6, 'giro' => 1.4 ),
						array( 'slug' => 'sombrero-cazador', 'peso' => 1.5, 'giro' => -1.5 ),
					),
				);
				?>
				<div class="sas-collage">
					<?php foreach ( $hero_columns as $hero_col_i => $hero_col ) : ?>
						<div class="sas-collage__col sas-collage__col--<?php echo (int) ( $hero_col_i + 1 ); ?>">
							<?php foreach ( $hero_col as $hero_item ) : ?>
								<?php
								$hero_slug = $hero_item['slug'];
								$hero_data = isset( $catalogo_por_slug[ $hero_slug ] ) ? $catalogo_por_slug[ $hero_slug ] : null;
								if ( ! $hero_data || empty( $hero_data['imagenes']['frente']['oscuro'] ) ) {
									continue;
								}
								$hero_file = 'bocetos/' . $hero_slug . '/' . $hero_data['imagenes']['frente']['oscuro'];
								if ( ! file_exists( SASTRERIA_CHILD_DIR . '/assets/' . $hero_file ) ) {
									continue;
								}
								?>
								<figure class="sas-collage__card" style="--w:<?php echo esc_attr( $hero_item['peso'] ); ?>;--r:<?php echo esc_attr( $hero_item['giro'] ); ?>deg">
									<span class="sas-collage__img">
										<img src="<?php echo esc_url( sastreria_asset( $hero_file ) ); ?>" alt="" width="1600" height="1600" loading="eager" decoding="async">
									</span>
									<figcaption class="sas-collage__name"><?php echo esc_html( $hero_data['nombre'] ); ?></figcaption>
								</figure>
							<?php endforeach; ?>
						</div>
					<?php endforeach; ?>
				</div>
				<span class="sas-art-tag"><b>398</b><span>PDFs · 73 diseños</span></span>
			</div>
		</div>
	</section>

	<!-- ============================== CATÁLOGO ============================== -->
	<section class="sas-section sas-catalogo" id="catalogo">
		<div class="sas-wrap">
			<header class="sas-head">
				<p class="sas-eyebrow">02 - Catálogo</p>
				<h2 class="sas-h2">Los 73 diseños del Mega Paquete</h2>
				<p class="sas-sub">Cada diseño muestra su boceto real cuando está disponible. Toca una tarjeta para ampliar el frente y la espalda cuando esté disponible.</p>
			</header>

			<?php
			$cat_labels = array();
			$cat_counts = array();
			foreach ( $catalogo as $diseno ) {
				$cat_key = $diseno['categoria'];
				$cat_counts[ $cat_key ] = isset( $cat_counts[ $cat_key ] ) ? $cat_counts[ $cat_key ] + 1 : 1;
				$cat_labels[ $cat_key ] = $diseno['categoria_label'];
			}
			$cat_order = array( 'prenda', 'accesorio', 'bloque', 'interior', 'disfraz', 'juguete', 'historico', 'bebe' );
			?>
			<div class="sas-cat__toolbar">
				<div class="sas-cat__filters" role="group" aria-label="Filtrar por categoría">
					<button type="button" class="sas-cat__filter is-active" data-sas-cat-filter="all" aria-pressed="true">Todas <span><?php echo esc_html( count( $catalogo ) ); ?></span></button>
					<?php foreach ( $cat_order as $cat_key ) : ?>
						<?php if ( empty( $cat_counts[ $cat_key ] ) ) : continue; endif; ?>
						<button type="button" class="sas-cat__filter" data-sas-cat-filter="<?php echo esc_attr( $cat_key ); ?>" aria-pressed="false"><?php echo esc_html( $cat_labels[ $cat_key ] ); ?> <span><?php echo esc_html( $cat_counts[ $cat_key ] ); ?></span></button>
					<?php endforeach; ?>
				</div>
				<label class="sas-cat__search">
					<span class="sas-sr">Buscar diseño</span>
					<input type="search" id="sas-cat-search" placeholder="Buscar diseño..." autocomplete="off">
				</label>
			</div>

			<p class="sas-cat__count" id="sas-cat-count" aria-live="polite">Mostrando <?php echo esc_html( count( $catalogo ) ); ?> diseños</p>

			<div class="sas-cat__grid" id="sas-cat-grid">
				<?php foreach ( $catalogo as $diseno ) : ?>
					<?php
					$front_rel  = ! empty( $diseno['imagenes']['frente']['claro'] ) ? 'bocetos/' . $diseno['slug'] . '/' . $diseno['imagenes']['frente']['claro'] : '';
					$back_rel   = ! empty( $diseno['imagenes']['espalda']['claro'] ) ? 'bocetos/' . $diseno['slug'] . '/' . $diseno['imagenes']['espalda']['claro'] : '';
					$has_front  = '' !== $front_rel && file_exists( SASTRERIA_CHILD_DIR . '/assets/' . $front_rel );
					$has_back   = '' !== $back_rel && file_exists( SASTRERIA_CHILD_DIR . '/assets/' . $back_rel );
					$front      = $has_front ? sastreria_asset( $front_rel ) : '';
					$back       = $has_back ? sastreria_asset( $back_rel ) : '';
					?>
					<?php if ( $has_front ) : ?>
						<article class="sas-cat__card" data-slug="<?php echo esc_attr( $diseno['slug'] ); ?>" data-nombre="<?php echo esc_attr( $diseno['nombre'] ); ?>" data-categoria="<?php echo esc_attr( $diseno['categoria'] ); ?>" data-tallas="<?php echo esc_attr( $diseno['tallas'] ); ?>" data-has-back="<?php echo $has_back ? '1' : '0'; ?>" data-front="<?php echo esc_url( $front ); ?>" data-back="<?php echo esc_url( $back ); ?>">
							<button type="button" class="sas-cat__open" data-sas-cat-open aria-label="Ver boceto de <?php echo esc_attr( $diseno['nombre'] ); ?>">
								<span class="sas-cat__media">
									<img class="sas-cat__img sas-cat__front" src="<?php echo esc_url( $front ); ?>" alt="Boceto de <?php echo esc_attr( $diseno['nombre'] ); ?>" width="1600" height="1600" loading="lazy" decoding="async">
									<?php if ( $has_back ) : ?>
										<img class="sas-cat__img sas-cat__back" src="<?php echo esc_url( $back ); ?>" alt="Boceto de la espalda de <?php echo esc_attr( $diseno['nombre'] ); ?>" width="1600" height="1600" loading="lazy" decoding="async">
									<?php endif; ?>
									<span class="sas-cat__tag"><?php echo esc_html( $diseno['categoria_label'] ); ?></span>
									<span class="sas-cat__flip"><?php echo $has_back ? esc_html( 'Frente / Espalda' ) : esc_html( 'Frente' ); ?></span>
								</span>
								<span class="sas-cat__body">
									<span class="sas-cat__name"><?php echo esc_html( $diseno['nombre'] ); ?></span>
									<span class="sas-cat__meta"><?php echo esc_html( $diseno['tallas'] ); ?></span>
								</span>
							</button>
						</article>
					<?php else : ?>
						<article class="sas-cat__card sas-cat__card--noimg" data-slug="<?php echo esc_attr( $diseno['slug'] ); ?>" data-nombre="<?php echo esc_attr( $diseno['nombre'] ); ?>" data-categoria="<?php echo esc_attr( $diseno['categoria'] ); ?>" data-tallas="<?php echo esc_attr( $diseno['tallas'] ); ?>">
							<div class="sas-cat__noimg">
								<span class="sas-cat__tag sas-cat__tag--static"><?php echo esc_html( $diseno['categoria_label'] ); ?></span>
								<span class="sas-cat__name"><?php echo esc_html( $diseno['nombre'] ); ?></span>
								<span class="sas-cat__meta"><?php echo esc_html( $diseno['tallas'] ); ?></span>
							</div>
						</article>
					<?php endif; ?>
				<?php endforeach; ?>
			</div>
			<p class="sas-cat__empty" id="sas-cat-empty" hidden>No hay diseños que coincidan con la búsqueda.</p>
		</div>
	</section>

	<!-- Modal del catálogo -->
	<div class="sas-catmodal" id="sas-catmodal" aria-hidden="true">
		<div class="sas-catmodal__backdrop" data-sas-cat-close></div>
		<div class="sas-catmodal__panel" role="dialog" aria-modal="true" aria-labelledby="sas-catmodal-title">
			<button type="button" class="sas-catmodal__close" data-sas-cat-close aria-label="Cerrar">&times;</button>
			<div class="sas-catmodal__media">
				<img id="sas-catmodal-img" src="" alt="">
			</div>
			<div class="sas-catmodal__info">
				<p class="sas-catmodal__kicker">Boceto del patrón</p>
				<h3 id="sas-catmodal-title"></h3>
				<p class="sas-catmodal__meta" id="sas-catmodal-meta"></p>
				<div class="sas-catmodal__views" id="sas-catmodal-views"></div>
			</div>
		</div>
	</div>

	<!-- ============================== FRANJA DE COMPRA ============================== -->
	<section class="sas-cta-hero" aria-label="Comprar el Mega Paquete">
		<div class="sas-wrap sas-cta-hero__inner">
			<div class="sas-cta-hero__copy">
				<p class="sas-cta-hero__kicker">Mega Paquete · 398 PDFs · 73 diseños</p>
				<p class="sas-cta-hero__title">Tu taller completo, listo para descargar.</p>
				<p class="sas-cta-hero__text">Pago único · Descarga digital inmediata · Tallas XS–XXL y única.</p>
			</div>
			<div class="sas-cta-hero__buy">
				<?php if ( ! empty( $precio['found'] ) ) : ?>
					<p class="sas-cta-hero__price">
						<span>Mega Paquete</span>
						<strong><?php echo esc_html( $precio['display'] ); ?></strong>
						<em><?php echo esc_html( $precio['currency'] ); ?></em>
					</p>
				<?php endif; ?>
				<div class="sas-cta-hero__actions">
					<?php
					echo sastreria_boton( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
						'Comprar el Mega Paquete',
						array(
							'estilo' => 'primary',
						)
					);
					?>
					<a class="sas-cta-hero__link" href="#catalogo">Ver catálogo</a>
				</div>
			</div>
		</div>
	</section>

	<!-- ============================== CIFRAS ============================== -->
	<section class="sas-stats" aria-label="Cifras del pack">
		<div class="sas-wrap">
			<div class="sas-stats__grid">
				<div class="sas-stat"><b>398</b><span>PDFs</span></div>
				<div class="sas-stat"><b>73</b><span>Diseños</span></div>
				<div class="sas-stat"><b>10.480</b><span>Páginas</span></div>
				<div class="sas-stat"><b>20,93 MB</b><span>Peso del ZIP</span></div>
			</div>
		</div>
	</section>

	<!-- ============================== QUÉ INCLUYE ============================== -->
	<section class="sas-section" id="incluye">
		<div class="sas-wrap">
			<header class="sas-head">
				<p class="sas-eyebrow">03 - Contenido</p>
				<h2 class="sas-h2">Todo lo que recibes</h2>
				<p class="sas-sub">Un pack pensado para coser sin depender de patrones sueltos: todo el catálogo en un solo ZIP, con cada diseño y cada talla en su archivo.</p>
			</header>


			<div class="sas-cards">
				<article class="sas-card">
					<span class="sas-card__icon"><?php echo sastreria_icon( 'docs' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					<h3>398 PDFs en 73 carpetas</h3>
					<p>Una carpeta por diseño, con la talla en el nombre de cada archivo para que encuentres el tuyo al instante.</p>
				</article>
				<article class="sas-card">
					<span class="sas-card__icon"><?php echo sastreria_icon( 'printer' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					<h3>Tallas XS–XXL</h3>
					<p>65 diseños con seis tallas cada uno: 390 PDFs listos para imprimir en escala real.</p>
				</article>
				<article class="sas-card">
					<span class="sas-card__icon"><?php echo sastreria_icon( 'star' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					<h3>Siete de talla única</h3>
					<p>Accesorios, juguetes y diseños que no necesitan tallaje, también incluidos.</p>
				</article>
				<article class="sas-card">
					<span class="sas-card__icon"><?php echo sastreria_icon( 'globe' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					<h3>Textos en español</h3>
					<p>Portada, etiquetas y pie de página en español, con la marca Sastreria.xyz.</p>
				</article>
				<article class="sas-card">
					<span class="sas-card__icon"><?php echo sastreria_icon( 'map' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					<h3>Portada técnica</h3>
					<p>Mapa de hojas y etiquetas A1, B2… para unir el mosaico sin errores.</p>
				</article>
				<article class="sas-card">
					<span class="sas-card__icon"><?php echo sastreria_icon( 'printer' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					<h3>Letter 1:1 en mosaico</h3>
					<p>Imprime al 100 %, sin ajustar a la página, y une las hojas siguiendo las etiquetas.</p>
				</article>
			</div>

			<p class="sas-prose">Ideal si coses para ti, para tu familia o para vender. También es una base completa para talleres, academias y emprendimientos de moda que necesitan un catálogo amplio de patrones en un solo lugar.</p>


			<aside class="sas-cta-band">
				<div class="sas-cta-band__copy">
					<p class="sas-cta-band__kicker">Acceso inmediato</p>
					<p class="sas-cta-band__title">Llévate los 398 patrones hoy mismo</p>
					<p class="sas-cta-band__text">73 diseños · 10.480 páginas · ZIP de 20,93 MB</p>
				</div>
				<?php
				echo sastreria_boton( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					'Comprar el Mega Paquete',
					array(
						'estilo' => 'light',
						'tamano' => 'lg',
						'icono'  => 'arrow',
					)
				);
				?>
			</aside>
		</div>
	</section>


	<!-- ============================== CONTENIDO EXACTO ============================== -->
	<section class="sas-section sas-section--paper" id="contenido-exacto">
		<div class="sas-wrap">
			<div class="sas-split sas-split--table">
				<div>
					<header class="sas-head">
						<p class="sas-eyebrow">04 — Inventario</p>
						<h2 class="sas-h2">Contenido exacto</h2>
						<p class="sas-sub">Sin cuentas raras: esto es lo que hay dentro del ZIP, diseño por diseño y PDF por PDF.</p>
					</header>

					<div class="sas-table-wrap">
						<table class="sas-table">
							<thead>
								<tr>
									<th scope="col">Tipo</th>
									<th scope="col">Diseños</th>
									<th scope="col">PDFs</th>
								</tr>
							</thead>
							<tbody>
								<tr>
									<td>Diseños con tallas XS–XXL</td>
									<td>65</td>
									<td>390</td>
								</tr>
								<tr>
									<td>Diseños de talla única</td>
									<td>7</td>
									<td>7</td>
								</tr>
								<tr>
									<td>Diseño a medida</td>
									<td>1</td>
									<td>1</td>
								</tr>
							</tbody>
							<tfoot>
								<tr>
									<td>Total</td>
									<td>73</td>
									<td>398</td>
								</tr>
							</tfoot>
						</table>
					</div>
					<p class="sas-fineprint">Los 65 diseños con tallas incluyen XS, S, M, L, XL y XXL.</p>
				</div>

				<aside class="sas-panel">
					<p class="sas-panel__kicker">En números</p>
					<ul class="sas-panel__list">
						<li><b>398</b><span>PDFs independientes</span></li>
						<li><b>73</b><span>carpetas, una por diseño</span></li>
						<li><b>10.480</b><span>páginas en total</span></li>
						<li><b>20,93 MB</b><span>pesa el ZIP completo</span></li>
					</ul>
					<p class="sas-panel__note">Los nombres de los diseños están en español; no se usan nombres técnicos.</p>
				</aside>
			</div>
		</div>
	</section>

	<!-- ============================== ORGANIZACIÓN ============================== -->
	<section class="sas-section" id="organizacion">
		<div class="sas-wrap">
			<header class="sas-head">
				<p class="sas-eyebrow">05 — Estructura</p>
				<h2 class="sas-h2">Cómo está organizado</h2>
				<p class="sas-sub">Cada diseño tiene su propia carpeta y cada PDF incluye la talla en el nombre del archivo.</p>
			</header>

			<div class="sas-split">
				<pre class="sas-tree"><code>todo los pdfs Sastreria/
├─ Abrigo largo (hombre)/
│  └─ Abrigo largo (hombre) – Talla M (38).pdf
├─ Bolso de mano/
│  └─ Bolso de mano – Talla única.pdf
└─ Pantalón chino/
   └─ Pantalón chino – Talla L (42).pdf</code></pre>

				<div class="sas-notes">
					<div class="sas-note">
						<b>Talla en el nombre</b>
						<p>Elige el PDF de tu talla sin abrir los demás archivos del diseño.</p>
					</div>
					<div class="sas-note">
						<b>Una carpeta por diseño</b>
						<p>73 carpetas y 398 archivos, ordenados igual que un catálogo de taller.</p>
					</div>
					<div class="sas-note">
						<b>Misma escala en todo el pack</b>
						<p>Todos los PDF están en Letter 1:1 y se imprimen en mosaico.</p>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- ============================== ESPECIFICACIONES ============================== -->
	<section class="sas-section" id="especificaciones">
		<div class="sas-wrap">
			<div class="sas-split sas-split--table">
				<div>
					<header class="sas-head">
						<p class="sas-eyebrow">06 — Ficha técnica</p>
						<h2 class="sas-h2">Especificaciones</h2>
						<p class="sas-sub">Todo lo que necesitas saber antes de imprimir.</p>
					</header>

					<div class="sas-table-wrap">
						<table class="sas-table sas-table--specs">
							<tbody>
								<?php foreach ( $especificaciones as $dato => $valor ) : ?>
									<tr>
										<th scope="row"><?php echo esc_html( $dato ); ?></th>
										<td><?php echo esc_html( $valor ); ?></td>
									</tr>
								<?php endforeach; ?>
							</tbody>
						</table>
					</div>
				</div>

				<aside class="sas-panel sas-panel--dark">
					<p class="sas-panel__kicker">Antes de cortar</p>
					<p class="sas-panel__title">Configura la impresora en tamaño carta.</p>
					<p class="sas-panel__text">Selecciona Letter (8.5 × 11 pulgadas).</p>
				</aside>
			</div>
		</div>
	</section>

	<!-- ============================== IMPRIMIR ============================== -->
	<section class="sas-section sas-section--dark" id="imprimir">
		<div class="sas-wrap">
			<header class="sas-head">
				<p class="sas-eyebrow sas-eyebrow--light">07 — Impresión</p>
				<h2 class="sas-h2">Cómo imprimir</h2>
				<p class="sas-sub">Cinco pasos para imprimir y cortar.</p>
			</header>

			<ol class="sas-steps">
				<?php foreach ( $pasos as $paso ) : ?>
					<li class="sas-step"><p><?php echo esc_html( $paso ); ?></p></li>
				<?php endforeach; ?>
			</ol>

			<div class="sas-callout">
				<span class="sas-callout__icon"><?php echo sastreria_icon( 'printer' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				<div>
					<b>Configura el papel en tamaño carta.</b>
					<p>Selecciona Letter (8.5 × 11 pulgadas). No uses “ajustar a la página”.</p>
				</div>
			</div>
		</div>
	</section>

	<!-- ============================== PARA QUIÉN ============================== -->
	<section class="sas-section" id="para-quien">
		<div class="sas-wrap">
			<header class="sas-head">
				<p class="sas-eyebrow">08 — Para quién</p>
				<h2 class="sas-h2">Pensado para quien cose en serio</h2>
				<p class="sas-sub">Del proyecto personal al taller que produce todos los días.</p>
			</header>

			<div class="sas-profiles">
				<?php foreach ( $perfiles as $perfil ) : ?>
					<article class="sas-profile">
						<span class="sas-profile__icon"><?php echo sastreria_icon( $perfil['icono'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						<h3><?php echo esc_html( $perfil['titulo'] ); ?></h3>
						<p><?php echo esc_html( $perfil['texto'] ); ?></p>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<!-- ============================== FAQ ============================== -->
	<section class="sas-section sas-section--paper" id="faq">
		<div class="sas-wrap sas-wrap--narrow">
			<header class="sas-head">
				<p class="sas-eyebrow">09 — Dudas</p>
				<h2 class="sas-h2">Preguntas frecuentes</h2>
			</header>

			<div class="sas-accs">
				<?php foreach ( $faq as $item ) : ?>
					<details class="sas-acc sas-acc--faq">
						<summary>
							<span class="sas-acc__name"><?php echo esc_html( $item['p'] ); ?></span>
							<svg class="sas-acc__chev" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M6 9l6 6 6-6"/></svg>
						</summary>
						<div class="sas-acc__body">
							<p><?php echo esc_html( $item['r'] ); ?></p>
						</div>
					</details>
				<?php endforeach; ?>
			</div>

			<p class="sas-faq-wa">
				<a class="sas-link-wa" href="<?php echo esc_url( $url_wa ); ?>" target="_blank" rel="noopener">
					<?php echo sastreria_icon_whatsapp(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<span>¿Te queda alguna duda? Escríbenos por WhatsApp</span>
				</a>
			</p>
		</div>
	</section>

	<!-- ============================== CIERRE ============================== -->
	<section class="sas-final" aria-labelledby="sas-final-title">
		<div class="sas-final__art" aria-hidden="true">
			<img src="<?php echo esc_url( sastreria_asset( 'bocetos/abrigo-largo-hombre/frente_oscuro.svg' ) ); ?>" alt="" width="1600" height="1600" loading="lazy" decoding="async">
		</div>
		<div class="sas-wrap">
			<div class="sas-final__copy">
				<p class="sas-eyebrow sas-eyebrow--light">Empieza hoy</p>
				<h2 id="sas-final-title" class="sas-final__title">Tu taller completo,<br>listo para imprimir.</h2>
				<p class="sas-final__lead">398 patrones, 73 diseños y 10.480 páginas en un solo ZIP. Elige el diseño, imprime tu talla y ponte a coser.</p>

				<?php if ( ! empty( $precio['found'] ) ) : ?>
				<p class="sas-final__price">
					<span>Mega Paquete</span>
					<strong><?php echo esc_html( $precio['display'] ); ?></strong>
					<em><?php echo esc_html( $precio['currency'] ); ?></em>
				</p>
				<?php endif; ?>

				<div class="sas-actions">
					<?php
					echo sastreria_boton( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
						'Comprar el Mega Paquete',
						array(
							'estilo' => 'primary',
							'tamano' => 'lg',
						)
					);
					?>
					<a class="sas-btn sas-btn--ghost" href="<?php echo esc_url( $url_wa ); ?>" target="_blank" rel="noopener">
						<?php echo sastreria_icon_whatsapp(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						Hablar por WhatsApp
					</a>
				</div>

				<ul class="sas-final__meta">
					<li><?php echo sastreria_icon( 'check' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>Descarga inmediata</li>
					<li><?php echo sastreria_icon( 'check' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>Letter 1:1</li>
					<li><?php echo sastreria_icon( 'check' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>Textos en español</li>
				</ul>
			</div>
		</div>
	</section>

</div>
