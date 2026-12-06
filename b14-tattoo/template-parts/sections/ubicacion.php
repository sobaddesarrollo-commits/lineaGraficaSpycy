<?php
defined( 'ABSPATH' ) || exit;
?>
<section class="section section--skin" id="ubicacion" aria-labelledby="ubi-t">
	<div class="wrap location">
		<div>
			<h2 id="ubi-t" class="section__title"><?php b14_e( 'info_titulo' ); ?></h2>
			<p class="section__lead"><?php b14_e( 'info_texto' ); ?></p>
			<?php get_template_part( 'template-parts/info-list' ); ?>
		</div>
		<div><?php echo b14_img( 'info_img', array( 'size' => 'b14-wide', 'alt' => 'Fachada de B14 Tattoo Studio en Quito', 'label' => 'Foto del estudio', 'ratio' => '4 / 3', 'sizes' => '(min-width: 900px) 45vw, 100vw' ) ); // phpcs:ignore ?></div>
	</div>
</section>
