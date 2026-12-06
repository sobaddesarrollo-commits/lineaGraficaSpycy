# B. Arquitectura WordPress: réplica editable de la home de gangatattoo.com

Agente B (Arquitecto WP). Solo diseño, sin código del tema. Base: skill `wordpress-design-md` (SKILL.md + 5 references), `spicyads-brand/` y `referencia/gangatattoo-mirror/index.html`.

## 0. Hallazgos de la home y supuestos

La home espejo (Astro, Tailwind) tiene estas secciones, en orden:

| Cód. | Sección | Contenido observado |
|---|---|---|
| H1 | Header fijo + menú móvil | Logo, CTA "Reserva tu cita", Artistas, Estilos, Estudio, Contacto, Academy (externo) |
| H2 | Hero (90vh/100vh) | Título "Ganga Tattoo España", fondo/medio a pantalla completa |
| H3 | Estilos | "Maestros en diferentes estilos": 10 estilos enlazados a páginas (`/blackwork`, `/anime`…) |
| H4 | Artistas | "Conoce a nuestros artistas": 29 tarjetas (nombre, 1-3 estilos, "Descubre su trabajo"), filtro por nombre/estilo, estado vacío, "Ver más artistas" |
| H5 | Celebridades | "Elegidos por celebridades globales": 8 nombres (se repiten en marquesina) |
| H6 | Reserva | Formulario: nombre, email, teléfono (con prefijo), idea de tatuaje, estilo (select), artista (select) |
| H7 | Contacto | Texto de orientación, teléfono, dirección, Instagram, mapa |
| H8 | CTA final + Academy | "No te lo pienses más", enlace a la Academy |
| H9 | Footer | Legales, créditos, copyright |
| H10 | Banner de cookies | Aceptar/Rechazar |

Supuestos, a confirmar con el usuario:

- **Tokens visuales de la réplica.** Se extraen del espejo: `#000000`, `#f0f0f0`, `#ffffff`, `#3d2219` (marrón), `#ffdbbf` (piel), `#d4163c` (rojo), `#b6b6b6`, `#f5b400`. Tipografías: Aro y NB International Pro CG, ambas propietarias (woff2 locales).
- **Marca SpicyAds.** Es de la agencia (ají: `#f07422`, `#e53130`, `#a5244a`; Anton, Hanken Grotesk, Space Mono). Se usa solo como valor de fábrica del **panel/créditos**, o como skin alternativo si el cliente final es SpicyAds. No se mezclan las dos paletas en una página.
- **Prefijo del tema:** `gtp` (carpeta `gtp-base/`, funciones `gtp_…`, text domain `gtp`). Es cambiable antes de programar.
- La web es una réplica de estructura y comportamiento. Imágenes, textos de marca y fuentes de gangatattoo son material de un tercero (ver riesgos).

## 1. Estructura de archivos del tema

```
gtp-base/
├── style.css                 Solo cabecera (Theme Name, Version, Text Domain: gtp)
├── functions.php             define('GTP_VERSION','1.0.0') + require de /inc
├── header.php / footer.php
├── front-page.php            Solo get_template_part() de cada sección, en orden
├── page-ajustes.php          Plantilla de la página oculta "Ajustes del Sitio" (noindex, fuera del menú)
├── page-estilo.php           Plantilla simple para páginas de estilo (fase 2)
├── page.php, index.php, 404.php, single-gtp_artista.php (fase 2)
├── template-parts/
│   ├── icons.php             Sprite SVG
│   └── sections/
│       ├── hero.php          H2
│       ├── estilos.php       H3
│       ├── artistas.php      H4 (WP_Query del CPT + filtro)
│       ├── celebridades.php  H5
│       ├── reserva.php       H6 (formulario)
│       ├── contacto.php      H7
│       ├── cta-final.php     H8
│       └── cookies.php       H10
├── inc/
│   ├── defaults.php          Contenido de fábrica (única fuente)
│   ├── acf-fields.php        Constructor + grupos (portada, artista, galería, testimonio)
│   ├── acf-options.php       Campos de Ajustes del Sitio
│   ├── template-tags.php     gtp_get/gtp_opt/gtp_e/gtp_lines/gtp_pairs, gtp_img, gtp_tokens, gtp_css_vars
│   ├── setup.php             Soportes, menús, CPT, taxonomía, no-caché, avisos
│   ├── enqueue.php           CSS/JS versionados, @font-face locales o Google Fonts de lista blanca
│   ├── forms.php             admin-post reserva: nonce + honeypot + saneo + correo + gracias
│   ├── admin.php             Columnas, Duplicar, datos demo con bandera en admin_init
│   └── fonts.php             Lista blanca de fuentes
├── assets/
│   ├── css/main.css          :root arriba, luego base, componentes, secciones
│   ├── js/main.js            IIFE sin dependencias (menú, filtro, cookies, revelado, validación)
│   ├── fonts/                woff2 locales (solo si hay licencia)
│   └── images/demo/          WebP 1200-1600 px de muestra
└── INSTALACION.md
```

