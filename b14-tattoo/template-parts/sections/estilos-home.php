<?php
defined( 'ABSPATH' ) || exit;
if ( ! b14_bool( 'estilos_mostrar' ) ) { return; }
$estilos = b14_estilos_query( 8 );
if ( ! $estilos ) { return; }
?>
<section class="section section--skin" id="estilos" aria-labelledby="estilos-t">
	<div class="wrap">
		<header class="section__head">
			<h2 id="estilos-t" class="section__title"><?php b14_e( 'estilos_titulo' ); ?></h2>
			<p class="section__lead"><?php b14_e( 'estilos_texto' ); ?></p>
			<a class="btn btn--dark" href="<?php echo esc_url( b14_url( 'estilos' ) ); ?>"><?php b14_e( 'estilos_cta' ); ?> <?php echo b14_icon( 'arrow', 18 ); // phpcs:ignore ?></a>
		</header>
		<ul class="cards cards--4">
			<?php foreach ( $estilos as $e ) : ?>
				<li class="card">
					<a class="card__link" href="<?php echo esc_url( b14_url( 'estilos', '#estilo-' . $e->post_name ) ); ?>">
						<div class="card__media"><?php echo b14_img( 'foto_1', array( 'post_id' => $e->ID, 'size' => 'b14-card', 'alt' => 'Tatuaje en estilo ' . $e->post_title, 'label' => $e->post_title, 'ratio' => '4 / 5', 'sizes' => '(min-width: 900px) 25vw, 50vw' ) ); // phpcs:ignore ?></div>
						<h3 class="card__title"><?php echo esc_html( $e->post_title ); ?></h3>
						<p class="card__text"><?php echo esc_html( wp_trim_words( (string) b14_get( 'descripcion', $e->ID, 'estilo' ), 14, '…' ) ); ?></p>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
