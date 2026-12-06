<?php
defined( 'ABSPATH' ) || exit;
$ben   = b14_pairs( b14_get( 'beneficios' ) );
$pasos = b14_pairs( b14_get( 'pasos' ) );
?>
<section class="section section--booking" id="reservar" aria-labelledby="form-t">
	<div class="wrap booking">
		<div class="booking__side">
			<?php if ( $ben ) : ?>
				<h2 class="side__title"><?php b14_e( 'beneficios_titulo' ); ?></h2>
				<ul class="benefits">
					<?php foreach ( $ben as $b ) : ?>
						<li><?php echo b14_icon( 'check', 22 ); // phpcs:ignore ?><span><strong><?php echo esc_html( $b[0] ); ?></strong><?php echo esc_html( $b[1] ); ?></span></li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>

			<div class="side__photos">
				<?php echo b14_img( 'foto_1_img', array( 'size' => 'b14-card', 'alt' => 'Trabajo en B14 Tattoo Studio', 'label' => 'Foto 1 del estudio', 'ratio' => '4 / 5', 'sizes' => '(min-width: 900px) 20vw, 50vw' ) ); // phpcs:ignore ?>
				<?php echo b14_img( 'foto_2_img', array( 'size' => 'b14-card', 'alt' => 'Trabajo en B14 Tattoo Studio', 'label' => 'Foto 2 del estudio', 'ratio' => '4 / 5', 'sizes' => '(min-width: 900px) 20vw, 50vw' ) ); // phpcs:ignore ?>
			</div>

			<?php if ( $pasos ) : ?>
				<h2 class="side__title"><?php b14_e( 'pasos_titulo' ); ?></h2>
				<ol class="timeline">
					<?php foreach ( $pasos as $n => $p ) : ?>
						<li><span class="timeline__n" aria-hidden="true"><?php echo (int) ( $n + 1 ); ?></span><span><strong><?php echo esc_html( $p[0] ); ?></strong><?php echo esc_html( $p[1] ); ?></span></li>
					<?php endforeach; ?>
				</ol>
			<?php endif; ?>
		</div>

		<div class="booking__form">
			<h2 id="form-t" class="side__title"><?php b14_e( 'form_titulo' ); ?></h2>
			<p><?php b14_e( 'form_texto' ); ?></p>
			<?php get_template_part( 'template-parts/form', null, array( 'variant' => 'full' ) ); ?>
			<p class="booking__alt">¿Prefieres escribir directo? <a href="<?php echo esc_url( b14_wa_url() ); ?>" target="_blank" rel="noopener noreferrer">Abrir WhatsApp</a></p>
		</div>
	</div>
</section>
