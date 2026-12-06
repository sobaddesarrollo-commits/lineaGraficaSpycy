<?php
/**
 * Formulario de reserva: admin-post + nonce + honeypot + tiempo mínimo + límite por IP.
 * Guarda la reserva (CPT privado) y avisa por correo. El servidor valida todo.
 */
defined( 'ABSPATH' ) || exit;

add_action( 'admin_post_nopriv_b14_reserva', 'b14_handle_reserva' );
add_action( 'admin_post_b14_reserva', 'b14_handle_reserva' );

/** Marca de tiempo firmada para exigir un mínimo de segundos entre carga y envío. */
function b14_form_stamp() {
	$t = time();
	return $t . '.' . substr( wp_hash( 'b14-form|' . $t ), 0, 16 );
}
function b14_stamp_age( $stamp ) {
	$parts = explode( '.', (string) $stamp );
	if ( 2 !== count( $parts ) || ! ctype_digit( $parts[0] ) ) {
		return -1;
	}
	if ( ! hash_equals( substr( wp_hash( 'b14-form|' . $parts[0] ), 0, 16 ), $parts[1] ) ) {
		return -1;
	}
	return time() - (int) $parts[0];
}

function b14_client_ip() {
	return isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
}
/** IP sin el último tramo (dato personal minimizado). */
function b14_ip_anon( $ip ) {
	if ( false !== strpos( $ip, ':' ) ) {
		return implode( ':', array_slice( explode( ':', $ip ), 0, 3 ) ) . '::';
	}
	$p = explode( '.', $ip );
	return count( $p ) === 4 ? $p[0] . '.' . $p[1] . '.' . $p[2] . '.0' : '';
}

function b14_back_url( $back ) {
	$home = home_url( '/' );
	if ( '' === trim( (string) $back ) ) {
		return $home;
	}
	$back = wp_validate_redirect( $back, $home );
	return (string) strtok( $back, '?#' ) ?: $home;
}

function b14_fail( $back, $motivo ) {
	wp_safe_redirect( add_query_arg( array( 'reserva' => 'error', 'motivo' => $motivo ), $back ) . '#reservar' );
	exit;
}

