<?php
defined( 'ABSPATH' ) || exit;
if ( ! b14_opt( 'wa_mostrar' ) ) {
	return;
}
if ( '' === b14_wa_number() ) {
	return;
}
$pos   = 'izquierda' === b14_opt( 'wa_posicion' ) ? 'left' : 'right';
$texto = (string) b14_opt( 'wa_texto' );
?>
<aside aria-label="Contacto rápido por WhatsApp">
<a class="wa-float wa-float--<?php echo esc_attr( $pos ); ?>" href="<?php echo esc_url( b14_wa_url() ); ?>" target="_blank" rel="noopener noreferrer" aria-label="Escribir por WhatsApp (se abre en otra pestaña)">
	<?php echo b14_icon( 'whatsapp', 30 ); // phpcs:ignore ?>
	<?php if ( $texto ) : ?><span class="wa-float__txt"><?php echo esc_html( $texto ); ?></span><?php endif; ?>
</a>
</aside>
