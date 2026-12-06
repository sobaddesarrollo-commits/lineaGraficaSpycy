<?php
defined( 'ABSPATH' ) || exit;
if ( ! b14_bool( 'contacto_mostrar' ) ) { return; }
?>
<section class="section" id="contacto" aria-labelledby="contacto-t">
	<div class="wrap contact-info">
		<div>
			<h2 id="contacto-t" class="section__title"><?php b14_e( 'contacto_titulo' ); ?></h2>
			<p class="section__lead"><?php b14_e( 'contacto_texto' ); ?></p>
		</div>
		<?php get_template_part( 'template-parts/info-list' ); ?>
	</div>
</section>
