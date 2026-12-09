<?php
/**
 * Soportes del tema, tipos de contenido, SEO básico y caché.
 */
defined( 'ABSPATH' ) || exit;

add_action( 'after_setup_theme', function () {
	load_theme_textdomain( 'b14', B14_DIR . '/languages' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'custom-logo', array( 'height' => 120, 'width' => 320, 'flex-height' => true, 'flex-width' => true ) );
	register_nav_menus( array(
		'primary' => 'Menú principal (opcional: si no asignas uno, se usa el automático)',
		'footer'  => 'Menú del pie (opcional)',
	) );
	add_image_size( 'b14-card', 800, 1000, true );
	add_image_size( 'b14-wide', 1600, 900, true );
} );

/* Tipos de contenido: estilos, artistas y reservas (privado). */
add_action( 'init', function () {
	register_post_type( 'b14_estilo', array(
		'labels'       => array( 'name' => 'Estilos', 'singular_name' => 'Estilo', 'add_new_item' => 'Añadir estilo', 'edit_item' => 'Editar estilo', 'menu_name' => 'Estilos' ),
		'public'       => false,
		'show_ui'      => true,
		'show_in_rest' => false,
		'menu_icon'    => 'dashicons-art',
		'menu_position' => 21,
		'supports'     => array( 'title', 'page-attributes' ),
	) );
	register_post_type( 'b14_artista', array(
		'labels'       => array( 'name' => 'Artistas', 'singular_name' => 'Artista', 'add_new_item' => 'Añadir artista', 'edit_item' => 'Editar artista', 'menu_name' => 'Artistas' ),
		'public'       => false,
		'show_ui'      => true,
		'show_in_rest' => false,
		'menu_icon'    => 'dashicons-groups',
		'menu_position' => 22,
		'supports'     => array( 'title', 'page-attributes' ),
	) );
	register_post_type( 'b14_reserva', array(
		'labels'       => array( 'name' => 'Reservas', 'singular_name' => 'Reserva', 'menu_name' => 'Reservas', 'edit_item' => 'Ver reserva', 'not_found' => 'Aún no hay reservas.' ),
		'public'       => false,
		'show_ui'      => true,
		'show_in_rest' => false,
		'menu_icon'    => 'dashicons-calendar-alt',
		'menu_position' => 23,
		'supports'     => array( 'title' ),
		'capability_type' => 'post',
		'capabilities' => array( 'create_posts' => 'do_not_allow' ),
		'map_meta_cap' => true,
	) );
} );

/* Las páginas con campos propios no necesitan el editor de bloques. */
function b14_acf_templates() {
	return array( 'page-estilos.php', 'page-contacto.php', 'page-ajustes.php' );
}
add_filter( 'use_block_editor_for_post', function ( $use, $post ) {
	if ( $post && 'page' === $post->post_type ) {
		if ( in_array( get_page_template_slug( $post->ID ), b14_acf_templates(), true ) || (int) get_option( 'page_on_front' ) === (int) $post->ID ) {
			return false;
		}
	}
	return $use;
}, 10, 2 );
add_action( 'admin_init', function () {
	// En la portada y plantillas con campos, ocultar el editor de contenido.
	global $pagenow;
	if ( 'post.php' !== $pagenow || empty( $_GET['post'] ) ) {
		return;
	}
	$id = (int) $_GET['post'];
	if ( (int) get_option( 'page_on_front' ) === $id || in_array( get_page_template_slug( $id ), b14_acf_templates(), true ) ) {
		remove_post_type_support( 'page', 'editor' );
	}
} );

/* La página de Ajustes no se muestra al público. */
add_action( 'template_redirect', function () {
	$id = b14_page_id( 'ajustes' );
	if ( $id && is_page( $id ) && ! current_user_can( 'edit_pages' ) ) {
		wp_safe_redirect( home_url( '/' ), 302 );
		exit;
	}
	// Páginas con formulario: nunca en caché (el nonce caduca).
	if ( is_page( b14_page_id( 'contacto' ) ) || is_front_page() ) {
		if ( ! defined( 'DONOTCACHEPAGE' ) ) {
			define( 'DONOTCACHEPAGE', true );
		}
		nocache_headers();
	}
} );
add_filter( 'wp_robots', function ( $robots ) {
	$id = b14_page_id( 'ajustes' );
	if ( $id && is_page( $id ) ) {
		$robots['noindex']  = true;
		$robots['nofollow'] = true;
	}
	if ( isset( $_GET['reserva'] ) ) {
		$robots['noindex'] = true;
	}
	return $robots;
} );
add_filter( 'wp_get_nav_menu_items', function ( $items ) {
	if ( is_admin() ) {
		return $items;
	}
	$id = b14_page_id( 'ajustes' );
	return array_filter( (array) $items, function ( $i ) use ( $id ) {
		return ! ( $id && (int) $i->object_id === $id );
	} );
} );
add_filter( 'wp_list_pages_excludes', function ( $ex ) {
	$ex[] = b14_page_id( 'ajustes' );
	return $ex;
} );

