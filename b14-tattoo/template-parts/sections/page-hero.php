<?php
defined( 'ABSPATH' ) || exit;
$has = b14_has_img( 'hero_img' );
?>
<section class="page-hero<?php echo $has ? ' has-img' : ''; ?>">
	<?php if ( $has ) : ?><div class="page-hero__bg" aria-hidden="true"><?php echo b14_img( 'hero_img', array( 'size' => 'b14-wide', 'alt' => '', 'eager' => true, 'ratio' => '16 / 9', 'sizes' => '100vw' ) ); // phpcs:ignore ?></div><?php endif; ?>
	<div class="page-hero__shade" aria-hidden="true"></div>
	<div class="wrap page-hero__content">
		<p class="eyebrow"><?php b14_e( 'hero_eyebrow' ); ?></p>
		<h1 class="page-hero__title"><?php b14_e( 'hero_titulo' ); ?></h1>
		<p class="page-hero__text"><?php b14_e( 'hero_texto' ); ?></p>
		<?php if ( is_page( b14_page_id( 'contacto' ) ) ) : ?>
			<p class="hero__cta"><a class="btn" href="#reservar">Llenar el formulario</a><a class="btn btn--ghost" href="<?php echo esc_url( b14_wa_url() ); ?>" target="_blank" rel="noopener noreferrer"><?php echo b14_icon( 'whatsapp', 18 ); // phpcs:ignore ?> Prefiero WhatsApp</a></p>
		<?php endif; ?>
	</div>
</section>