**Tipos de contenido (listas ilimitadas, `public=false`, `show_ui=true`):**

| CPT / taxonomía | Uso | Campos ACF |
|---|---|---|
| `gtp_artista` | Los 29 artistas (crece sin tocar el tema) | foto, estilos (taxonomía), enlace perfil, orden, destacado, Instagram |
| `gtp_estilo` (taxonomía o CPT) | 10 estilos; alimenta el select del formulario y el filtro | imagen, descripción corta, enlace |
| `gtp_galeria` | Trabajos/fotos | imagen, artista (relación), estilo |
| `gtp_testimonio` | Opiniones (la home actual no las muestra; queda listo, apagado por defecto) | texto, autor, foto |
| `gtp_celebridad` | Opcional. Con 8 nombres basta un textarea "uno por línea"; CPT solo si se quieren fotos | nombre, foto |

Regla: **hasta ~8 elementos fijos = slots numerados o textarea; más de 8 o crecimiento continuo = CPT.**

## 2. Mapa sección → campos ACF gratis (valores de fábrica)

Todos los valores viven en `inc/defaults.php`. Cada grupo lleva "Mostrar" (bool, por defecto sí). Sin repeater ni Options Page.

### 2.1 Ajustes del Sitio (`page-ajustes.php`, contexto `ajustes`)

| Campo | Tipo | Fábrica |
|---|---|---|
| marca_nombre | text | Ganga Tattoo España |
| logo | image | `demo/logo.webp` |
| telefono | text | +34 667 88 31 20 |
| email_avisos | text (email) | vacío, con respaldo a `admin_email` |
| direccion | textarea | Av. Primero de Mayo, 40, 30120. Murcia, España. |
| instagram_url / mapa_url | url | instagram.com/gangatattoospain / enlace Maps |
| academy_url / academy_texto | url / text | gangatattooacademy.com / Ganga Academy |
| menu_1..6 | pairs "Texto \| ancla" | Reserva tu cita, Artistas, Estilos, Estudio, Contacto, Academy |
| legal_terminos_url / legal_privacidad_url | url | /terminos-y-condiciones, /politica-de-privacidad |
| copyright | text | `{año}` Todos los derechos reservados |
| colores (bg, text, accent, accent_2, surface, line) | color | ver sección 4 |
| fuente_display / fuente_body | select (lista blanca) | ver sección 4 |
| t_title, t_body, t_nav, t_btn | select cerrado | 1 / 16px / 14px / 15px |
| cookies_mostrar, cookies_texto, cookies_aceptar, cookies_rechazar | bool/text | sí / "Usamos cookies para mejorar tu experiencia…" |
| gsap_activar | bool | no (CSS puro por defecto) |
| codigo_pixel_gracias | textarea (solo admin) | vacío |

### 2.2 Portada (contexto `front`)