/* SEO: descripción por página, Open Graph y datos estructurados. */
add_action( 'wp_head', function () {
	$id   = b14_current_id();
	$desc = '';
	if ( is_singular( 'page' ) && $id ) {
		$desc = (string) b14_get( 'seo_descripcion', $id );
	}
	$name = (string) b14_opt( 'nombre' );
	$url  = is_front_page() ? home_url( '/' ) : ( $id ? get_permalink( $id ) : home_url( '/' ) );
	if ( $desc ) {
		printf( "<meta name=\"description\" content=\"%s\">\n", esc_attr( $desc ) );
		printf( "<meta property=\"og:description\" content=\"%s\">\n", esc_attr( $desc ) );
	}
	echo '<meta property="og:type" content="website">' . "\n";
	printf( "<meta property=\"og:site_name\" content=\"%s\">\n<meta property=\"og:title\" content=\"%s\">\n<meta property=\"og:url\" content=\"%s\">\n<meta property=\"og:locale\" content=\"es_EC\">\n", esc_attr( $name ), esc_attr( wp_get_document_title() ), esc_url( $url ) );
	printf( "<link rel=\"canonical\" href=\"%s\">\n", esc_url( $url ) );
	$logo = b14_attachment_id( b14_opt( 'logo' ) );
	if ( $logo ) {
		printf( "<meta property=\"og:image\" content=\"%s\">\n", esc_url( (string) wp_get_attachment_image_url( $logo, 'large' ) ) );
	}

	if ( is_front_page() ) {
		$ld = array(
			'@context'  => 'https://schema.org',
			'@type'     => 'TattooParlor',
			'name'      => $name,
			'url'       => home_url( '/' ),
			'telephone' => '+' . b14_wa_number(),
			'address'   => array(
				'@type'           => 'PostalAddress',
				'addressLocality' => 'Quito',
				'addressCountry'  => 'EC',
			),
		);
		$same = array();
		foreach ( b14_social() as $s ) {
			$same[] = $s[1];
		}
		if ( $same ) {
			$ld['sameAs'] = $same;
		}
		if ( $logo ) {
			$ld['image'] = (string) wp_get_attachment_image_url( $logo, 'large' );
		}
		echo '<script type="application/ld+json">' . wp_json_encode( $ld, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . "</script>\n";
	}

	// Preguntas frecuentes → datos estructurados FAQPage (páginas Estilos y Reservar cita).
	if ( is_singular( 'page' ) && $id && ! is_front_page() ) {
		$faq = b14_pairs( b14_get( 'faq', $id ) );
		if ( $faq ) {
			$ents = array();
			foreach ( $faq as $q ) {
				if ( $q[0] && $q[1] ) {
					$ents[] = array( '@type' => 'Question', 'name' => $q[0], 'acceptedAnswer' => array( '@type' => 'Answer', 'text' => $q[1] ) );
				}
			}
			if ( $ents ) {
				echo '<script type="application/ld+json">' . wp_json_encode( array( '@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => $ents ), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . "</script>\n";
			}
		}
	}
}, 5 );

/* El sitio es solo en español (Ecuador), sin importar el idioma con el que se instaló WordPress. */
add_filter( 'language_attributes', function ( $out ) {
	return preg_replace( '/lang="[^"]*"/', 'lang="es-EC"', $out );
} );

/* Título: "Página — B14 Tattoo Studio". */
add_filter( 'document_title_separator', function () {
	return '—';
} );

/* Limpieza menor del <head>. */
remove_action( 'wp_head', 'wp_generator' );
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );

/* Cabeceras de seguridad básicas. */
add_action( 'send_headers', function () {
	if ( is_admin() ) {
		return;
	}
	header( 'X-Content-Type-Options: nosniff' );
	header( 'Referrer-Policy: strict-origin-when-cross-origin' );
	header( 'X-Frame-Options: SAMEORIGIN' );
	header( 'Permissions-Policy: camera=(), microphone=(), geolocation=()' );
} );
