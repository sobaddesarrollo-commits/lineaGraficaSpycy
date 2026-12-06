<?php
defined( 'ABSPATH' ) || exit;
$estilos  = b14_estilos_query();
$artistas = b14_artistas_query();
$boton    = (string) b14_get( 'estilos_boton' );
if ( ! $estilos ) {
	echo '<section class="section"><div class="wrap"><p>Aún no hay estilos publicados.</p></div></section>';
	return;
}
?>
<section class="section" id="lista-estilos" aria-label="Lista de estilos">
	<div class="wrap style-list">
		<?php foreach ( $estilos as $n => $e ) :
			$fotos = array();
			for ( $i = 1; $i <= 4; $i++ ) { if ( b14_has_img( "foto_$i", $e->ID ) ) { $fotos[] = $i; } }
			if ( ! $fotos ) { $fotos = array( 1 ); }
			$quien = array();
			foreach ( $artistas as $a ) { if ( in_array( $e->ID, b14_artista_estilos( $a->ID ), true ) ) { $quien[] = $a->post_title; } }
			$ideal = (string) b14_get( 'ideal_para', $e->ID, 'estilo' );
			?>
			<article class="style-row<?php echo $n % 2 ? ' is-alt' : ''; ?>" id="estilo-<?php echo esc_attr( $e->post_name ); ?>">
				<div class="style-row__media">
					<div class="carousel" data-carousel role="group" aria-roledescription="carrusel" aria-label="Fotos de <?php echo esc_attr( $e->post_title ); ?>">
						<ul class="carousel__track" tabindex="0" aria-label="Desliza para ver más fotos">
							<?php foreach ( $fotos as $i ) : ?>
								<li class="carousel__slide"><?php echo b14_img( "foto_$i", array( 'post_id' => $e->ID, 'size' => 'b14-card', 'alt' => 'Tatuaje en estilo ' . $e->post_title . ', foto ' . $i, 'label' => $e->post_title . ' · foto ' . $i, 'ratio' => '4 / 5', 'sizes' => '(min-width: 900px) 40vw, 90vw' ) ); // phpcs:ignore ?></li>
							<?php endforeach; ?>
						</ul>
						<?php if ( count( $fotos ) > 1 ) : ?>
							<button type="button" class="carousel__btn carousel__btn--prev" data-dir="-1" aria-label="Foto anterior"><?php echo b14_icon( 'prev', 20 ); // phpcs:ignore ?></button>
							<button type="button" class="carousel__btn carousel__btn--next" data-dir="1" aria-label="Foto siguiente"><?php echo b14_icon( 'next', 20 ); // phpcs:ignore ?></button>
						<?php endif; ?>
					</div>
				</div>
				<div class="style-row__body">
					<p class="eyebrow"><?php echo esc_html( str_pad( (string) ( $n + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></p>
					<h2 class="style-row__title"><?php echo esc_html( $e->post_title ); ?></h2>
					<p><?php echo esc_html( (string) b14_get( 'descripcion', $e->ID, 'estilo' ) ); ?></p>
					<?php if ( $ideal ) : ?><p class="meta"><strong>Ideal para:</strong> <?php echo esc_html( $ideal ); ?></p><?php endif; ?>
					<?php if ( $quien ) : ?><p class="meta"><strong>Artistas:</strong> <?php echo esc_html( implode( ', ', $quien ) ); ?></p><?php endif; ?>
					<p><a class="btn" href="<?php echo esc_url( add_query_arg( 'estilo', $e->ID, b14_url( 'contacto' ) ) . '#reservar' ); ?>"><?php echo esc_html( $boton ); ?> <?php echo b14_icon( 'arrow', 18 ); // phpcs:ignore ?></a></p>
				</div>
			</article>
		<?php endforeach; ?>
	</div>
</section>
