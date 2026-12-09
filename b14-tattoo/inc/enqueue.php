<?php
/**
 * CSS, JS, fuentes autoalojadas y variables editables desde Ajustes.
 */
defined( 'ABSPATH' ) || exit;

function b14_color( $name ) {
	$v = sanitize_hex_color( (string) b14_opt( $name ) );
	return $v ? $v : (string) b14_default( $name, 'ajustes' );
}

function b14_font_slug( $opt, $role ) {
	$fonts = b14_fonts();
	$slug  = (string) b14_opt( $opt );
	if ( isset( $fonts[ $slug ] ) && $fonts[ $slug ]['role'] === $role ) {
		return $slug;
	}
	return (string) b14_default( $opt, 'ajustes' );
}

/** @font-face solo de las fuentes elegidas. */
function b14_font_face_css() {
	$fonts = b14_fonts();
	$css   = '';
	foreach ( array( b14_font_slug( 'fuente_titulos', 'head' ), b14_font_slug( 'fuente_cuerpo', 'body' ) ) as $slug ) {
		$f = $fonts[ $slug ];
		foreach ( $f['files'] as $weight => $file ) {
			$css .= sprintf(
				"@font-face{font-family:'%s';font-style:normal;font-weight:%d;font-display:swap;src:url('%s') format('woff2');}\n",
				$f['family'],
				$weight,
				esc_url_raw( B14_URI . '/assets/fonts/' . $file )
			);
		}
	}
	return $css;
}

function b14_root_css() {
	$fonts = b14_fonts();
	$head  = $fonts[ b14_font_slug( 'fuente_titulos', 'head' ) ];
	$body  = $fonts[ b14_font_slug( 'fuente_cuerpo', 'body' ) ];
	$mode  = (string) b14_opt( 'mayusculas' );
	$mode  = in_array( $mode, array( 'si', 'no', 'titulos' ), true ) ? $mode : 'titulos';
	$vars  = array(
		'--c-bg'      => b14_color( 'color_fondo' ),
		'--c-ink'     => b14_color( 'color_texto' ),
		'--c-surface' => b14_color( 'color_superficie' ),
		'--c-skin'    => b14_color( 'color_piel' ),
		'--c-brown'   => b14_color( 'color_marron' ),
		'--c-accent'  => b14_color( 'color_acento' ),
		'--f-head'    => $head['stack'],
		'--f-body'    => $body['stack'],
		'--upper'     => 'si' === $mode ? 'uppercase' : 'none',
		'--upper-ui'  => 'no' === $mode ? 'none' : 'uppercase',
		'--track'     => 'si' === $mode ? '0.07em' : '0.005em',
		'--track-ui'  => 'no' === $mode ? '0.02em' : '0.08em',
		'--head-w'    => isset( $head['files'][700] ) ? '700' : '400',
	);
	$out = ':root{';
	foreach ( $vars as $k => $v ) {
		$out .= $k . ':' . $v . ';';
	}
	return $out . '}';
}

function b14_skin() {
	return 'datalands' === b14_opt( 'diseno' ) ? 'datalands' : 'clasico';
}
add_filter( 'body_class', function ( $c ) {
	$c[] = 'skin-' . b14_skin();
	return $c;
} );

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'b14-main', B14_URI . '/assets/css/main.css', array(), B14_VERSION );
	$extra = '';
	if ( 'datalands' === b14_skin() ) {
		foreach ( array( 400, 600 ) as $w ) {
			$extra .= sprintf( "@font-face{font-family:'Martian Mono';font-style:normal;font-weight:%d;font-display:swap;src:url('%s') format('woff2');}\n", $w, esc_url_raw( B14_URI . '/assets/fonts/martian-mono-latin-' . $w . '-normal.woff2' ) );
		}
	}
	wp_add_inline_style( 'b14-main', b14_font_face_css() . $extra . b14_root_css() );
	if ( 'datalands' === b14_skin() ) {
		wp_enqueue_style( 'b14-skin', B14_URI . '/assets/css/skin-datalands.css', array( 'b14-main' ), B14_VERSION );
	}
	wp_enqueue_script( 'b14-main', B14_URI . '/assets/js/main.js', array(), B14_VERSION, array( 'in_footer' => true, 'strategy' => 'defer' ) );
	wp_localize_script( 'b14-main', 'B14', array(
		'analytics' => esc_url_raw( (string) b14_opt( 'analitica_src' ) ),
	) );
} );

/* Precarga de la fuente de títulos (mejora LCP del hero). */
add_action( 'wp_head', function () {
	$fonts = b14_fonts();
	$f     = $fonts[ b14_font_slug( 'fuente_titulos', 'head' ) ];
	$file  = reset( $f['files'] );
	printf( "<link rel=\"preload\" href=\"%s\" as=\"font\" type=\"font/woff2\" crossorigin>\n", esc_url( B14_URI . '/assets/fonts/' . $file ) );
}, 2 );

/* Quita estilos de bloques que este tema no usa. */
add_action( 'wp_enqueue_scripts', function () {
	wp_dequeue_style( 'wp-block-library' );
	wp_dequeue_style( 'wp-block-library-theme' );
	wp_dequeue_style( 'global-styles' );
	wp_dequeue_style( 'classic-theme-styles' );
}, 100 );
