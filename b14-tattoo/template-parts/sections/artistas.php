<?php
defined( 'ABSPATH' ) || exit;
if ( ! b14_bool( 'artistas_mostrar' ) ) { return; }
$artistas = b14_artistas_query();
if ( ! $artistas ) { return; }
$estilos = b14_estilos_query();
$names   = array();
foreach ( $estilos as $e ) { $names[ $e->ID ] = $e->post_title; }
?>
<section class="section section--skin" id="artistas" aria-labelledby="artistas-t">
	<div class="wrap">
		<header class="section__head">
			<h2 id="artistas-t" class="section__title"><?php b14_e( 'artistas_titulo' ); ?></h2>
			<p class="section__lead"><?php b14_e( 'artistas_texto' ); ?></p>
		</header>

		<div class="filter" role="group" aria-label="Filtrar artistas por estilo" data-artist-filter>
			<button type="button" class="chip is-active" data-style="all" aria-pressed="true">Todos</button>
			<?php foreach ( $estilos as $e ) : ?>
				<button type="button" class="chip" data-style="<?php echo (int) $e->ID; ?>" aria-pressed="false"><?php echo esc_html( $e->post_title ); ?></button>
			<?php endforeach; ?>
		</div>

		<ul class="cards cards--3" id="artist-grid">
			<?php foreach ( $artistas as $a ) :
				$ids = b14_artista_estilos( $a->ID );
				$ig  = (string) b14_get( 'instagram', $a->ID, 'artista' );
				?>
				<li class="card artist" data-styles="<?php echo esc_attr( implode( ' ', $ids ) ); ?>">
					<div class="card__media"><?php echo b14_img( 'foto', array( 'post_id' => $a->ID, 'size' => 'b14-card', 'alt' => 'Retrato de ' . $a->post_title, 'label' => 'Foto de ' . $a->post_title, 'ratio' => '4 / 5', 'sizes' => '(min-width: 900px) 33vw, 100vw' ) ); // phpcs:ignore ?></div>
					<h3 class="card__title"><?php echo esc_html( $a->post_title ); ?></h3>
					<p class="card__text"><?php echo esc_html( (string) b14_get( 'especialidad', $a->ID, 'artista' ) ); ?></p>
					<?php if ( $ids ) : ?>
						<ul class="tags"><?php foreach ( $ids as $sid ) { if ( isset( $names[ $sid ] ) ) { echo '<li>' . esc_html( $names[ $sid ] ) . '</li>'; } } ?></ul>
					<?php endif; ?>
					<p class="card__actions">
						<a class="btn btn--sm btn--dark" href="<?php echo esc_url( add_query_arg( 'artista', $a->ID, b14_url( 'contacto' ) ) . '#reservar' ); ?>">Reservar con <?php echo esc_html( $a->post_title ); ?></a>
						<?php if ( $ig ) : ?><a class="iconlink" href="<?php echo esc_url( $ig ); ?>" target="_blank" rel="noopener noreferrer" aria-label="Instagram de <?php echo esc_attr( $a->post_title ); ?>"><?php echo b14_icon( 'instagram', 20 ); // phpcs:ignore ?></a><?php endif; ?>
					</p>
				</li>
			<?php endforeach; ?>
		</ul>
		<p class="empty" id="artist-empty" hidden>No hay artistas con ese estilo todavía. Escríbenos y te orientamos.</p>
	</div>
</section>
