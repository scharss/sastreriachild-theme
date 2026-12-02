<?php
/**
 * Template Name: Sastrería 398 — Landing
 * Template Post Type: page
 *
 * Plantilla de página a ancho completo para vender el pack de 398 patrones.
 *
 * @package Sastreria_Child
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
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
<?php
get_footer();
