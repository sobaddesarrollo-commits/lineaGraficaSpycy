<?php
/**
 * Contenido de fábrica. Única fuente de verdad: si un campo nunca se guardó,
 * el tema usa este valor. Así el sitio se ve completo aunque ACF esté desactivado.
 *
 * Los textos son propios. Los marcados "CONFIRMAR" son afirmaciones del negocio
 * que el estudio debe validar o cambiar desde el panel.
 */
defined( 'ABSPATH' ) || exit;

/** Fuentes autoalojadas (todas libres, licencia OFL). Se pueden elegir en Ajustes del Sitio. */
function b14_fonts() {
	return array(
		'anton'         => array( 'label' => 'Anton (fuerte, condensada)', 'family' => 'Anton', 'role' => 'head', 'files' => array( 400 => 'anton-latin-400-normal.woff2' ), 'stack' => "'Anton', Impact, sans-serif" ),
		'bebas-neue'    => array( 'label' => 'Bebas Neue (limpia, condensada)', 'family' => 'Bebas Neue', 'role' => 'head', 'files' => array( 400 => 'bebas-neue-latin-400-normal.woff2' ), 'stack' => "'Bebas Neue', Impact, sans-serif" ),
		'oswald'        => array( 'label' => 'Oswald (versátil)', 'family' => 'Oswald', 'role' => 'head', 'files' => array( 400 => 'oswald-latin-400-normal.woff2', 700 => 'oswald-latin-700-normal.woff2' ), 'stack' => "'Oswald', 'Arial Narrow', sans-serif" ),
		'playfair'      => array( 'label' => 'Playfair Display (elegante, serif)', 'family' => 'Playfair Display', 'role' => 'head', 'files' => array( 400 => 'playfair-display-latin-400-normal.woff2', 700 => 'playfair-display-latin-700-normal.woff2' ), 'stack' => "'Playfair Display', Georgia, serif" ),
		'inter'         => array( 'label' => 'Inter (neutra, muy legible)', 'family' => 'Inter', 'role' => 'body', 'files' => array( 400 => 'inter-latin-400-normal.woff2', 700 => 'inter-latin-700-normal.woff2' ), 'stack' => "'Inter', system-ui, sans-serif" ),
		'space-grotesk' => array( 'label' => 'Space Grotesk (moderna)', 'family' => 'Space Grotesk', 'role' => 'body', 'files' => array( 400 => 'space-grotesk-latin-400-normal.woff2', 700 => 'space-grotesk-latin-700-normal.woff2' ), 'stack' => "'Space Grotesk', system-ui, sans-serif" ),
		'manrope'       => array( 'label' => 'Manrope (suave, geométrica)', 'family' => 'Manrope', 'role' => 'body', 'files' => array( 400 => 'manrope-latin-400-normal.woff2', 700 => 'manrope-latin-700-normal.woff2' ), 'stack' => "'Manrope', system-ui, sans-serif" ),
		'montserrat'    => array( 'label' => 'Montserrat (clásica)', 'family' => 'Montserrat', 'role' => 'body', 'files' => array( 400 => 'montserrat-latin-400-normal.woff2', 700 => 'montserrat-latin-700-normal.woff2' ), 'stack' => "'Montserrat', system-ui, sans-serif" ),
	);
}

/** Opciones cerradas del formulario de reserva. */
function b14_form_options() {
	return array(
		'zona'   => array( 'Brazo', 'Antebrazo', 'Hombro', 'Pecho', 'Costillas', 'Espalda', 'Pierna', 'Pantorrilla', 'Mano o pie', 'Cuello o cabeza', 'Aún no lo sé' ),
		'tamano' => array( 'Pequeño (hasta 8 cm)', 'Mediano (8 a 15 cm)', 'Grande (15 a 30 cm)', 'Extra grande (manga, espalda, pierna)', 'Aún no lo sé' ),
		'primer' => array( 'Sí, será mi primer tatuaje', 'No, ya tengo tatuajes', 'Quiero cubrir o rehacer uno' ),
	);
}