| Sección | Campos | Fábrica |
|---|---|---|
| H2 Hero | hero_mostrar, hero_titulo, hero_subtitulo, hero_media_tipo (select imagen/video), hero_imagen, hero_video (url mp4 propia o YouTube/Vimeo), hero_cta_texto, hero_cta_destino | "Ganga Tattoo España", subtítulo vacío, imagen demo, CTA "Reserva tu cita" a `#reserva` |
| H3 Estilos | estilos_mostrar, estilos_titulo, estilos_eyebrow | "Maestros en diferentes estilos"; la lista sale de `gtp_estilo` (10 de fábrica) |
| H4 Artistas | artistas_mostrar, artistas_titulo, artistas_inicial (select 8/12/16), artistas_filtro (bool), artistas_boton_mas, artistas_vacio_titulo, artistas_vacio_texto | "Conoce a nuestros artistas", 12, sí, "Ver más artistas", "No hemos encontrado ningún artista" |
| H5 Celebridades | celeb_mostrar, celeb_titulo, celeb_subtitulo, celeb_lista (lines) | "Elegidos por celebridades globales", "Grandes celebridades confían en nosotros su lienzo único, su piel.", 8 nombres de la home |
| H6 Reserva | reserva_mostrar, reserva_titulo, reserva_texto, reserva_ok, reserva_boton, reserva_campos_opcionales | "Reserva ahora", "Agradécenos después", "Reservar" |
| H7 Contacto | contacto_mostrar, contacto_titulo, contacto_texto, mapa_embed (https y dominios Google) | "¿Dudas sobre tu proyecto? Te orientamos antes de dar el paso" |
| H8 CTA final | cta_mostrar, cta_titulo, cta_boton, academy_titulo, academy_texto | "No te lo pienses más", "Reserva tu cita", "Prepara tu futuro como tatuador en tiempo récord con nosotros." |
| SEO | seo_titulo, seo_descripcion | Título y descripción de la home espejo |

### 2.3 Grupos de CPT

| Grupo | Campos | Fábrica |
|---|---|---|
| `gtp_artista` | foto (image), estilos (taxonomía), perfil_url, instagram, destacado (bool), orden (select 1-99), mostrar | 29 artistas creados una sola vez en `admin_init` con bandera, meta `_gtp_demo` |
| `gtp_estilo` | imagen, descripcion, enlace, orden | 10 estilos de la home |
| `gtp_galeria` | imagen, artista (post object), estilo | 12 fotos demo (apagadas si hay reales) |
| `gtp_testimonio` | texto, autor, foto, mostrar | 3 ejemplos marcados como demo, sección apagada |

Las claves de campo son estables (`field_gtp_<grupo>_<nombre>`); nunca se renombra un campo con contenido. Con ACF desactivado todo se ve igual por `gtp_default()`. Los CPT son datos, no campos: sin ACF el listado de artistas sigue saliendo (nombre y miniatura nativos) y los campos extra caen a su fábrica.

## 3. Plugins: lista cerrada

| Necesidad | Recomendación | Justificación | Alternativa "sin plugin" |
|---|---|---|---|
| Campos | **ACF gratis** (nunca PRO) | Regla de la skill; sin licencias | El tema funciona sin él con `defaults.php` |
| SEO | **Rank Math** o **SEO Framework** (uno solo) | Sitemap, schema, redirecciones. SEO Framework es más ligero | Mínimo en el tema: `wp_title`, meta description desde ACF, `wp_robots`, JSON-LD LocalBusiness desde Ajustes. Suficiente para una landing |
| Caché | **LiteSpeed Cache** si el hosting es LiteSpeed; si no, **WP Super Cache** | El tema ya marca como no cacheable la página con formulario (`DONOTCACHEPAGE`) | Caché del hosting (cPanel) |
| Formularios | **Propio (admin-post, nonce + honeypot + saneo)** | Un solo formulario; sin dependencias ni peso | CF7 solo si el cliente quiere crear formularios nuevos. No se usan ambos |
| SMTP | **WP Mail SMTP** | Entrega y límite por hora del hosting | Ninguna fiable; el `mail()` del hosting suele caer en spam |
| Imágenes WebP | **Se suben ya en WebP** (1200-1600 px) | Evita plugin; el tema trae demo en WebP | **Converter for Media** o **EWWW** (opción) si el cliente sube JPG pesados |
| Seguridad | **Wordfence** (gratis) o **Limit Login Attempts Reloaded** | Cortafuegos + límite de intentos | Cambiar `/wp-login`, 2FA del hosting, no usar `admin` como usuario |
| Backups | **UpdraftPlus** (gratis) + copia de cPanel/JetBackup | Restauración rápida antes de cada zip | Copia manual de cPanel |
| Cookies | **Banner propio** (H10) con localStorage; solo carga analítica tras "Aceptar" | La home usa un banner simple | Plugin CMP (Complianz) si hace falta cumplimiento RGPD formal con registro |
| Analítica | **Sin plugin**: snippet en Ajustes (solo admin), condicionado al consentimiento | Evita plugins pesados | Site Kit si el cliente lo pide |

Total instalados de salida: ACF, SEO (1), WP Mail SMTP, UpdraftPlus, caché (1), seguridad (1). Nada de page builders.

