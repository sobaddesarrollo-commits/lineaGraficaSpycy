<?php
/**
 * Campos ACF (versión GRATIS: sin Repeater ni Options Page).
 * Listas cortas = espacios numerados o "una línea por elemento".
 * Listas ilimitadas = tipos de contenido (estilos, artistas).
 * Los campos nunca se renombran una vez publicados (las claves son estables).
 */
defined( 'ABSPATH' ) || exit;

/** Avisa en el panel si ACF no está activo (el sitio sigue funcionando con los textos de fábrica). */
add_action( 'admin_notices', function () {
	if ( function_exists( 'acf_add_local_field_group' ) || ! current_user_can( 'activate_plugins' ) ) {
		return;
	}
	echo '<div class="notice notice-warning"><p><strong>B14 Tattoo Studio:</strong> instala y activa el plugin gratuito <em>Advanced Custom Fields</em> para editar textos, imágenes y colores desde el panel. Mientras tanto, el sitio muestra los textos de fábrica.</p></div>';
} );

/** Convierte las filas compactas en campos ACF. */
function b14_acf_build( $key, $context, $rows ) {
	$fields = array();
	foreach ( $rows as $row ) {
		$type  = $row[0];
		$extra = array();
		if ( 'tab' === $type ) {
			$fields[] = array( 'key' => 'field_b14_' . $key . '_tab_' . sanitize_key( $row[1] ), 'label' => $row[1], 'type' => 'tab', 'placement' => 'top' );
			continue;
		}
		if ( 'message' === $type ) {
			$fields[] = array( 'key' => 'field_b14_' . $key . '_msg_' . md5( $row[1] ), 'label' => '', 'type' => 'message', 'message' => $row[1], 'esc_html' => 0, 'new_lines' => 'wpautop' );
			continue;
		}
		$name  = $row[1];
		$label = $row[2];
		$extra = $row[3] ?? array();
		$f     = array(
			'key'           => 'field_b14_' . $key . '_' . $name,
			'name'          => $name,
			'label'         => $label,
			'default_value' => b14_default( $name, $context ),
		);
		switch ( $type ) {
			case 'text':
			case 'url':
			case 'email':
				$f['type'] = $type;
				break;
			case 'textarea':
				$f['type']      = 'textarea';
				$f['rows']      = 3;
				$f['new_lines'] = '';
				break;
			case 'lines':
				$f['type']         = 'textarea';
				$f['rows']         = 4;
				$f['new_lines']    = '';
				$f['instructions'] = 'Un elemento por línea.';
				break;
			case 'pairs':
				$f['type']         = 'textarea';
				$f['rows']         = 6;
				$f['new_lines']    = '';
				$f['instructions'] = 'Una línea por elemento, con el formato: Título | Texto. Para quitar un elemento, borra su línea.';
				break;
			case 'bool':
				$f['type']          = 'true_false';
				$f['ui']            = 1;
				$f['ui_on_text']    = 'Sí';
				$f['ui_off_text']   = 'No';
				$f['default_value'] = (int) (bool) $f['default_value'];
				break;
			case 'image':
				$f['type']          = 'image';
				$f['return_format'] = 'array';
				$f['preview_size']  = 'medium';
				$f['library']       = 'all';
				$f['default_value'] = '';
				unset( $f['default_value'] );
				break;
			case 'select':
				$f['type']       = 'select';
				$f['choices']    = $extra['choices'] ?? array();
				$f['allow_null'] = 0;
				$f['ui']         = 0;
				unset( $extra['choices'] );
				break;
			case 'color':
				$f['type'] = 'color_picker';
				break;
			case 'number':
				$f['type'] = 'number';
				break;
			case 'estilos':
				$f['type']          = 'post_object';
				$f['post_type']     = array( 'b14_estilo' );
				$f['multiple']      = 1;
				$f['return_format'] = 'id';
				$f['ui']            = 1;
				unset( $f['default_value'] );
				break;
		}
		$fields[] = array_merge( $f, $extra );
	}
	return $fields;
}

function b14_acf_group( $key, $title, $location, $context, $rows, $order = 0 ) {
	acf_add_local_field_group( array(
		'key'            => 'group_b14_' . $key,
		'title'          => $title,
		'fields'         => b14_acf_build( $key, $context, $rows ),
		'location'       => $location,
		'menu_order'     => $order,
		'hide_on_screen' => array( 'the_content', 'excerpt', 'featured_image', 'comments', 'discussion' ),
	) );
}

function b14_loc_template( $tpl ) {
	return array( array( array( 'param' => 'page_template', 'operator' => '==', 'value' => $tpl ) ) );
}