function b14_defaults() {
	static $d = null;
	if ( null !== $d ) {
		return $d;
	}

	$cta = array(
		'cta_titulo' => 'Tu próximo tatuaje empieza con un mensaje',
		'cta_texto'  => 'Cuéntanos tu idea y te respondemos con opciones de diseño, tiempos y cotización. Sin compromiso.',
		'cta_boton'  => 'Reservar mi cita',
	);

	$d = array(
		/* ---------- Ajustes del Sitio ---------- */
		'ajustes'           => array(
			'nombre'            => 'B14 Tattoo Studio',
			'tagline'           => 'Tatuajes de autor en Quito',
			'ciudad'            => 'Quito, Ecuador',
			'direccion'         => 'Quito, Ecuador (CONFIRMAR dirección exacta)',
			'mapa_url'          => 'https://www.google.com/maps/search/?api=1&query=Quito+Ecuador',
			'horario'           => "Lunes a viernes | 11:00 – 19:00\nSábados | 11:00 – 17:00\nDomingos | Cerrado",
			'telefono_visible'  => '+593 99 999 9999',
			'whatsapp'          => '593999999999',
			'whatsapp_mensaje'  => 'Hola B14 Tattoo Studio, quiero reservar una cita para tatuarme.',
			'email_reservas'    => '',
			'instagram'         => '',
			'tiktok'            => '',
			'facebook'          => '',
			'wa_mostrar'        => true,
			'wa_posicion'       => 'derecha',
			'wa_texto'          => '¿Hablamos?',
			'color_fondo'       => '#181818',
			'color_texto'       => '#f0f0f0',
			'color_superficie'  => '#3f3f3f',
			'color_piel'        => '#ffdbbf',
			'color_marron'      => '#3d2219',
			'color_acento'      => '#d4163c',
			'fuente_titulos'    => 'anton',
			'fuente_cuerpo'     => 'inter',
			'mayusculas'        => 'titulos',
			'diseno'            => 'clasico',
			'footer_texto'      => 'Estudio de tatuajes en Quito. Diseño personalizado, material de un solo uso y atención cercana.',
			'analitica_src'     => '',
			'cookies_texto'     => 'Usamos solo lo imprescindible para que la web funcione. Con tu permiso, también medimos visitas de forma anónima para mejorarla.',
			'edad_minima'       => '18',
		),

		/* ---------- Inicio ---------- */
		'front'             => array_merge( array(
			'seo_descripcion'   => 'B14 Tattoo Studio, estudio de tatuajes en Quito. Realismo, línea fina, blackwork y más. Reserva tu cita y habla con nosotros por WhatsApp.',
			'hero_eyebrow'      => 'Quito · Ecuador',
			'hero_titulo'       => 'B14 Tattoo Studio',
			'hero_sub'          => 'Tatuajes de autor, diseñados contigo y hechos para durar.',
			'hero_cta_texto'    => 'Reservar cita',
			'hero_cta2_texto'   => 'Escríbenos por WhatsApp',
			'hero_alt'          => 'Tatuador trabajando en B14 Tattoo Studio, Quito',
			'valores_mostrar'   => true,
			'valores'           => "Diseño a tu medida | Nada de plantillas: cada pieza se dibuja pensando en tu piel, tu zona y tu historia.\nArtistas especializados | Cada tatuador domina su estilo, así que eliges a quien mejor lo hace.\nProceso cuidado | Material de un solo uso, ambiente limpio y acompañamiento antes, durante y después.",
			'estilos_mostrar'   => true,
			'estilos_titulo'    => 'Un estilo para cada historia',
			'estilos_texto'     => 'Del realismo más fino al blackwork más contundente. Explora los estilos y elige el que va contigo.',
			'estilos_cta'       => 'Elige el tuyo',
			'trabajos_mostrar'  => true,
			'trabajos_titulo'   => 'Trabajos recientes',
			'trabajos_texto'    => 'Una muestra de lo que sale del estudio. Cada pieza, única.',
			'trabajos_alt'      => 'Tatuaje realizado en B14 Tattoo Studio',
			'artistas_mostrar'  => true,
			'artistas_titulo'   => 'Conoce a nuestros artistas',
			'artistas_texto'    => 'Filtra por estilo y encuentra a la persona ideal para tu proyecto.',
			'proceso_mostrar'   => true,
			'proceso_titulo'    => 'Así es reservar en B14',
			'proceso'           => "Cuéntanos tu idea | Escríbenos por el formulario o por WhatsApp con tu referencia, zona y tamaño.\nDiseño y cotización | Te proponemos el diseño y un precio claro antes de empezar.\nTu sesión | Llegas, ajustamos los últimos detalles y tatuamos con calma.\nCuidados y retoque | Te explicamos cómo cuidarlo para que cicatrice perfecto.",
			'testimonios_mostrar' => false,
			'testimonios_titulo'  => 'Lo que dicen nuestros clientes',
			'testimonio_1_texto'  => '',
			'testimonio_1_nombre' => '',
			'testimonio_2_texto'  => '',
			'testimonio_2_nombre' => '',
			'testimonio_3_texto'  => '',
			'testimonio_3_nombre' => '',
			'reserva_mostrar'   => true,
			'reserva_titulo'    => 'Reserva ahora',
			'reserva_texto'     => 'Déjanos tus datos y tu idea. Te contactamos para afinar el diseño y agendar la fecha.',
			'contacto_mostrar'  => true,
			'contacto_titulo'   => '¿Dudas sobre tu proyecto?',
			'contacto_texto'    => 'Escríbenos o pásate por el estudio. Te asesoramos sin compromiso.',
		), $cta ),

		/* ---------- Estilos ---------- */
		'page-estilos.php'  => array_merge( array(
			'seo_descripcion' => 'Estilos de tatuaje en B14 Tattoo Studio, Quito: realismo, microrealismo, blackwork, línea fina, neotradicional, anime y más.',
			'hero_eyebrow'    => 'Estilos',
			'hero_titulo'     => 'Maestros en diferentes estilos',
			'hero_texto'      => 'Cada estilo tiene su técnica y su carácter. Mira ejemplos, lee para qué sirve cada uno y reserva con el artista indicado.',
			'hero_alt'        => 'Tatuajes en distintos estilos realizados en B14 Tattoo Studio',
			'estilos_boton'   => 'Reservar en este estilo',
			'faq_titulo'      => '¿No sabes qué estilo elegir?',
			'faq'             => "¿Cómo elijo un estilo? | Cuéntanos qué quieres expresar y dónde lo quieres. Te recomendamos el estilo y el artista que mejor encajan.\n¿Puedo mezclar estilos? | Sí. Muchos proyectos combinan, por ejemplo, realismo con detalles de línea fina. Lo valoramos contigo.\n¿Qué estilo envejece mejor? | Los trazos firmes y el buen contraste aguantan mejor el paso del tiempo. Te lo explicamos para tu caso concreto.\n¿Puedo traer mi propia referencia? | Claro. La usamos como inspiración para crear un diseño original adaptado a ti.",
		), $cta ),

		/* ---------- Contacto / Reservar cita ---------- */
		'page-contacto.php' => array_merge( array(
			'seo_descripcion'   => 'Reserva tu cita en B14 Tattoo Studio, Quito. Cuéntanos tu idea y te respondemos con diseño y cotización. También por WhatsApp.',
			'hero_eyebrow'      => 'Reservar cita',
			'hero_titulo'       => 'Tu tatuaje, a tu medida',
			'hero_texto'        => 'Cuéntanos tu idea en un minuto. Nosotros te respondemos con diseño, tiempos y una cotización clara.',
			'hero_alt'          => 'Interior de B14 Tattoo Studio en Quito',
			'beneficios_titulo' => 'Por qué reservar en B14',
			'beneficios'        => "Diseño personalizado | Nada de copiar y pegar: creamos tu pieza desde cero.\nArtistas por estilo | Te asignamos a quien mejor domina lo que buscas.\nPrecio claro desde el inicio | Cotización antes de empezar, sin sorpresas.\nHigiene y material de un solo uso | Tu seguridad no se negocia.\nAcompañamiento posterior | Guía de cuidados y retoque si lo necesita.",
			'pasos_titulo'      => '¿Qué pasa después de enviar?',
			'pasos'             => "Recibimos tu solicitud | La revisamos con el artista indicado.\nTe escribimos | Por WhatsApp o correo, para afinar idea, tamaño y zona.\nDiseño y fecha | Te mostramos la propuesta y agendamos tu sesión.\nTu sesión | Llegas, revisamos todo y empezamos.",
			'respuesta_texto'   => 'Respondemos por WhatsApp en horario de atención.',
			'form_titulo'       => 'Cuéntanos tu idea',
			'form_texto'        => 'Cuanto más detalle nos des, mejor será la primera propuesta. Los campos con * son obligatorios.',
			'faq_titulo'        => 'Preguntas frecuentes',
			'faq'               => "¿Cuánto cuesta un tatuaje? | Depende del tamaño, la zona y el nivel de detalle. Te damos una cotización clara antes de empezar.\n¿Duele mucho? | Depende de la zona y de cada persona. Te contamos qué esperar y hacemos pausas cuando las necesites.\n¿Cómo debo cuidarlo después? | Te entregamos una guía de cuidados y estamos disponibles por WhatsApp para resolver dudas.\n¿Puedo llevar mi propio diseño? | Sí, puedes llevar referencias. Las adaptamos para crear una pieza original.\n¿Tatúan a menores de edad? | No. Solo atendemos a personas mayores de 18 años (CONFIRMAR política del estudio).\n¿Hacen retoques? | Sí. Si tu tatuaje necesita un retoque tras cicatrizar, lo revisamos contigo.",
			'info_titulo'       => 'Visítanos en Quito',
			'info_texto'        => 'Pásate por el estudio para conocer al equipo y ver nuestro trabajo de cerca.',
			'testimonios_mostrar' => false,
			'testimonios_titulo'  => 'Lo que dicen nuestros clientes',
			'testimonio_1_texto'  => '',
			'testimonio_1_nombre' => '',
			'testimonio_2_texto'  => '',
			'testimonio_2_nombre' => '',
			'testimonio_3_texto'  => '',
			'testimonio_3_nombre' => '',
		), $cta ),
	);
	return $d;
}

