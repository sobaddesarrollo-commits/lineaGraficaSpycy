<?php
defined( 'ABSPATH' ) || exit;
if ( ! b14_bool( 'reserva_mostrar' ) ) { return; }
?>
<section class="section section--form" id="reservar" aria-labelledby="reserva-t">
	<div class="wrap wrap--narrow">
		<header class="section__head center">
			<h2 id="reserva-t" class="section__title"><?php b14_e( 'reserva_titulo' ); ?></h2>
			<p class="section__lead"><?php b14_e( 'reserva_texto' ); ?></p>
		</header>
		<?php get_template_part( 'template-parts/form', null, array( 'variant' => 'short' ) ); ?>
	</div>
</section>