function b14_handle_reserva() {
	$back = b14_back_url( isset( $_POST['b14_back'] ) ? wp_unslash( $_POST['b14_back'] ) : '' );

	// 1) Nonce.
	if ( ! isset( $_POST['b14_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['b14_nonce'] ) ), 'b14_reserva' ) ) {
		b14_fail( $back, 'sesion' );
	}
	// 2) Honeypot y tiempo mínimo: a los bots se les responde "ok" sin guardar nada.
	$age = b14_stamp_age( isset( $_POST['b14_t'] ) ? wp_unslash( $_POST['b14_t'] ) : '' );
	if ( ! empty( $_POST['b14_web'] ) || $age < 3 ) {
		wp_safe_redirect( add_query_arg( 'reserva', 'ok', $back ) . '#reservar' );
		exit;
	}
	// 3) Límite por IP: 5 envíos por hora.
	$ip   = b14_client_ip();
	$tkey = 'b14_rl_' . md5( $ip );
	$n    = (int) get_transient( $tkey );
	if ( $n >= 5 ) {
		b14_fail( $back, 'limite' );
	}

	// 4) Validación en servidor.
	$g = function ( $k, $max = 200 ) {
		return isset( $_POST[ $k ] ) ? mb_substr( sanitize_text_field( wp_unslash( $_POST[ $k ] ) ), 0, $max ) : '';
	};
	$opts   = b14_form_options();
	$nombre = $g( 'nombre', 80 );
	$email  = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$tel    = preg_replace( '/[^\d+]/', '', $g( 'telefono', 25 ) );
	$digits = preg_replace( '/\D/', '', $tel );
	$idea   = isset( $_POST['idea'] ) ? mb_substr( sanitize_textarea_field( wp_unslash( $_POST['idea'] ) ), 0, 1500 ) : '';

	if ( mb_strlen( $nombre ) < 2 ) {
		b14_fail( $back, 'nombre' );
	}
	if ( strlen( $digits ) < 7 || strlen( $digits ) > 15 ) {
		b14_fail( $back, 'telefono' );
	}
	if ( ! is_email( $email ) ) {
		b14_fail( $back, 'email' );
	}
	if ( empty( $_POST['consent_privacidad'] ) || empty( $_POST['consent_edad'] ) ) {
		b14_fail( $back, 'consentimiento' );
	}

	// Listas cerradas: el valor debe existir en las opciones.
	$estilo_id  = isset( $_POST['estilo'] ) ? absint( $_POST['estilo'] ) : 0;
	$artista_id = isset( $_POST['artista'] ) ? absint( $_POST['artista'] ) : 0;
	$estilo     = ( $estilo_id && 'b14_estilo' === get_post_type( $estilo_id ) ) ? get_the_title( $estilo_id ) : '';
	$artista    = ( $artista_id && 'b14_artista' === get_post_type( $artista_id ) ) ? get_the_title( $artista_id ) : '';
	$pick       = function ( $k ) use ( $g, $opts ) {
		$v = $g( $k, 80 );
		return in_array( $v, $opts[ $k ] ?? array(), true ) ? $v : '';
	};
	$zona   = $pick( 'zona' );
	$tamano = $pick( 'tamano' );
	$primer = $pick( 'primer' );
	$fecha  = $g( 'fecha', 60 );
	$mkt    = ! empty( $_POST['consent_marketing'] ) ? 'Sí' : 'No';

	// 5) Guardar.
	set_transient( $tkey, $n + 1, HOUR_IN_SECONDS );
	$post_id = wp_insert_post( array(
		'post_type'   => 'b14_reserva',
		'post_status' => 'publish',
		'post_title'  => $nombre . ' — ' . wp_date( 'd/m/Y H:i' ),
	), true );
	if ( is_wp_error( $post_id ) || ! $post_id ) {
		b14_fail( $back, 'guardar' );
	}
	$data = array(
		'nombre'    => $nombre,
		'email'     => $email,
		'telefono'  => $tel,
		'estilo'    => $estilo,
		'artista'   => $artista,
		'zona'      => $zona,
		'tamano'    => $tamano,
		'primer'    => $primer,
		'fecha'     => $fecha,
		'idea'      => $idea,
		'marketing' => $mkt,
		'origen'    => esc_url_raw( $back ),
		'consent_version' => 'privacidad-v1',
		'consent_fecha'   => current_time( 'mysql' ),
		'consent_ip'      => b14_ip_anon( $ip ),
	);
	foreach ( $data as $k => $v ) {
		update_post_meta( $post_id, '_b14_' . $k, $v );
	}

	// 6) Correo al estudio (Reply-To = cliente).
	$to = sanitize_email( (string) b14_opt( 'email_reservas' ) );
	if ( ! is_email( $to ) ) {
		$to = get_option( 'admin_email' );
	}
	$studio = (string) b14_opt( 'nombre' );
	$lines  = array(
		'Nombre'          => $nombre,
		'WhatsApp / tel.' => $tel,
		'Correo'          => $email,
		'Estilo'          => $estilo,
		'Artista'         => $artista,
		'Zona del cuerpo' => $zona,
		'Tamaño'          => $tamano,
		'Primer tatuaje'  => $primer,
		'Fecha preferida' => $fecha,
		'Idea'            => $idea,
		'Acepta novedades' => $mkt,
	);
	$body = '';
	foreach ( $lines as $label => $v ) {
		if ( '' !== $v ) {
			$body .= $label . ': ' . $v . "\n";
		}
	}
	$body .= "\nVer en el panel: " . admin_url( 'post.php?post=' . $post_id . '&action=edit' ) . "\n";
	wp_mail(
		$to,
		sprintf( '[%s] Nueva solicitud de cita: %s', $studio, $nombre ),
		$body,
		array( 'Reply-To: ' . $nombre . ' <' . $email . '>', 'Content-Type: text/plain; charset=UTF-8' )
	);

	// 7) Gracias: resumen mínimo en transitorio (1 h) para el botón de WhatsApp.
	$token = wp_generate_password( 16, false );
	set_transient( 'b14_r_' . $token, array( 'nombre' => $nombre, 'estilo' => $estilo ), HOUR_IN_SECONDS );
	wp_safe_redirect( add_query_arg( array( 'reserva' => 'ok', 'r' => $token ), $back ) . '#reservar' );
	exit;
}

/** Mensajes de error legibles. */
function b14_error_message( $motivo ) {
	$m = array(
		'sesion'         => 'La página estuvo abierta demasiado tiempo. Recárgala e inténtalo de nuevo.',
		'nombre'         => 'Escribe tu nombre.',
		'telefono'       => 'Escribe un número de WhatsApp o teléfono válido, con código de país.',
		'email'          => 'Escribe un correo válido.',
		'consentimiento' => 'Debes aceptar la política de privacidad y confirmar tu edad.',
		'limite'         => 'Has enviado varias solicitudes seguidas. Inténtalo de nuevo en una hora o escríbenos por WhatsApp.',
		'guardar'        => 'No pudimos guardar tu solicitud. Escríbenos por WhatsApp, por favor.',
	);
	return $m[ $motivo ] ?? 'No pudimos enviar el formulario. Revisa los datos e inténtalo de nuevo.';
}
