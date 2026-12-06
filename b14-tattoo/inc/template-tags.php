<?php
/**
 * Lectores de contenido con respaldo, imágenes, URLs y utilidades.
 */
defined( 'ABSPATH' ) || exit;

/* ---------------------------------------------------------------- Páginas */

/** Páginas del sitio por plantilla (así el cliente puede renombrar el slug). */
function b14_pages() {
	return array(
		'estilos'  => array( 'page-estilos.php', 'estilos' ),
		'contacto' => array( 'page-contacto.php', 'reservar-cita' ),
		'ajustes'  => array( 'page-ajustes.php', 'ajustes-del-sitio' ),
	);
}

function b14_page_id( $key ) {
	static $cache = array();
	if ( isset( $cache[ $key ] ) ) {
		return $cache[ $key ];
	}
	$pages = b14_pages();
	$id    = 0;
	if ( isset( $pages[ $key ] ) ) {
		$ids = get_posts( array(
			'post_type'      => 'page',
			'post_status'    => array( 'publish', 'private', 'draft' ),
			'meta_key'       => '_wp_page_template',
			'meta_value'     => $pages[ $key ][0],
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'no_found_rows'  => true,
		) );
		$id  = $ids ? (int) $ids[0] : 0;
	}
	return $cache[ $key ] = $id;
}

function b14_url( $key, $fragment = '' ) {
	if ( 'inicio' === $key ) {
		return home_url( '/' ) . $fragment;
	}
	$id = b14_page_id( $key );
	if ( $id && 'publish' === get_post_status( $id ) ) {
		return get_permalink( $id ) . $fragment;
	}
	$pages = b14_pages();
	return home_url( '/' . ( $pages[ $key ][1] ?? '' ) . '/' ) . $fragment;
}

function b14_legal_pages() {
	return get_posts( array(
		'post_type'      => 'page',
		'post_status'    => 'publish',
		'meta_key'       => '_wp_page_template',
		'meta_value'     => 'page-legal.php',
		'orderby'        => 'menu_order title',
		'order'          => 'ASC',
		'posts_per_page' => 10,
	) );
}

function b14_legal_url( $tipo ) {
	foreach ( b14_legal_pages() as $p ) {
		if ( get_post_meta( $p->ID, '_b14_legal', true ) === $tipo ) {
			return get_permalink( $p );
		}
	}
	return '';
}

/* ---------------------------------------------------------- Lectura de datos */

function b14_current_id() {
	return (int) get_queried_object_id();
}

/** Contexto de defaults: 'front' | 'ajustes' | nombre de plantilla. */
function b14_context( $post_id ) {
	if ( $post_id && (int) get_option( 'page_on_front' ) === (int) $post_id ) {
		return 'front';
	}
	$t = $post_id ? get_page_template_slug( $post_id ) : '';
	return 'page-ajustes.php' === $t ? 'ajustes' : (string) $t;
}

/**
 * Lee un campo. Si nunca se guardó, usa el valor de fábrica.
 * Un valor vacío guardado a propósito se respeta (oculta el bloque).
 */
function b14_get( $name, $post_id = null, $context = null ) {
	$post_id = $post_id ?? b14_current_id();
	$context = $context ?? b14_context( $post_id );
	if ( $post_id && function_exists( 'get_field' ) && metadata_exists( 'post', $post_id, $name ) ) {
		$v = get_field( $name, $post_id );
		if ( null !== $v ) {
			return $v;
		}
	}
	return b14_default( $name, $context );
}

/** Ajustes del Sitio. */
function b14_opt( $name ) {
	return b14_get( $name, b14_page_id( 'ajustes' ), 'ajustes' );
}

function b14_bool( $name, $post_id = null ) {
	return (bool) b14_get( $name, $post_id );
}

function b14_lines( $text ) {
	return array_values( array_filter( array_map( 'trim', preg_split( '/\R/', (string) $text ) ), 'strlen' ) );
}

/** "Título | Detalle" por línea → array de pares. */
function b14_pairs( $text ) {
	return array_map(
		function ( $l ) {
			return array_pad( array_map( 'trim', explode( '|', $l, 2 ) ), 2, '' );
		},
		b14_lines( $text )
	);
}

function b14_e( $name, $post_id = null ) {
	echo esc_html( (string) b14_get( $name, $post_id ) );
}

/* ------------------------------------------------------------------ Imágenes */

