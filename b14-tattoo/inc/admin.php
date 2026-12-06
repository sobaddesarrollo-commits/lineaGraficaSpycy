<?php
/**
 * Panel: vista de reservas, columnas y avisos de configuración.
 */
defined( 'ABSPATH' ) || exit;

function b14_reserva_labels() {
	return array(
		'telefono' => 'WhatsApp / teléfono',
		'email'    => 'Correo',
		'estilo'   => 'Estilo',
		'artista'  => 'Artista',
		'zona'     => 'Zona del cuerpo',
		'tamano'   => 'Tamaño',
		'primer'   => 'Primer tatuaje',
		'fecha'    => 'Fecha preferida',
		'idea'     => 'Idea',
		'marketing' => 'Acepta novedades',
		'origen'   => 'Página de origen',
		'consent_version' => 'Versión del consentimiento',
		'consent_fecha'   => 'Fecha del consentimiento',
		'consent_ip'      => 'IP (anonimizada)',
	);
}

add_action( 'add_meta_boxes', function () {
	add_meta_box( 'b14_reserva_datos', 'Datos de la solicitud', function ( $post ) {
		echo '<table class="widefat striped"><tbody>';
		foreach ( b14_reserva_labels() as $k => $label ) {
			$v = get_post_meta( $post->ID, '_b14_' . $k, true );
			if ( '' === $v ) {
				continue;
			}
			$cell = esc_html( $v );
			if ( 'telefono' === $k ) {
				$digits = preg_replace( '/\D/', '', $v );
				$cell  .= ' — <a href="' . esc_url( 'https://wa.me/' . $digits ) . '" target="_blank" rel="noopener">Abrir WhatsApp</a>';
			} elseif ( 'email' === $k ) {
				$cell = '<a href="mailto:' . esc_attr( $v ) . '">' . esc_html( $v ) . '</a>';
			} elseif ( 'idea' === $k ) {
				$cell = nl2br( esc_html( $v ) );
			}
			echo '<tr><th style="width:220px">' . esc_html( $label ) . '</th><td>' . $cell . '</td></tr>'; // phpcs:ignore WordPress.Security.EscapeOutput
		}
		echo '</tbody></table>';
	}, 'b14_reserva', 'normal', 'high' );
} );

add_filter( 'manage_b14_reserva_posts_columns', function () {
	return array( 'cb' => '<input type="checkbox">', 'title' => 'Cliente', 'b14_tel' => 'WhatsApp', 'b14_estilo' => 'Estilo', 'date' => 'Fecha' );
} );
add_action( 'manage_b14_reserva_posts_custom_column', function ( $col, $id ) {
	if ( 'b14_tel' === $col ) {
		echo esc_html( get_post_meta( $id, '_b14_telefono', true ) );
	} elseif ( 'b14_estilo' === $col ) {
		echo esc_html( get_post_meta( $id, '_b14_estilo', true ) );
	}
}, 10, 2 );

/* Avisos de configuración pendiente. */
add_action( 'admin_notices', function () {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	if ( '593999999999' === b14_wa_number() ) {
		$id = b14_page_id( 'ajustes' );
		$u  = $id ? get_edit_post_link( $id ) : '';
		echo '<div class="notice notice-warning"><p><strong>B14:</strong> el número de WhatsApp es de ejemplo. ';
		if ( $u ) {
			echo '<a href="' . esc_url( $u ) . '">Cámbialo en Ajustes del Sitio</a>.';
		}
		echo '</p></div>';
	}
} );

/* Aviso en la lista de páginas: la de Ajustes no se publica. */
add_filter( 'display_post_states', function ( $states, $post ) {
	if ( 'page' === $post->post_type && 'page-ajustes.php' === get_page_template_slug( $post->ID ) ) {
		$states['b14_ajustes'] = 'Ajustes del Sitio (no publicar)';
	}
	return $states;
}, 10, 2 );