/* Filas reutilizables. */
function b14_rows_cta() {
	return array(
		array( 'tab', 'Llamado final' ),
		array( 'text', 'cta_titulo', 'Título' ),
		array( 'textarea', 'cta_texto', 'Texto' ),
		array( 'text', 'cta_boton', 'Texto del botón' ),
	);
}
function b14_rows_testimonios() {
	$rows = array(
		array( 'tab', 'Opiniones' ),
		array( 'message', 'Muestra aquí opiniones <strong>reales</strong> de tus clientes, con su permiso. Está apagado hasta que añadas las primeras.' ),
		array( 'bool', 'testimonios_mostrar', 'Mostrar sección de opiniones' ),
		array( 'text', 'testimonios_titulo', 'Título' ),
	);
	for ( $i = 1; $i <= 3; $i++ ) {
		$rows[] = array( 'textarea', "testimonio_{$i}_texto", "Opinión $i" );
		$rows[] = array( 'text', "testimonio_{$i}_nombre", "Nombre $i" );
	}
	return $rows;
}

add_action( 'acf/init', function () {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	$fonts_head = array();
	$fonts_body = array();
	foreach ( b14_fonts() as $slug => $f ) {
		if ( 'head' === $f['role'] ) {
			$fonts_head[ $slug ] = $f['label'];
		} else {
			$fonts_body[ $slug ] = $f['label'];
		}
	}

	/* ---------- Ajustes del Sitio ---------- */
	b14_acf_group( 'ajustes', 'Ajustes del Sitio', b14_loc_template( 'page-ajustes.php' ), 'ajustes', array(
		array( 'tab', 'Estudio' ),
		array( 'message', '<strong>Esta página es solo de ajustes.</strong> No la añadas al menú ni la publiques.' ),
		array( 'text', 'nombre', 'Nombre del estudio' ),
		array( 'text', 'tagline', 'Frase corta' ),
		array( 'image', 'logo', 'Logo (opcional, mejor PNG/SVG transparente)' ),
		array( 'text', 'ciudad', 'Ciudad y país' ),
		array( 'text', 'direccion', 'Dirección completa' ),
		array( 'url', 'mapa_url', 'Enlace de Google Maps (botón "Cómo llegar")' ),
		array( 'pairs', 'horario', 'Horario de atención' ),
		array( 'text', 'edad_minima', 'Edad mínima para tatuarse' ),
		array( 'textarea', 'footer_texto', 'Texto del pie de página' ),

		array( 'tab', 'Contacto y redes' ),
		array( 'text', 'telefono_visible', 'Teléfono visible (cómo se escribe en la web)' ),
		array( 'text', 'whatsapp', 'Número de WhatsApp (solo dígitos con código de país, ej. 593991234567)' ),
		array( 'textarea', 'whatsapp_mensaje', 'Mensaje inicial de WhatsApp' ),
		array( 'email', 'email_reservas', 'Correo que recibe las reservas (vacío = correo del administrador)' ),
		array( 'url', 'instagram', 'Instagram (URL)' ),
		array( 'url', 'tiktok', 'TikTok (URL)' ),
		array( 'url', 'facebook', 'Facebook (URL)' ),

		array( 'tab', 'Botón de WhatsApp' ),
		array( 'bool', 'wa_mostrar', 'Mostrar botón flotante de WhatsApp' ),
		array( 'select', 'wa_posicion', 'Posición', array( 'choices' => array( 'derecha' => 'Abajo a la derecha', 'izquierda' => 'Abajo a la izquierda' ) ) ),
		array( 'text', 'wa_texto', 'Texto junto al botón (aparece en pantallas grandes)' ),

		array( 'tab', 'Estilo visual' ),
		array( 'message', 'Elige la versión de diseño del sitio. Es el mismo contenido con otra piel. <strong>Datalands</strong> usa lienzo negro puro, tipografía mono para menús y botones en forma de cápsula (ignora los colores de la pestaña Colores).' ),
		array( 'select', 'diseno', 'Diseño', array( 'choices' => array( 'clasico' => 'Clásico (oscuro con tonos piel y marrón)', 'datalands' => 'Datalands (negro puro, mono y cápsulas, acento magenta)' ) ) ),

		array( 'tab', 'Colores' ),
		array( 'message', 'Valores del diseño original (oscuro con tonos piel y marrón). Cambia solo si lo necesitas: cuida el contraste del texto.' ),
		array( 'color', 'color_fondo', 'Fondo principal' ),
		array( 'color', 'color_texto', 'Texto principal' ),
		array( 'color', 'color_superficie', 'Superficies y bordes' ),
		array( 'color', 'color_piel', 'Fondo de secciones claras (tono piel)' ),
		array( 'color', 'color_marron', 'Texto sobre secciones claras' ),
		array( 'color', 'color_acento', 'Acento (detalles y estados)' ),

		array( 'tab', 'Tipografía' ),
		array( 'select', 'fuente_titulos', 'Fuente de títulos', array( 'choices' => $fonts_head ) ),
		array( 'select', 'fuente_cuerpo', 'Fuente de textos', array( 'choices' => $fonts_body ) ),
		array( 'select', 'mayusculas', 'Estilo del texto', array( 'choices' => array( 'titulos' => 'Mayúsculas en títulos, menú y botones; textos normales (recomendado, más legible)', 'si' => 'Todo en mayúsculas (como el sitio de referencia)', 'no' => 'Solo títulos en mayúsculas' ) ) ),

		array( 'tab', 'Privacidad y analítica' ),
		array( 'textarea', 'cookies_texto', 'Texto del aviso de cookies' ),
		array( 'url', 'analitica_src', 'Script de analítica (opcional). Solo se carga si el visitante lo acepta.' ),
	), 0 );

	/* ---------- Inicio ---------- */
	b14_acf_group( 'front', 'Inicio', array( array( array( 'param' => 'page_type', 'operator' => '==', 'value' => 'front_page' ) ) ), 'front', array_merge( array(
		array( 'tab', 'Buscadores' ),
		array( 'textarea', 'seo_descripcion', 'Descripción para Google (máx. 160 caracteres)' ),
		array( 'tab', 'Portada (hero)' ),
		array( 'text', 'hero_eyebrow', 'Línea pequeña superior' ),
		array( 'text', 'hero_titulo', 'Título principal' ),
		array( 'text', 'hero_sub', 'Subtítulo' ),
		array( 'text', 'hero_cta_texto', 'Botón principal' ),
		array( 'text', 'hero_cta2_texto', 'Botón de WhatsApp' ),
		array( 'text', 'hero_alt', 'Descripción de las fotos (accesibilidad)' ),
		array( 'image', 'hero_1_img', 'Foto 1 (horizontal, mín. 1600 px)' ),
		array( 'image', 'hero_2_img', 'Foto 2' ),
		array( 'image', 'hero_3_img', 'Foto 3' ),
		array( 'tab', 'Valores' ),
		array( 'bool', 'valores_mostrar', 'Mostrar' ),
		array( 'pairs', 'valores', 'Tres puntos fuertes' ),
		array( 'tab', 'Estilos' ),
		array( 'bool', 'estilos_mostrar', 'Mostrar' ),
		array( 'text', 'estilos_titulo', 'Título' ),
		array( 'textarea', 'estilos_texto', 'Texto' ),
		array( 'text', 'estilos_cta', 'Texto del botón' ),
		array( 'tab', 'Trabajos recientes' ),
		array( 'bool', 'trabajos_mostrar', 'Mostrar' ),
		array( 'text', 'trabajos_titulo', 'Título' ),
		array( 'textarea', 'trabajos_texto', 'Texto' ),
		array( 'text', 'trabajos_alt', 'Descripción de las fotos (accesibilidad)' ),
		array( 'image', 'trabajo_1_img', 'Foto 1' ),
		array( 'image', 'trabajo_2_img', 'Foto 2' ),
		array( 'image', 'trabajo_3_img', 'Foto 3' ),
		array( 'image', 'trabajo_4_img', 'Foto 4' ),
		array( 'image', 'trabajo_5_img', 'Foto 5' ),
		array( 'image', 'trabajo_6_img', 'Foto 6' ),
		array( 'tab', 'Artistas' ),
		array( 'message', 'Los artistas se editan en el menú <strong>Artistas</strong> del panel.' ),
		array( 'bool', 'artistas_mostrar', 'Mostrar' ),
		array( 'text', 'artistas_titulo', 'Título' ),
		array( 'textarea', 'artistas_texto', 'Texto' ),
		array( 'tab', 'Proceso' ),
		array( 'bool', 'proceso_mostrar', 'Mostrar' ),
		array( 'text', 'proceso_titulo', 'Título' ),
		array( 'pairs', 'proceso', 'Pasos' ),
	), b14_rows_testimonios(), array(
		array( 'tab', 'Reserva' ),
		array( 'bool', 'reserva_mostrar', 'Mostrar formulario en la portada' ),
		array( 'text', 'reserva_titulo', 'Título' ),
		array( 'textarea', 'reserva_texto', 'Texto' ),
		array( 'tab', 'Contacto' ),
		array( 'bool', 'contacto_mostrar', 'Mostrar bloque de contacto' ),
		array( 'text', 'contacto_titulo', 'Título' ),
		array( 'textarea', 'contacto_texto', 'Texto' ),
	), b14_rows_cta() ), 0 );

	/* ---------- Estilos (página) ---------- */
	b14_acf_group( 'estilos', 'Página de Estilos', b14_loc_template( 'page-estilos.php' ), 'page-estilos.php', array_merge( array(
		array( 'tab', 'Buscadores' ),
		array( 'textarea', 'seo_descripcion', 'Descripción para Google' ),
		array( 'tab', 'Encabezado' ),
		array( 'message', 'Los estilos se editan en el menú <strong>Estilos</strong> del panel.' ),
		array( 'text', 'hero_eyebrow', 'Línea pequeña superior' ),
		array( 'text', 'hero_titulo', 'Título' ),
		array( 'textarea', 'hero_texto', 'Texto' ),
		array( 'text', 'hero_alt', 'Descripción de la foto' ),
		array( 'image', 'hero_img', 'Foto de fondo (horizontal)' ),
		array( 'text', 'estilos_boton', 'Texto del botón de cada estilo' ),
		array( 'tab', 'Preguntas' ),
		array( 'text', 'faq_titulo', 'Título' ),
		array( 'pairs', 'faq', 'Preguntas y respuestas' ),
	), b14_rows_cta() ), 0 );

	/* ---------- Contacto / Reservar cita ---------- */
	b14_acf_group( 'contacto', 'Página de Reservar cita', b14_loc_template( 'page-contacto.php' ), 'page-contacto.php', array_merge( array(
		array( 'tab', 'Buscadores' ),
		array( 'textarea', 'seo_descripcion', 'Descripción para Google' ),
		array( 'tab', 'Encabezado' ),
		array( 'text', 'hero_eyebrow', 'Línea pequeña superior' ),
		array( 'text', 'hero_titulo', 'Título' ),
		array( 'textarea', 'hero_texto', 'Texto' ),
		array( 'text', 'hero_alt', 'Descripción de la foto' ),
		array( 'image', 'hero_img', 'Foto de fondo (horizontal)' ),
		array( 'tab', 'Beneficios' ),
		array( 'text', 'beneficios_titulo', 'Título' ),
		array( 'pairs', 'beneficios', 'Beneficios' ),
		array( 'image', 'foto_1_img', 'Foto lateral 1' ),
		array( 'image', 'foto_2_img', 'Foto lateral 2' ),
		array( 'tab', 'Qué pasa después' ),
		array( 'text', 'pasos_titulo', 'Título' ),
		array( 'pairs', 'pasos', 'Pasos' ),
		array( 'text', 'respuesta_texto', 'Texto sobre tiempos de respuesta' ),
		array( 'tab', 'Formulario' ),
		array( 'text', 'form_titulo', 'Título' ),
		array( 'textarea', 'form_texto', 'Texto' ),
		array( 'tab', 'Preguntas' ),
		array( 'text', 'faq_titulo', 'Título' ),
		array( 'pairs', 'faq', 'Preguntas y respuestas' ),
		array( 'tab', 'Ubicación' ),
		array( 'text', 'info_titulo', 'Título' ),
		array( 'textarea', 'info_texto', 'Texto' ),
		array( 'image', 'info_img', 'Foto del estudio o la fachada' ),
	), b14_rows_testimonios(), b14_rows_cta() ), 0 );

	/* ---------- Estilo (tipo de contenido) ---------- */
	b14_acf_group( 'estilo', 'Datos del estilo', array( array( array( 'param' => 'post_type', 'operator' => '==', 'value' => 'b14_estilo' ) ) ), 'estilo', array(
		array( 'textarea', 'descripcion', 'Descripción' ),
		array( 'text', 'ideal_para', 'Ideal para' ),
		array( 'image', 'foto_1', 'Foto 1' ),
		array( 'image', 'foto_2', 'Foto 2' ),
		array( 'image', 'foto_3', 'Foto 3' ),
		array( 'image', 'foto_4', 'Foto 4' ),
	) );

	/* ---------- Artista (tipo de contenido) ---------- */
	b14_acf_group( 'artista', 'Datos del artista', array( array( array( 'param' => 'post_type', 'operator' => '==', 'value' => 'b14_artista' ) ) ), 'artista', array(
		array( 'text', 'especialidad', 'Especialidad (frase corta)' ),
		array( 'estilos', 'estilos', 'Estilos que realiza' ),
		array( 'textarea', 'bio', 'Presentación' ),
		array( 'url', 'instagram', 'Instagram (URL)' ),
		array( 'image', 'foto', 'Foto de perfil (vertical)' ),
		array( 'image', 'galeria_1', 'Trabajo 1' ),
		array( 'image', 'galeria_2', 'Trabajo 2' ),
		array( 'image', 'galeria_3', 'Trabajo 3' ),
	) );
} );