/** ID de adjunto desde un valor de ACF (array, ID o URL vacía). */
function b14_attachment_id( $v ) {
	if ( is_array( $v ) ) {
		return (int) ( $v['ID'] ?? $v['id'] ?? 0 );
	}
	return is_numeric( $v ) ? (int) $v : 0;
}

/**
 * Imagen subida o marcador de posición (las fotos se cargan después).
 * $args: post_id, size, class, alt, ratio, eager, label.
 */
function b14_img( $name, $args = array() ) {
	$a   = wp_parse_args( $args, array(
		'post_id' => null,
		'size'    => 'large',
		'class'   => '',
		'alt'     => '',
		'ratio'   => '4 / 5',
		'eager'   => false,
		'label'   => 'Imagen pendiente',
		'sizes'   => '(min-width: 768px) 50vw, 100vw',
	) );
	$id  = b14_attachment_id( b14_get( $name, $a['post_id'] ) );
	if ( $id && wp_attachment_is_image( $id ) ) {
		$attr = array(
			'class'    => trim( 'b14-img ' . $a['class'] ),
			'sizes'    => $a['sizes'],
			'decoding' => 'async',
			'loading'  => $a['eager'] ? 'eager' : 'lazy',
		);
		if ( $a['eager'] ) {
			$attr['fetchpriority'] = 'high';
		}
		if ( '' !== $a['alt'] && '' === trim( (string) get_post_meta( $id, '_wp_attachment_image_alt', true ) ) ) {
			$attr['alt'] = $a['alt'];
		}
		return wp_get_attachment_image( $id, $a['size'], false, $attr );
	}
	return sprintf(
		'<div class="ph %s" style="aspect-ratio:%s" role="img" aria-label="%s"><span>%s</span></div>',
		esc_attr( $a['class'] ),
		esc_attr( $a['ratio'] ),
		esc_attr( $a['alt'] ?: $a['label'] ),
		esc_html( $a['label'] )
	);
}

function b14_has_img( $name, $post_id = null ) {
	$id = b14_attachment_id( b14_get( $name, $post_id ) );
	return $id && wp_attachment_is_image( $id );
}

/* ----------------------------------------------------------------- Contacto */

function b14_wa_number() {
	return preg_replace( '/\D+/', '', (string) b14_opt( 'whatsapp' ) );
}

function b14_wa_url( $message = null ) {
	$n = b14_wa_number();
	$m = $message ?? (string) b14_opt( 'whatsapp_mensaje' );
	return 'https://wa.me/' . $n . ( '' !== $m ? '?text=' . rawurlencode( $m ) : '' );
}

function b14_tel_href() {
	return 'tel:+' . b14_wa_number();
}

function b14_social() {
	$out = array();
	foreach ( array( 'instagram' => 'Instagram', 'tiktok' => 'TikTok', 'facebook' => 'Facebook' ) as $k => $label ) {
		$u = trim( (string) b14_opt( $k ) );
		if ( $u ) {
			$out[ $k ] = array( $label, esc_url( $u ) );
		}
	}
	return $out;
}

/* ------------------------------------------------------------------- Iconos */