## 4. Plan de CSS editable

- `main.css` con `:root` completo y, debajo, solo `var(--…)`. Cero colores a mano.
- El tema imprime en `wp_head` (prioridad 20) un `<style>:root{…}</style>` con lo guardado en Ajustes; `sanitize_hex_color()` y respaldo de fábrica.
- Tokens de la réplica (comentar el origen al lado):

| Variable | Fábrica | Origen |
|---|---|---|
| `--color-bg` | `#f0f0f0` | fondo claro del espejo |
| `--color-ink` | `#000000` | texto/hero |
| `--color-surface` | `#ffffff` | tarjetas |
| `--color-brown` | `#3d2219` | secciones cálidas |
| `--color-skin` | `#ffdbbf` | acentos suaves |
| `--color-accent` | `#d4163c` | único color de acción (botón principal) |
| `--color-line` | `#b6b6b6` | bordes |
| `--color-star` | `#f5b400` | detalle (valoraciones) |
| `--*-rgb` | derivados | para `rgba()` |
| `--font-display` / `--font-body` | Aro + NB International, con respaldo | `@font-face` locales si hay licencia |
| `--maxw`, `--gutter`, `--section-y`, `--r-card`, `--r-pill`, `--ease`, `--dur` | `clamp()` | del espejo |

- **Fuentes (lista blanca en `inc/fonts.php`)**: cada entrada lleva clave, parámetro de carga, fallback y peso. Fábrica: las propias de la marca (locales). Alternativas de Google Fonts libres y parecidas: Anton/Bebas Neue (display condensado), Inter, Hanken Grotesk, DM Sans (cuerpo). Una fuente fuera de la lista nunca llega al CSS.
- Tamaños: selects cerrados, convertidos a `--t-title` (0.85-1.16), `--t-body` (15-18 px), `--t-nav` (12-15), `--t-btn` (14-17); el CSS los usa con `calc(clamp(...) * var(--t-title,1))`.
- Tamaño por bloque: select Pequeño/Mediano/Grande que elige la clase.
- Base obligatoria: `[hidden]{display:none!important}`, `box-sizing`, cabecera `position:fixed/sticky` con ajuste a `.admin-bar`, `color-scheme: light` (la home es clara; **sin modo oscuro**, la skill lo prohíbe si el design no lo define; el hero oscuro es una sección, no un tema).
- Componentes como clases: `.pill`, `.pill--accent`, `.pill--outline`, `.eyebrow`, `.display.d-xl`, `.card-artista`, `.badge`. Menú con `white-space:nowrap`, revisado a 1060 px.
- Movimiento: `prefers-reduced-motion` respetado; revelado con `[data-reveal]` y CSS puro; GSAP solo si se activa en Ajustes.

## 5. Plan de pruebas locales

1. **Sintaxis:** `for f in $(find gtp-base -name '*.php'); do php -l "$f"; done` y `node --check gtp-base/assets/js/main.js`.
2. **WordPress Playground sin internet** (`@wp-playground/cli` + `wordpress-builds` desde npm): montar el tema, blueprint mínimo con `login`; `runPHP` para activar el tema, crear la página de portada y la de Ajustes por plantilla y fijar `page_on_front`. Parar con `fuser -k 9501/tcp`.
3. **Sin ACF** (no descargable offline): la prueba principal valida que todo se ve completo con los valores de fábrica. Para probar ACF, instalar el zip en un WordPress real de staging.
4. **Capturas con Playwright** (`headless_shell`) a **1060, 1440 y 390 px** (con menú móvil abierto): hero, estilos, grid de artistas, filtro, formulario, cookies.
5. **Flujo del formulario:** envío válido, honeypot lleno, nonce inválido, email malo, teléfono vacío; comprobar redirección a gracias y que el correo sale al destinatario real o al `admin_email`.
6. **Checks funcionales:** filtro por nombre/estilo y estado vacío, "Ver más artistas", cookies (aceptar/rechazar persiste), ancla del CTA, `[hidden]`, desactivar ACF.
7. **Revisión de riesgos** de la skill: números/teléfono, caché, menú a 1060 px, datos demo por reemplazar.

## 6. Despliegue cPanel

