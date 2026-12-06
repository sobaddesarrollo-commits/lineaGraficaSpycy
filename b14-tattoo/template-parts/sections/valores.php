<?php
defined( 'ABSPATH' ) || exit;
if ( ! b14_bool( 'valores_mostrar' ) ) { return; }
$items = b14_pairs( b14_get( 'valores' ) );
if ( ! $items ) { return; }
?>
<section class="section section--tight values" aria-label="Por qué elegirnos">
	<div class="wrap values__grid">
		<?php foreach ( $items as $n => $it ) : ?>
			<div class="value">
				<span class="value__n" aria-hidden="true"><?php echo esc_html( str_pad( (string) ( $n + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></span>
				<h2 class="value__t"><?php echo esc_html( $it[0] ); ?></h2>
				<p><?php echo esc_html( $it[1] ); ?></p>
			</div>
		<?php endforeach; ?>
	</div>
</section>
