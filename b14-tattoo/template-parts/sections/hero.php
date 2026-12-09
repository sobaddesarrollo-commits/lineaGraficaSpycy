<?php
defined( 'ABSPATH' ) || exit;
$slides = array();
for ( $i = 1; $i <= 3; $i++ ) {
	if ( b14_has_img( "hero_{$i}_img" ) ) {
		$slides[] = $i;
	}
}
$alt = (string) b14_get( 'hero_alt' );
?>
<section class="hero" aria-roledescription="carrusel" aria-label="Portada">
	<div class="hero__slides" id="hero-slides">
		<?php if ( $slides ) : foreach ( $slides as $n => $i ) : ?>
			<div class="hero__slide<?php echo 0 === $n ? ' is-active' : ''; ?>" <?php echo 0 === $n ? '' : 'aria-hidden="true"'; ?>>
				<?php echo b14_img( "hero_{$i}_img", array( 'size' => 'b14-wide', 'class' => 'hero__img', 'alt' => $alt, 'ratio' => '16 / 9', 'eager' => 0 === $n, 'sizes' => '100vw' ) ); // phpcs:ignore ?>
			</div>
		<?php endforeach; else : ?>
			<div class="hero__slide is-active"><div class="hero__bg" aria-hidden="true"></div></div>
		<?php endif; ?>
	</div>
	<div class="hero__shade" aria-hidden="true"></div>

	<div class="wrap hero__content">
		<p class="eyebrow"><?php b14_e( 'hero_eyebrow' ); ?></p>
		<?php $b14_t = explode( ' ', trim( (string) b14_get( 'hero_titulo' ) ), 2 ); ?>
		<h1 class="hero__title"><span class="hero__w1"><?php echo esc_html( $b14_t[0] ); ?></span><?php if ( ! empty( $b14_t[1] ) ) : ?> <span class="hero__w2"><?php echo esc_html( $b14_t[1] ); ?></span><?php endif; ?></h1>
		<p class="hero__sub"><?php b14_e( 'hero_sub' ); ?></p>
		<div class="hero__cta">
			<a class="btn" href="<?php echo esc_url( b14_url( 'contacto' ) ); ?>"><?php b14_e( 'hero_cta_texto' ); ?></a>
			<a class="btn btn--ghost" href="<?php echo esc_url( b14_wa_url() ); ?>" target="_blank" rel="noopener noreferrer"><?php echo b14_icon( 'whatsapp', 18 ); // phpcs:ignore ?> <?php b14_e( 'hero_cta2_texto' ); ?></a>
		</div>
	</div>

	<?php if ( count( $slides ) > 1 ) : ?>
		<div class="hero__ctrl">
			<button type="button" class="hero__pause" id="hero-pause" aria-pressed="false" aria-label="Pausar la rotación de fotos"><?php echo b14_icon( 'pause', 16 ); // phpcs:ignore ?></button>
			<div class="hero__dots" id="hero-dots" role="group" aria-label="Elegir foto">
				<?php foreach ( $slides as $n => $i ) : ?>
					<button type="button" class="hero__dot<?php echo 0 === $n ? ' is-active' : ''; ?>" aria-label="Ver foto <?php echo (int) ( $n + 1 ); ?>" aria-current="<?php echo 0 === $n ? 'true' : 'false'; ?>"></button>
				<?php endforeach; ?>
			</div>
		</div>
	<?php endif; ?>
</section>
