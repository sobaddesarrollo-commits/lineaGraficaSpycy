<?php
defined( 'ABSPATH' ) || exit;
$b14_name = (string) b14_opt( 'nombre' );
$b14_logo = b14_attachment_id( b14_opt( 'logo' ) );
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="<?php echo esc_attr( b14_color( 'color_fondo' ) ); ?>">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip" href="#contenido">Saltar al contenido</a>

<header class="site-header" id="main-header">
	<div class="wrap bar">
		<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( $b14_name ); ?>, ir al inicio">
			<?php if ( $b14_logo ) : ?>
				<?php echo wp_get_attachment_image( $b14_logo, 'medium', false, array( 'class' => 'brand__logo', 'alt' => $b14_name ) ); // phpcs:ignore ?>
			<?php else : ?>
				<span class="brand__mark" translate="no">B14</span><span class="brand__sub">Tattoo Studio</span>
			<?php endif; ?>
		</a>

		<nav class="nav" aria-label="Principal">
			<?php
			if ( has_nav_menu( 'primary' ) ) {
				wp_nav_menu( array( 'theme_location' => 'primary', 'container' => false, 'menu_class' => 'nav__list', 'depth' => 1 ) );
			} else {
				echo '<ul class="nav__list">';
				foreach ( b14_nav_items() as $it ) {
					printf( '<li><a href="%s"%s>%s</a></li>', esc_url( $it[1] ), b14_is_current( $it[2] ) ? ' aria-current="page"' : '', esc_html( $it[0] ) );
				}
				echo '</ul>';
			}
			?>
		</nav>

		<p class="status" aria-hidden="true"><i class="status__dot"></i><span>Quito <span data-quito-time>·</span></span></p>
		<a class="btn btn--sm nav-cta" href="<?php echo esc_url( b14_url( 'contacto' ) ); ?>">Reservar cita</a>
		<button class="burger" type="button" aria-expanded="false" aria-controls="mobile-menu" aria-label="Abrir menú">
			<?php echo b14_icon( 'menu', 24 ); // phpcs:ignore ?>
		</button>
	</div>

	<div class="mobile-menu" id="mobile-menu" hidden>
		<nav aria-label="Menú móvil">
			<ul>
				<?php foreach ( b14_nav_items() as $it ) : ?>
					<li><a href="<?php echo esc_url( $it[1] ); ?>"><?php echo esc_html( $it[0] ); ?></a></li>
				<?php endforeach; ?>
			</ul>
			<a class="btn btn--block" href="<?php echo esc_url( b14_url( 'contacto' ) ); ?>">Reservar cita</a>
		</nav>
	</div>
</header>

<main id="contenido" tabindex="-1">
