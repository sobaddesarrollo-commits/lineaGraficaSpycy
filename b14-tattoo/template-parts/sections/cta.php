<?php
defined( 'ABSPATH' ) || exit;
if ( '' === trim( (string) b14_get( 'cta_titulo' ) ) ) { return; }
$is_contact = is_page( b14_page_id( 'contacto' ) );
?>
<section class="section cta" aria-labelledby="cta-t">
	<div class="wrap center">
		<h2 id="cta-t" class="cta__title"><?php b14_e( 'cta_titulo' ); ?></h2>
		<p class="section__lead"><?php b14_e( 'cta_texto' ); ?></p>
		<p class="cta__btns">
			<a class="btn" href="<?php echo esc_url( $is_contact ? '#reservar' : b14_url( 'contacto', '#reservar' ) ); ?>"><?php b14_e( 'cta_boton' ); ?></a>
			<a class="btn btn--ghost" href="<?php echo esc_url( b14_wa_url() ); ?>" target="_blank" rel="noopener noreferrer"><?php echo b14_icon( 'whatsapp', 18 ); // phpcs:ignore ?> WhatsApp</a>
		</p>
	</div>
</section>
