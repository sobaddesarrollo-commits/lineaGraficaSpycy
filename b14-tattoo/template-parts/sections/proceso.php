<?php
defined( 'ABSPATH' ) || exit;
if ( ! b14_bool( 'proceso_mostrar' ) ) { return; }
$items = b14_pairs( b14_get( 'proceso' ) );
if ( ! $items ) { return; }
?>
<section class="section" id="proceso" aria-labelledby="proceso-t">
	<div class="wrap">
		<header class="section__head"><h2 id="proceso-t" class="section__title"><?php b14_e( 'proceso_titulo' ); ?></h2></header>
		<ol class="steps">
			<?php foreach ( $items as $n => $it ) : ?>
				<li class="step">
					<span class="step__n" aria-hidden="true"><?php echo (int) ( $n + 1 ); ?></span>
					<h3 class="step__t"><?php echo esc_html( $it[0] ); ?></h3>
					<p><?php echo esc_html( $it[1] ); ?></p>
				</li>
			<?php endforeach; ?>
		</ol>
	</div>
</section>
