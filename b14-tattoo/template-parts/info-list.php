<?php defined( 'ABSPATH' ) || exit; ?>
<ul class="info">
	<li><?php echo b14_icon( 'whatsapp', 22 ); // phpcs:ignore ?><span><strong>WhatsApp</strong><a href="<?php echo esc_url( b14_wa_url() ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( (string) b14_opt( 'telefono_visible' ) ); ?></a></span></li>
	<li><?php echo b14_icon( 'pin', 22 ); // phpcs:ignore ?><span><strong>Estudio</strong><?php echo esc_html( (string) b14_opt( 'direccion' ) ); ?>
		<?php if ( b14_opt( 'mapa_url' ) ) : ?><br><a href="<?php echo esc_url( (string) b14_opt( 'mapa_url' ) ); ?>" target="_blank" rel="noopener noreferrer">Cómo llegar</a><?php endif; ?></span></li>
	<li><?php echo b14_icon( 'clock', 22 ); // phpcs:ignore ?><span><strong>Horario</strong>
		<?php foreach ( b14_pairs( b14_opt( 'horario' ) ) as $h ) { echo esc_html( $h[0] ) . ( $h[1] ? ': ' . esc_html( $h[1] ) : '' ) . '<br>'; } // phpcs:ignore ?></span></li>
	<?php foreach ( b14_social() as $k => $s ) : ?>
		<li><?php echo b14_icon( $k, 22 ); // phpcs:ignore ?><span><strong><?php echo esc_html( $s[0] ); ?></strong><a href="<?php echo esc_url( $s[1] ); ?>" target="_blank" rel="noopener noreferrer">Síguenos</a></span></li>
	<?php endforeach; ?>
</ul>
