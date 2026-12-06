<?php
defined( 'ABSPATH' ) || exit;
if ( ! b14_bool( 'trabajos_mostrar' ) ) { return; }
$alt = (string) b14_get( 'trabajos_alt' );
?>
<section class="section" id="trabajos" aria-labelledby="trabajos-t">
	<div class="wrap">
		<header class="section__head">
			<h2 id="trabajos-t" class="section__title"><?php b14_e( 'trabajos_titulo' ); ?></h2>
			<p class="section__lead"><?php b14_e( 'trabajos_texto' ); ?></p>
		</header>
		<ul class="gallery">
			<?php for ( $i = 1; $i <= 6; $i++ ) : ?>
				<li class="gallery__item"><?php echo b14_img( "trabajo_{$i}_img", array( 'size' => 'b14-card', 'alt' => $alt, 'label' => 'Foto de trabajo ' . $i, 'ratio' => '1 / 1', 'sizes' => '(min-width: 900px) 33vw, 50vw' ) ); // phpcs:ignore ?></li>
			<?php endfor; ?>
		</ul>
		<?php $ig = b14_social(); if ( isset( $ig['instagram'] ) ) : ?>
			<p class="center"><a class="btn btn--ghost" href="<?php echo esc_url( $ig['instagram'][1] ); ?>" target="_blank" rel="noopener noreferrer"><?php echo b14_icon( 'instagram', 18 ); // phpcs:ignore ?> Ver más en Instagram</a></p>
		<?php endif; ?>
	</div>
</section>
