<?php
/**
 * Datos creados UNA sola vez (páginas, estilos, artistas de ejemplo).
 * Se usa admin_init con bandera (after_switch_theme no siempre se dispara al subir un zip).
 */
defined( 'ABSPATH' ) || exit;

function b14_legal_borrador( $titulo, $cuerpo ) {
	return '<p><strong>BORRADOR — pendiente de revisión por un abogado antes de publicar el sitio.</strong> Reemplaza los datos entre corchetes.</p>' . $cuerpo;
}

function b14_legal_content( $tipo ) {
	if ( 'privacidad' === $tipo ) {
		return b14_legal_borrador( 'Política de privacidad', '
<h2>Quién es el responsable</h2>
<p>[Razón social o nombre del titular], con RUC [número], domicilio en [dirección], Quito, Ecuador, responsable del tratamiento de tus datos. Contacto: [correo].</p>
<h2>Qué datos tratamos y para qué</h2>
<p>Cuando envías el formulario de reserva tratamos tu nombre, correo, WhatsApp o teléfono, y los datos de tu proyecto (estilo, zona, tamaño, idea). Los usamos para responder tu solicitud, preparar el diseño y agendar tu cita. La base es tu consentimiento y la gestión precontractual de tu solicitud.</p>
<h2>Novedades y promociones</h2>
<p>Solo te enviaremos novedades si marcas esa casilla de forma expresa. Puedes retirar tu consentimiento en cualquier momento escribiéndonos.</p>
<h2>Cuánto tiempo los guardamos</h2>
<p>Conservamos tu solicitud durante [12] meses desde el último contacto, salvo que seas cliente y debamos guardar datos por obligaciones legales.</p>
<h2>Con quién los compartimos</h2>
<p>No vendemos tus datos. Pueden acceder a ellos proveedores que nos prestan servicios (alojamiento web y correo), bajo contrato.</p>
<h2>Tus derechos</h2>
<p>Puedes ejercer tus derechos de acceso, rectificación, eliminación, oposición, portabilidad y limitación escribiendo a [correo]. Ley Orgánica de Protección de Datos Personales del Ecuador.</p>
<h2>Menores</h2>
<p>No realizamos tatuajes a menores de [18] años ni tratamos sus datos de forma consciente.</p>' );
	}
	if ( 'cookies' === $tipo ) {
		return b14_legal_borrador( 'Política de cookies', '
<h2>Qué usamos</h2>
<p>Este sitio usa solo almacenamiento imprescindible: recordar tu elección sobre cookies y proteger el formulario. Si activamos analítica, solo se carga cuando la aceptas en el aviso de cookies.</p>
<h2>Cómo cambiar tu elección</h2>
<p>Borra los datos del sitio en tu navegador y volverá a aparecer el aviso.</p>' );
	}
	return b14_legal_borrador( 'Aviso legal y términos', '
<h2>Titular del sitio</h2>
<p>[Razón social], RUC [número], [dirección], Quito, Ecuador. Correo: [correo].</p>
<h2>Condiciones de la reserva</h2>
<p>La reserva de cita se confirma una vez acordados diseño, precio y fecha. Condiciones de abono, cancelación y retoques: [completar].</p>
<h2>Salud y cuidados</h2>
<p>El cliente debe informar de alergias, medicación y condiciones de salud antes de la sesión. Los cuidados posteriores se entregan por escrito.</p>
<h2>Propiedad intelectual</h2>
<p>Los diseños, fotografías y textos de este sitio pertenecen a [titular] o se usan con permiso.</p>' );
}

function b14_seed_run( $force = false ) {
	if ( ! $force && get_option( 'b14_seed_v1' ) ) {
		return;
	}
	update_option( 'b14_seed_v1', 1, false ); // primero la bandera: nunca se repite.

	$make = function ( $title, $slug, $template, $status = 'publish', $order = 0 ) {
		$existing = get_posts( array( 'post_type' => 'page', 'post_status' => 'any', 'name' => $slug, 'posts_per_page' => 1, 'fields' => 'ids' ) );
		if ( $existing ) {
			return (int) $existing[0];
		}
		$id = wp_insert_post( array(
			'post_type'    => 'page',
			'post_status'  => $status,
			'post_title'   => $title,
			'post_name'    => $slug,
			'post_content' => '',
			'menu_order'   => $order,
			'page_template' => $template,
		) );
		return is_wp_error( $id ) ? 0 : (int) $id;
	};

	$home = $make( 'Inicio', 'inicio', 'default', 'publish', 0 );
	$make( 'Estilos', 'estilos', 'page-estilos.php', 'publish', 1 );
	$make( 'Reservar cita', 'reservar-cita', 'page-contacto.php', 'publish', 2 );
	$make( 'Ajustes del Sitio', 'ajustes-del-sitio', 'page-ajustes.php', 'private', 99 );

	foreach ( array(
		'privacidad' => array( 'Política de privacidad', 'politica-de-privacidad' ),
		'cookies'    => array( 'Política de cookies', 'politica-de-cookies' ),
		'terminos'   => array( 'Aviso legal y términos', 'aviso-legal-y-terminos' ),
	) as $tipo => $p ) {
		$id = $make( $p[0], $p[1], 'page-legal.php', 'publish', 50 );
		if ( $id && ! get_post_meta( $id, '_b14_legal', true ) ) {
			update_post_meta( $id, '_b14_legal', $tipo );
			wp_update_post( array( 'ID' => $id, 'post_content' => b14_legal_content( $tipo ) ) );
		}
	}

	if ( $home ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $home );
	}
	if ( 'Sitio WordPress' === get_option( 'blogdescription' ) || 'Just another WordPress site' === get_option( 'blogdescription' ) ) {
		update_option( 'blogdescription', 'Tatuajes de autor en Quito' );
	}

	// Estilos de ejemplo (mismo orden que b14_seed_estilos).
	$ids   = array();
	$order = 0;
	if ( ! get_posts( array( 'post_type' => 'b14_estilo', 'post_status' => 'any', 'posts_per_page' => 1, 'fields' => 'ids' ) ) ) {
		foreach ( b14_seed_estilos() as $slug => $e ) {
			$id = wp_insert_post( array( 'post_type' => 'b14_estilo', 'post_status' => 'publish', 'post_title' => $e[0], 'post_name' => $slug, 'menu_order' => $order++ ) );
			if ( $id && ! is_wp_error( $id ) ) {
				$ids[ $slug ] = $id;
				update_post_meta( $id, 'descripcion', $e[1] );
				update_post_meta( $id, '_descripcion', 'field_b14_estilo_descripcion' );
				update_post_meta( $id, 'ideal_para', $e[2] );
				update_post_meta( $id, '_ideal_para', 'field_b14_estilo_ideal_para' );
			}
		}
	} else {
		foreach ( b14_estilos_query() as $p ) {
			$ids[ $p->post_name ] = $p->ID;
		}
	}

	// Artistas de ejemplo.
	if ( ! get_posts( array( 'post_type' => 'b14_artista', 'post_status' => 'any', 'posts_per_page' => 1, 'fields' => 'ids' ) ) ) {
		$order = 0;
		foreach ( b14_seed_artistas() as $a ) {
			$id = wp_insert_post( array( 'post_type' => 'b14_artista', 'post_status' => 'publish', 'post_title' => $a[0], 'menu_order' => $order++ ) );
			if ( $id && ! is_wp_error( $id ) ) {
				update_post_meta( $id, 'especialidad', $a[1] );
				update_post_meta( $id, '_especialidad', 'field_b14_artista_especialidad' );
				$sel = array();
				foreach ( $a[2] as $slug ) {
					if ( isset( $ids[ $slug ] ) ) {
						$sel[] = (string) $ids[ $slug ];
					}
				}
				update_post_meta( $id, 'estilos', $sel );
				update_post_meta( $id, '_estilos', 'field_b14_artista_estilos' );
			}
		}
	}

	// Contenido de ejemplo de WordPress sin tocar (nunca borra lo que el cliente editó).
	foreach ( array( 'sample-page', 'hello-world', 'privacy-policy' ) as $slug ) {
		$q = get_posts( array( 'name' => $slug, 'post_type' => array( 'page', 'post' ), 'post_status' => 'any', 'posts_per_page' => 1 ) );
		if ( $q && $q[0]->post_date === $q[0]->post_modified ) {
			wp_delete_post( $q[0]->ID, true );
		}
	}

	if ( '' === (string) get_option( 'permalink_structure' ) ) {
		global $wp_rewrite;
		$wp_rewrite->set_permalink_structure( '/%postname%/' );
	}
	flush_rewrite_rules( false );
}

add_action( 'admin_init', function () {
	if ( current_user_can( 'edit_pages' ) && ! wp_doing_ajax() ) {
		b14_seed_run();
	}
} );
add_action( 'after_switch_theme', function () {
	b14_seed_run();
} );

/* La primera vez, el sitio nuevo se queda oculto a buscadores hasta el lanzamiento. */
add_action( 'after_switch_theme', function () {
	if ( false === get_option( 'b14_noindex_set' ) ) {
		update_option( 'b14_noindex_set', 1, false );
		update_option( 'blog_public', 0 );
	}
} );
