<?php
defined( 'ABSPATH' ) || exit;
$items = b14_pairs( b14_get( 'faq' ) );
if ( ! $items ) { return; }
?>
<section class="section" id="preguntas" aria-labelledby="faq-t">
	<div class="wrap wrap--narrow">
		<header class="section__head"><h2 id="faq-t" class="section__title"><?php b14_e( 'faq_titulo' ); ?></h2></header>
		<div class="faq">
			<?php foreach ( $items as $it ) : ?>
				<details class="faq__item"><summary><?php echo esc_html( $it[0] ); ?></summary><p><?php echo esc_html( $it[1] ); ?></p></details>
			<?php endforeach; ?>
		</div>
	</div>
</section>
