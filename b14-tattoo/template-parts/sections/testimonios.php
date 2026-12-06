<?php
defined( 'ABSPATH' ) || exit;
if ( ! b14_bool( 'testimonios_mostrar' ) ) { return; }
$items = array();
for ( $i = 1; $i <= 3; $i++ ) {
	$t = trim( (string) b14_get( "testimonio_{$i}_texto" ) );
	if ( $t ) { $items[] = array( $t, (string) b14_get( "testimonio_{$i}_nombre" ) ); }
}
if ( ! $items ) { return; }
?>
<section class="section section--skin" id="opiniones" aria-labelledby="op-t">
	<div class="wrap">
		<header class="section__head"><h2 id="op-t" class="section__title"><?php b14_e( 'testimonios_titulo' ); ?></h2></header>
		<ul class="quotes">
			<?php foreach ( $items as $q ) : ?>
				<li><blockquote><p><?php echo esc_html( $q[0] ); ?></p><?php if ( $q[1] ) : ?><footer>— <?php echo esc_html( $q[1] ); ?></footer><?php endif; ?></blockquote></li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
