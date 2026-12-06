<?php defined( 'ABSPATH' ) || exit; get_header(); ?>
<section class="section section--page">
	<div class="wrap prose center">
		<p class="eyebrow">Error 404</p>
		<h1>Esta página no existe</h1>
		<p>Puede que el enlace haya cambiado. Vuelve al inicio o escríbenos por WhatsApp.</p>
		<p><a class="btn" href="<?php echo esc_url( home_url( '/' ) ); ?>">Ir al inicio</a></p>
	</div>
</section>
<?php get_footer();
