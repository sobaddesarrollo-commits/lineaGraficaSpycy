<?php
/**
 * B14 Tattoo Studio — funciones del tema.
 * Prefijo: b14_  |  Text domain: b14
 */
defined( 'ABSPATH' ) || exit;

define( 'B14_VERSION', '1.1.0' );
define( 'B14_DIR', get_template_directory() );
define( 'B14_URI', get_template_directory_uri() );

foreach ( array( 'defaults', 'template-tags', 'setup', 'acf-fields', 'enqueue', 'forms', 'admin', 'seed' ) as $b14_file ) {
	require_once B14_DIR . '/inc/' . $b14_file . '.php';
}
