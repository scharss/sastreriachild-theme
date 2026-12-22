<?php
/**
 * Portada del sitio: catálogo y oferta del Mega Paquete de Sastrería.
 *
 * @package Sastreria_Child
 */

defined( 'ABSPATH' ) || exit;
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class( 'sas-landing-page' ); ?>>

<a class="sas-skip" href="#sas-main">Saltar al contenido</a>

<header class="sas-nav" id="sas-nav">
	<div class="sas-wrap sas-nav__inner">
		<a class="sas-nav__brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="Sastreria.xyz, inicio">
			Sastreria<span>.xyz</span>
		</a>

		<nav class="sas-nav__nav" aria-label="Menú principal">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'sastreria_principal',
					'container'      => false,
					'menu_class'     => 'sas-menu',
					'fallback_cb'    => 'sastreria_menu_fallback',
					'depth'          => 1,
				)
			);
			?>
		</nav>

		<div class="sas-nav__actions">
			<a class="sas-btn sas-btn--primary sas-btn--sm sas-nav__cta" href="<?php echo esc_url( sastreria_url_producto() ); ?>">Comprar el Mega Paquete</a>
			<button class="sas-nav__toggle" type="button" aria-controls="sas-drawer" aria-expanded="false" aria-label="Abrir menú">
				<span></span><span></span>
			</button>
		</div>
	</div>
</header>

<div class="sas-drawer" id="sas-drawer" aria-hidden="true">
	<div class="sas-drawer__backdrop" data-sas-drawer-close></div>
	<div class="sas-drawer__panel" role="dialog" aria-modal="true" aria-label="Menú lateral">
		<div class="sas-drawer__head">
			<span class="sas-nav__brand">Sastreria<span>.xyz</span></span>
			<button class="sas-drawer__close" type="button" aria-label="Cerrar menú" data-sas-drawer-close>&times;</button>
		</div>
		<nav class="sas-drawer__nav" aria-label="Menú lateral">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'sastreria_lateral',
					'container'      => false,
					'menu_class'     => 'sas-menu sas-menu--drawer',
					'fallback_cb'    => 'sastreria_menu_fallback',
					'depth'          => 1,
				)
			);
			?>
		</nav>
		<a class="sas-btn sas-btn--primary sas-drawer__cta" href="<?php echo esc_url( sastreria_url_producto() ); ?>">Comprar el Mega Paquete</a>
		<p class="sas-drawer__note">398 PDFs · 73 diseños · Tallas XS–XXL</p>
	</div>
</div>

<main id="sas-main" class="sas-landing" role="main">
	<?php
	get_template_part(
		'template-parts/landing',
		'398',
		array(
			'embedded' => false,
		)
	);
	?>
</main>

<footer class="sas-footer">
	<div class="sas-wrap sas-footer__inner">
		<div class="sas-footer__brand">
			<a class="sas-nav__brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">Sastreria<span>.xyz</span></a>
			<p>Patrones de costura en PDF.<br>Letter 1:1 · Tallas XS–XXL.</p>
		</div>
		<nav class="sas-footer__nav" aria-label="Menú del pie">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'sastreria_pie',
					'container'      => false,
					'menu_class'     => 'sas-footer__menu',
					'fallback_cb'    => 'sastreria_menu_fallback',
					'depth'          => 1,
				)
			);
			?>
		</nav>
	</div>
	<div class="sas-wrap sas-footer__base">
		<span>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> Sastreria.xyz</span>
		<span>Mega Paquete de Patrones</span>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