function b14_icon( $name, $size = 20 ) {
	$paths = array(
		'whatsapp' => '<path fill="currentColor" d="M12.04 2a9.9 9.9 0 0 0-8.5 14.98L2 22l5.2-1.36A9.9 9.9 0 1 0 12.04 2Zm0 1.8a8.1 8.1 0 0 1 0 16.2c-1.4 0-2.7-.35-3.9-1l-.28-.16-3.05.8.82-2.97-.18-.3A8.1 8.1 0 0 1 12.04 3.8Zm-3.2 3.9c-.2 0-.52.07-.8.37-.27.3-1.04 1.02-1.04 2.48s1.07 2.88 1.22 3.08c.15.2 2.07 3.3 5.1 4.5 2.5 1 3.03.8 3.57.75.55-.05 1.76-.72 2-1.42.25-.7.25-1.3.18-1.42-.08-.12-.28-.2-.58-.35-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.65.07-.3-.15-1.26-.46-2.4-1.48-.89-.8-1.5-1.77-1.67-2.07-.17-.3-.02-.46.13-.6.13-.14.3-.35.45-.52.15-.18.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.62-.92-2.2-.24-.57-.48-.5-.67-.5Z"/>',
		'instagram' => '<path fill="none" stroke="currentColor" stroke-width="1.8" d="M7 3h10a4 4 0 0 1 4 4v10a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4V7a4 4 0 0 1 4-4Z"/><circle cx="12" cy="12" r="4" fill="none" stroke="currentColor" stroke-width="1.8"/><circle cx="17.5" cy="6.5" r="1.2" fill="currentColor"/>',
		'tiktok'   => '<path fill="currentColor" d="M16.6 3a5.2 5.2 0 0 0 4 4.6v3a8 8 0 0 1-4-1.2v6.1a5.9 5.9 0 1 1-5.9-5.9c.3 0 .6 0 .9.1v3.1a2.9 2.9 0 1 0 2 2.7V3h3Z"/>',
		'facebook' => '<path fill="currentColor" d="M13.5 21v-8h2.7l.5-3.2h-3.2V7.9c0-.9.4-1.7 1.8-1.7h1.5V3.4S15.5 3 14.3 3c-2.6 0-4.1 1.5-4.1 4.2v2.6H7.5V13h2.7v8h3.3Z"/>',
		'check'    => '<path fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" d="m5 12.5 4.5 4.5L19 7.5"/>',
		'pin'      => '<path fill="none" stroke="currentColor" stroke-width="1.8" d="M12 21s7-6.2 7-11.2A7 7 0 0 0 5 9.8C5 14.8 12 21 12 21Z"/><circle cx="12" cy="9.8" r="2.4" fill="none" stroke="currentColor" stroke-width="1.8"/>',
		'clock'    => '<circle cx="12" cy="12" r="9" fill="none" stroke="currentColor" stroke-width="1.8"/><path fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" d="M12 7v5l3 2"/>',
		'arrow'    => '<path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/>',
		'prev'     => '<path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="m15 5-7 7 7 7"/>',
		'next'     => '<path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="m9 5 7 7-7 7"/>',
		'pause'    => '<path fill="currentColor" d="M7 5h3.5v14H7zm6.5 0H17v14h-3.5z"/>',
		'play'     => '<path fill="currentColor" d="M8 5v14l11-7z"/>',
		'menu'     => '<path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16"/>',
		'close'    => '<path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" d="m6 6 12 12M18 6 6 18"/>',
		'mail'     => '<path fill="none" stroke="currentColor" stroke-width="1.8" d="M4 6h16v12H4z"/><path fill="none" stroke="currentColor" stroke-width="1.8" d="m4 7 8 6 8-6"/>',
		'phone'    => '<path fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A15 15 0 0 1 3 6a2 2 0 0 1 2-2Z"/>',
	);
	if ( ! isset( $paths[ $name ] ) ) {
		return '';
	}
	return sprintf( '<svg class="ico ico-%1$s" width="%2$d" height="%2$d" viewBox="0 0 24 24" aria-hidden="true" focusable="false">%3$s</svg>', esc_attr( $name ), (int) $size, $paths[ $name ] );
}

/* --------------------------------------------------------------- Navegación */

/** Árbol automático si no hay menú asignado. */
function b14_nav_items() {
	return array(
		array( 'Inicio', b14_url( 'inicio' ), 'inicio' ),
		array( 'Estilos', b14_url( 'estilos' ), 'estilos' ),
		array( 'Artistas', b14_url( 'inicio', '#artistas' ), 'artistas' ),
		array( 'Contacto', b14_url( 'contacto' ), 'contacto' ),
	);
}

function b14_is_current( $key ) {
	if ( 'inicio' === $key ) {
		return is_front_page();
	}
	if ( 'artistas' === $key ) {
		return false;
	}
	return is_page( b14_page_id( $key ) );
}

/** Carga de estilos en listados: estilos y artistas publicados. */
function b14_estilos_query( $limit = -1 ) {
	return get_posts( array(
		'post_type'      => 'b14_estilo',
		'post_status'    => 'publish',
		'orderby'        => 'menu_order title',
		'order'          => 'ASC',
		'posts_per_page' => $limit,
	) );
}

function b14_artistas_query() {
	return get_posts( array(
		'post_type'      => 'b14_artista',
		'post_status'    => 'publish',
		'orderby'        => 'menu_order title',
		'order'          => 'ASC',
		'posts_per_page' => 60,
	) );
}

/** IDs de estilos de un artista (campo post_object múltiple). */
function b14_artista_estilos( $artista_id ) {
	$v = b14_get( 'estilos', $artista_id, 'artista' );
	if ( ! is_array( $v ) ) {
		return array();
	}
	return array_values( array_filter( array_map( function ( $x ) {
		return is_object( $x ) ? (int) $x->ID : (int) $x;
	}, $v ) ) );
}