1. PHP 8.1+; revisar límites de subida y de correos por hora; una BD por sitio; subdominio si no hay dominios adicionales.
2. SSL (AutoSSL) tras resolver el DNS; si falla, reemitir.
3. Softaculous: instalar WordPress, idioma `es_ES`, zona horaria `Europe/Madrid`, `admin_email` real.
4. Subir `gtp-base.zip` (la carpeta interior se llama exactamente `gtp-base`); plugins de la sección 3.
5. Entrar al Escritorio una vez (datos demo en `admin_init`); crear páginas por plantilla (Inicio, Ajustes del Sitio, Gracias); Ajustes > Lectura: página estática; enlaces "Nombre de la entrada".
6. Rellenar Ajustes del Sitio, SMTP (host=dominio, 465 SSL) y probar un envío real.
7. Mantener "Disuadir a los motores de búsqueda" hasta el lanzamiento.
8. Actualizaciones: subir versión en `style.css` y `GTP_VERSION`, `php -l`, zip en `dist/` (en `.gitignore`), copia de seguridad, "Reemplazar el actual", purgar caché. Producción solo se actualiza con aprobación del cliente. El servidor nunca se edita a mano.
9. Documentación en el repo: `CONTEXTO.md`, `INSTALACION.md`, `GUIA-DESARROLLADOR.md`.

## 7. Riesgos

| Riesgo | Impacto | Mitigación |
|---|---|---|
| Fuentes Aro y NB International son propietarias | Legal / coste | No empaquetarlas sin licencia; fábrica con fuente libre equivalente y fuente propia subida solo si se acredita licencia |
| Imágenes, nombres de artistas y celebridades son de un tercero | Legal (derechos de imagen, marca) | Usar material de muestra propio; datos reales solo con autorización. Los nombres de celebridades implican derecho de imagen; dejarlos editables y vacíos si no hay permiso |
| Réplica de la marca de otra empresa | Reputacional | Confirmar que es plantilla/demo o que el cliente es el titular; no publicar con su marca sin permiso |
| Dos identidades (gangatattoo vs SpicyAds) | Incoherencia visual | Decidir una por sitio; la otra solo en créditos |
| Banner de cookies y RGPD (España/UE) | Sanción | Consentimiento previo a analítica y píxeles; páginas de privacidad y términos reales; el formulario indica finalidad y casilla de aceptación |
| 29 artistas con filtro en JS | Rendimiento/SEO | Salida HTML completa en servidor, el JS solo filtra; imágenes `lazy` y WebP; hero con `fetchpriority` |
| Hero con vídeo | LCP lento | Póster WebP, vídeo `preload=none` en móvil, opción solo imagen |
| Correo del formulario no llega | Pérdida de reservas | Destinatario real + respaldo a `admin_email`, WP Mail SMTP, registro de cPanel; guardar también la reserva como CPT privado `gtp_reserva` |
| Spam en el formulario | Límite de correos | Honeypot + nonce + límite por IP con transient; reCAPTCHA/Turnstile solo si hace falta |
| Teléfono con prefijo internacional | Datos malos | Select de prefijo cerrado y validación servidor de formato E.164 |
| Caché sirviendo nonce caducado | Formulario falla | `DONOTCACHEPAGE` en portada o nonce cargado por JS |
| Datos demo duplicados o que no aparecen | Sección vacía | Creación en `admin_init` con opción-bandera; meta `_gtp_demo` |
| Cambio de menú no se refleja | Confusión | Documentar que un menú en Apariencia > Menús reemplaza al de Ajustes |
| ACF cambia sus términos o se desactiva | Pérdida de edición | Valores de fábrica y claves estables; datos en post meta estándar |
| Pantalla blanca tras subir zip | Caída | `php -l` previo, zip anterior guardado, renombrar carpeta en File Manager |
| Páginas de estilo y artista (enlaces de la home) no existen en la réplica | Enlaces rotos | Fase 1: anclas y filtro dentro de la home; fase 2: `single-gtp_artista` y `page-estilo.php` |

## 8. Decisiones abiertas (no bloquean)

1. Identidad visual de la réplica: tokens de gangatattoo, SpicyAds o híbrido.
2. Alcance: solo home (fase 1) o también artista/estilo/estudio/contacto (fase 2).
3. Hosting real: PHP, límite de correos por hora, LiteSpeed sí/no.
4. Prefijo definitivo del tema (`gtp` propuesto).
5. Permisos de uso de imágenes, nombres y fuentes.