/** Estilos de fábrica (se crean una sola vez). slug => [título, descripción, ideal para] */
function b14_seed_estilos() {
	return array(
		'realismo'     => array( 'Realismo', 'Retratos y escenas con volumen, sombras suaves y detalle fotográfico en blanco y negro o color.', 'Retratos, animales, recuerdos con significado' ),
		'microrealismo' => array( 'Microrealismo', 'Realismo a pequeña escala: detalle fino en piezas discretas que se leen de cerca.', 'Piezas pequeñas y delicadas' ),
		'blackwork'    => array( 'Blackwork', 'Negro sólido, contraste fuerte y composiciones atrevidas que se ven desde lejos.', 'Piezas grandes, mangas, cubrir tatuajes antiguos' ),
		'linea-fina'   => array( 'Línea fina', 'Trazos delgados y elegantes para diseños minimalistas, florales o con letras.', 'Primer tatuaje, diseños sutiles' ),
		'neotradicional' => array( 'Neotradicional', 'Líneas marcadas y color vivo con un giro moderno sobre la escuela clásica.', 'Color, flores, animales y diseños con carácter' ),
		'anime'        => array( 'Anime', 'Personajes y escenas de tus series favoritas, con línea limpia y color intenso.', 'Fans del anime y el manga' ),
		'mandalas'     => array( 'Mandalas y geometría', 'Simetría, puntillismo y patrones que se adaptan al cuerpo.', 'Espalda, hombro, antebrazo' ),
		'color'        => array( 'Realismo a color', 'Color con degradados suaves y gran fidelidad para piezas llenas de vida.', 'Paisajes, flores, retratos con color' ),
	);
}

/** Artistas de ejemplo: el estudio los reemplaza por el equipo real. */
function b14_seed_artistas() {
	return array(
		array( 'Artista 01', 'Realismo y microrealismo', array( 'realismo', 'microrealismo' ) ),
		array( 'Artista 02', 'Blackwork y geometría', array( 'blackwork', 'mandalas' ) ),
		array( 'Artista 03', 'Línea fina y minimalismo', array( 'linea-fina', 'microrealismo' ) ),
		array( 'Artista 04', 'Neotradicional y color', array( 'neotradicional', 'color' ) ),
		array( 'Artista 05', 'Anime y color', array( 'anime', 'color' ) ),
		array( 'Artista 06', 'Realismo a color', array( 'color', 'realismo' ) ),
	);
}

function b14_default( $name, $context ) {
	$d = b14_defaults();
	return $d[ $context ][ $name ] ?? null;
}
