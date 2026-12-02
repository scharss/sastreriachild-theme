<?php
/**
 * Portada del sitio: landing del pack de 398 patrones.
 *
 * WordPress usa este archivo automáticamente para la página de inicio cuando
 * el tema hijo está activo. No requiere crear una página ni cambiar
 * Ajustes → Lectura.
 *
 * Para desactivarlo:
 * add_filter( 'sastreria_landing_en_inicio', '__return_false' );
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
