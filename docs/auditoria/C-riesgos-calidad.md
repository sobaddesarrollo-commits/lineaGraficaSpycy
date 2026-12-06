# Auditoría C: riesgos y calidad de la réplica WordPress de gangatattoo.com

Fecha: 2026-12-06. Alcance: home `https://gangatattoo.com/` (Astro + Vercel). Fuentes: espejo local `referencia/gangatattoo-mirror` (HTML, CSS, JS; **las imágenes no están en el espejo**, solo `logoES.png`), `curl` y Playwright (Chrome 158, mobile 390x844 y desktop 1366x768, sin throttling de red, desde un entorno cloud). Esto no es asesoría legal: las secciones legales deben validarse con un abogado en España (el estudio está en Murcia).

Leyenda: **A** = Alto (bloquea publicación), **M** = Medio, **B** = Bajo.

---

## 1. Riesgo legal y ético de la réplica

### 1.1 Hallazgos

| # | Prio | Elemento | Riesgo | Evidencia |
|---|------|----------|--------|-----------|
| L1 | A | Fotos de celebridades (Lebron James, Post Malone, Arcángel, Vinicius, Peso Pluma, Lil Uzi, Lonzo Ball, Kai Cenat): 8 fondos `*-bg.webp` + 8 miniaturas `*-carousel.webp` | Derechos de imagen (LO 1/1982 en España; "right of publicity" en EE. UU.), derechos de autor del fotógrafo y falsa asociación comercial/endorsement. Usarlas sin licencia y sin autorización de cada persona es el riesgo mayor del proyecto. | `index.html` sección "celeb-*", rutas CDN `.../Celebrities/...` |
| L2 | A | Fotos de trabajos y retratos de 29 artistas (`profile-picture`, `gallery-image-*`, carruseles `carousel-1..4`, `hero-*`) alojadas en `lanzadera-digital.b-cdn.net` bajo `gangatattoolosangeles.com` | Propiedad de terceros (agencia/estudio de LA y/o de los tatuadores). Copiar o hotlinkear = infracción de copyright y consume su ancho de banda. Además aparecen personas identificables (consentimiento de imagen y datos personales). | 236 imágenes WebP, 29 únicas por tipo; CDN BunnyCDN ajeno |
| L3 | A | Hotlinking directo al CDN de terceros | Si el cliente pega URLs del CDN en WordPress, el sitio depende de un tercero (que puede bloquear o retirar) y evidencia el uso no autorizado. | `grep` en HTML: 238 refs a `lanzadera-digital.b-cdn.net` |
| L4 | A | Textos (title, description, H2 "Maestros en diferentes estilos", "Conoce a nuestros artistas", claims "Los Mejores Artistas de Realismo en España", copy del formulario y CTA) | Copyright de textos y duplicado SEO (contenido duplicado penaliza). Los claims superlativos exigen prueba (publicidad comparativa/engañosa, Ley de Competencia Desleal). | `<title>`, `<meta description>` |
| L5 | A | Marca "Ganga Tattoo", logo `logoES.png`, `@gangatattoospain`, teléfono +34 667 88 31 20, dirección Murcia, "Ganga Academy" | Marca registrada de un tercero; usarla suplanta al estudio real. El cliente solo puede usar su propia marca. | Header, footer, `tel:` |
| L6 | M | Tipografías Aro (Normal, Condensed, Wide, Extended) y NB International Pro CG (Light, Regular, Medium, Bold) | Fuentes comerciales/propietarias, requieren licencia (web). No copiar los `.woff2` del espejo. | 8 `.woff2` en `/aro/` y `/nb/` |
| L7 | M | Nombres de artistas en el `<select>` y H3 | Son personas reales y marcas personales; usarlos implica ser el mismo equipo. | 29 nombres |
| L8 | M | CSS compilado Tailwind (104 KB) y JS | El código compilado de Astro del tercero se considera obra; Tailwind (MIT) sí es libre, pero no reutilizar el bundle ni el JS de atribución/lead. | `css/_artistOnboarding_...css`, `js/*.js` |
| L9 | B | Créditos "Desarrollado por Loïck Stark" | No replicar. | Footer |
| L10 | B | Política de privacidad y términos | Copiarlos tal cual es copyright y además sería inexacto para otro responsable. Redactar los propios. | `/politica-de-privacidad/` (7 KB de texto) |

### 1.2 Qué es seguro replicar y qué debe ser propio

| Categoría | Seguro replicar (idea/estructura) | Debe ser contenido propio |
|-----------|-----------------------------------|---------------------------|
| Estructura | Orden de secciones: hero con slider, bloque de estilos (carrusel), artistas (rejilla/avatares), celebridades/prueba social, formulario de reserva, contacto/footer | Textos, titulares y microcopy |
| Layout/UX | Header fijo con logo + CTA "Reserva", menú móvil, carrusel de estilos con flechas, grid de artistas con ficha, formulario corto sticky con indicador "plazas restantes", banner de cookies | Paleta (el original usa `#181818`, `#ffdbbf`, `#3d2219`: elegir la propia o variar claramente) |
| Patrones | Formulario con campos nombre/email/teléfono/idea/estilo/artista, filtros por estilo, CTA repetido | Fotografías, retratos, galerías, logo, marca |
| Tipografía | Jerarquía y escala | Fuentes con licencia propia o libres (p. ej. Google Fonts autoalojadas) |
| Prueba social | El patrón "clientes famosos" **solo** si el cliente los ha tatuado y tiene permiso escrito | Imágenes y nombres de famosos: propios y autorizados, o sustituir por reseñas reales/Google/Instagram con permiso |
| SEO | Slugs semánticos (`/artistas/{nombre}/`, `/estilos-tattoo`), sitemap | Metadatos, schema y textos |

### 1.3 Checklist para el cliente (cerrar antes de producción)

| Prio | Ítem | Hecho |
|------|------|-------|
| A | Confirmar que es el titular del negocio (o autorizado por Ganga Tattoo) si usa nombre/marca; si no, usar marca propia | [ ] |
| A | Reemplazar TODAS las imágenes del espejo por fotos propias (trabajos, estudio, artistas) con cesión de derechos firmada por fotógrafo y tatuador | [ ] |
| A | Autorización escrita de imagen del cliente tatuado para cada foto de trabajo (rostros, tatuajes identificables) | [ ] |
| A | Eliminar bloque de celebridades o sustituir por clientes propios con consentimiento y licencia de la foto (contrato con fecha, ámbito, plazo, medios, territorio) | [ ] |
| A | Redactar textos originales (no parafrasear de forma cercana) y evitar superlativos no demostrables | [ ] |
| A | Política de privacidad, aviso legal (LSSI-CE: identificación, NIF, domicilio) y política de cookies propias | [ ] |
| M | Licencia web de tipografías o usar fuentes libres | [ ] |
| M | Registro de marca/logo propio (OEPM) o búsqueda de anterioridades | [ ] |
| M | Verificar normativa sanitaria local de tatuaje (registro del establecimiento, información de riesgos a menores) si se mencionan servicios | [ ] |
| B | Quitar créditos y menciones al desarrollador original | [ ] |
| B | Conservar un registro de licencias (hoja con origen, autor, licencia, fecha, enlace) | [ ] |

---

## 2. SEO técnico y rendimiento del original

### 2.1 Mediciones (Playwright + curl, 2026-12-06)

| Métrica | Mobile 390x844 | Desktop 1366x768 | Comentario |
|---------|----------------|------------------|------------|
| HTML transferido (br) | 26,5 KB (243 KB sin comprimir) | igual | Bien comprimido. TTFB ~0,46 s (curl), respuesta en 120 ms en navegador |
| Requests en carga inicial (networkidle) | 69 | 72 | Excesivo para una home |
| Peso en carga inicial | **~10,5 MB** | **~10,7 MB** | Imágenes 10,1 MB (49 img), JS 95 KB, CSS 15 KB, fuentes 276 KB |
| Peso tras hacer scroll completo | **~19,9 MB** (114 req) | **~20,1 MB** (117 req) | El lazy-load carga el resto al bajar |
| FCP | ~416 ms | n/a | Texto rápido |
| LCP (aprox., sin throttling) | ~524 ms, elemento `index-hero.webp` (~328 KB) | similar | Medido en red de datacenter: con 4G real esperar 2-4 s por hero 328 KB + 636 KB `hero-3` |
| CLS | 0 | 0 | Bueno |
| DOM | 1.241 nodos | | Aceptable |
| Imágenes en el DOM | 236 (155 con `loading=lazy`) | | 29 únicas por tipo; mucha repetición |
| Imágenes sin atributo `alt` | 31 | | Ver sección 3 |
| Mayor imagen | `AndreaArroniz/profile-picture.webp` **1,45 MB** | | Más: `hero-3` 636 KB, `color-blur` 504 KB, `lil-uzi-bg` 411 KB |
| Fuentes | 8 `.woff2` autoalojadas (276 KB), precargadas con `preload` | | Correcto el preload, pero 8 variantes son muchas |
| Caché HTML | `max-age=0, must-revalidate` (Vercel, `x-vercel-cache: HIT`) | | Normal en Vercel |
| Caché imágenes CDN | `max-age=2592000` (30 días) | | Bien |
| Caché fuentes | `max-age=14400` (4 h) | | Mejorable (debería ser 1 año inmutable) |

Notas: los tamaños de imágenes del CDN no aparecen en `transferSize` (sin `Timing-Allow-Origin`), se midieron con `request.sizes()`. Las fotos de artistas pesan hasta 1,45 MB: la home ya es un riesgo de LCP en 4G aunque en mi medición no se note.

### 2.2 SEO on-page del original

| Elemento | Estado | Prio al replicar |
|----------|--------|------------------|
| `<title>` | "Ganga Tattoo España \| Los Mejores Artistas de Realismo en España" (66 car., algo largo) | M: 50-60 car. y propio |
| Meta description | Presente (~190 car., se corta ~155) | M |
| Canonical | Presente (`https://gangatattoo.com/`) | A: autorreferenciado en WP |
| H1 | Existe pero **oculto** (`text-transparent absolute -z-1000`): "Ganga Tattoo España" | A: usar H1 visible y descriptivo (riesgo de "texto oculto") |
| Jerarquía | 1 H1, 2 H2, 57 H3 (estilos y artistas) | M: más H2 con keywords |
| hreflang es/en | **No hay** (0 ocurrencias; `/en/` devuelve 404). El `<html lang="es">` es correcto. El HTML menciona una región "la" (Los Ángeles) en el JS del formulario, pero no hay versión inglesa en este dominio | A si el cliente quiere EN: usar WPML/Polylang con `hreflang` es-ES/en y x-default |
| Open Graph / Twitter Card | **Ausentes** (0 `og:`/`twitter:`) | A: añadir `og:title/description/image` (imagen propia 1200x630) |
| Schema (JSON-LD) | **Ausente** | A: `TattooParlor`/`LocalBusiness` (NAP, horario, geo), `Person` por artista, `FAQPage` si hay FAQ, `BreadcrumbList` |
| robots.txt | `User-agent: *` / `Allow: /` + Sitemap | B |
| Sitemap | `sitemap-index.xml` → `sitemap-0.xml` con 50 URLs (artistas, estilos) | B: Yoast/RankMath lo generan |
| Imágenes `alt` | Parcial (ver 3) | A |
| Enlaces | Footer a `/politica-de-privacidad` y `/terminos-y-condiciones` (redirigen 308 a la versión con barra final) | B: evitar redirecciones en enlaces internos |
| Favicon | `favicon-light/dark.ico` por esquema de color | B |
| Analítica | Plausible (`pa-bAaT2aL5_BaH3g7kL_PxE.js`, `async`), Microsoft Clarity (`wnu8i7ydjt`, cookies `_clck`, `_clsk`), atribución propia en `localStorage` (`ganga_ft`, `ganga_lt`, `ganga_clicks`, `submissionId`), lectura de `_fbc/_fbp` | Ver sección 4 |

### 2.3 Objetivos para el WordPress

| Métrica | Objetivo | Cómo |
|---------|----------|------|
| LCP | ≤ 2,5 s p75 móvil (meta interna ≤ 2,0 s) | Hero ≤ 150 KB, `fetchpriority="high"` + `preload` del hero, sin lazy en hero, CDN/caché |
| INP | ≤ 200 ms | JS mínimo, carruseles ligeros (CSS scroll-snap + 1 script pequeño), diferir terceros |
| CLS | ≤ 0,1 (original: 0) | `width/height` en todas las imágenes, `aspect-ratio`, reservar espacio del banner |
| Peso inicial (above-the-fold) | ≤ 1,5 MB móvil; página completa ≤ 4 MB (original 20 MB) | Ver imágenes |
| Requests iniciales | ≤ 40 | Combinar CSS, sprites SVG, sin plugins innecesarios |
| TTFB | ≤ 600 ms | Hosting con caché de página (LiteSpeed/WP Rocket/Cloudflare APO), PHP 8.2+ |
| Imágenes | WebP (AVIF opcional) con `srcset`/`sizes`; miniaturas de artista ≤ 60 KB (400 px), galería ≤ 150 KB, hero ≤ 150 KB (1600 px) | Imagify/ShortPixel/EWWW, tamaños de miniatura definidos en el tema |
| Lazy-load | Nativo (`loading="lazy"`, `decoding="async"`) salvo la imagen LCP | WP lo hace por defecto; verificar que no aplica al hero |
| Fuentes | ≤ 3 archivos WOFF2, autoalojadas, `font-display: swap`, `preload` solo de las críticas, subset latin; `Cache-Control: immutable 1 año` | Fuentes libres (Inter, Archivo, etc.) o con licencia |
| JS/CSS | JS total ≤ 100 KB; CSS crítico en línea; sin jQuery si no es necesario | Tema a medida o bloque FSE ligero |
| Terceros | Cargar analítica solo tras consentimiento; `async/defer` | Ver sección 4 |
| Puntuación | Lighthouse móvil ≥ 90 Performance, ≥ 95 Accesibilidad, ≥ 95 SEO y Buenas prácticas | Medir en CI/PageSpeed |

---

## 3. Accesibilidad WCAG 2.1 AA de la estructura original

Contrastes calculados (relación WCAG; umbral AA: 4,5:1 texto normal, 3:1 texto grande y componentes UI):

| # | Prio | Criterio WCAG | Hallazgo | Medición / Evidencia | Corrección en la réplica |
|---|------|---------------|----------|----------------------|--------------------------|
| W1 | A | 1.3.1, 3.3.2, 4.1.2 Etiquetas | El formulario **no usa `<label>`**: los títulos son `<p>` y los 7 campos (x2 formularios) tienen 0 labels asociadas. El `placeholder` hace de ayuda. | Playwright: `name:0, email:0, phone:0, tattooIdea:0, style:0, artist:0` | `<label for>` visibles, `autocomplete` (name, email, tel), texto de error con `aria-describedby` |
| W2 | A | 1.4.3 Contraste | Placeholder `brown/20` sobre `fair`: **1,45:1**; "(opcional)" `brown/40`: **2,24:1**; texto auxiliar `brown/50`: **2,85:1**; etiqueta "obligatorio" 10 px `brown/60`: **3,67:1** | Cálculo con `#3d2219`/`#ffdbbf` | Texto ≥ 4,5:1 (usar `#3d2219` sólido), no usar opacidad |
| W3 | A | 1.4.3 / 1.4.11 | Nombres de celebridades inactivos `offWhite/30` sobre `#181818`: **2,53:1**; puntos del slider `white/40`: **3,8:1** (OK UI 3:1); borde de input `brown/20`: **1,45:1** (falla 1.4.11, mínimo 3:1) | Cálculo | Bordes ≥ 3:1, estados inactivos ≥ 4,5:1 |
| W4 | A | 1.1.1 Texto alternativo | 31 imágenes sin `alt`, p. ej. el logo (`<img class="w-28" src="imgs/logoES.png"/>` ×2). Las demás repiten el nombre (`alt="Aaron Doble A"`) o "Realismo Blanco y Negro 1": poco descriptivo. | Playwright `noalt:31` | `alt` descriptivo ("Retrato en blanco y negro de un león, por Aaron"), `alt=""` si decorativa |
| W5 | A | 2.1.1 Teclado / 4.1.2 | Los "celeb-name" son `<h3 class="cursor-pointer">` con comportamiento de botón (sin `role`, `tabindex` ni `button`); miniaturas `celeb-thumb` `<img>` clicables. No hay `tabindex` en todo el HTML. | `grep tabindex = 0`; `role= 0` | Usar `<button>` con `aria-pressed`; foco visible |
| W6 | A | 2.4.7 Foco visible | 3 usos de `outline-none` en el HTML; los inputs usan `focus:ring` (OK) pero botones del carrusel/menú no tienen estilo de foco explícito | `outline-none: 3` | `:focus-visible` con contorno ≥ 3:1 |
| W7 | A | 2.2.2 Pausa, detener, ocultar | Carruseles con `setInterval` (5 s y 10 s) en el hero/artistas sin botón de pausa. Animación `swipe-hint` y sin `prefers-reduced-motion` (0 resultados). | `index.html` | Botón pausa/play, respetar `prefers-reduced-motion`, sin autoplay si el usuario lo reduce |
| W8 | M | 4.1.2 Carruseles | Hay `aria-label` en flechas ("Previous image/Next image": 10 de cada) y puntos ("Slide 1..3"), pero en inglés dentro de página `lang="es"`; sin `role="region"` + `aria-roledescription="carrusel"`, sin `aria-live` al cambiar de slide (solo hay 2 `aria-live` en errores de teléfono) | 30 atributos `aria-` | Etiquetas en español, patrón WAI-ARIA Carousel |
| W9 | M | 1.3.1 Landmarks / 2.4.1 | Hay `<nav>`, `<header>`, `<footer>`, pero **0 `<main>`**; no hay enlace "Saltar al contenido" | `main: 0` | `<main id>` + skip link |
| W10 | M | 1.3.1 Encabezados | H1 oculto, 57 H3 sin H2 intermedios por artista; orden correcto pero ruidoso | | H2 por sección, H3 por artista |
| W11 | M | 1.4.4 / 1.4.10 Reflow | Textos de 10 px (`text-[10px]`) en nombres de artistas y etiquetas; todo en mayúsculas (`uppercase`) y `tracking` (dificulta lectura) | | Mínimo 14-16 px, mayúsculas solo para títulos cortos |
| W12 | M | 3.3.1 / 3.3.3 Errores | Validación de teléfono con `aria-live="polite"` (bien); no hay mensajes de error para el resto; botón "Reservar" `disabled` hasta completar (el usuario no sabe por qué) | `disabled=""` en el botón | No deshabilitar; mostrar errores en línea con `role="alert"` |
| W13 | M | 2.5.5 (AAA)/2.5.8 | Tamaño objetivo: puntos del slider `size-1` (4 px) | | ≥ 24x24 px (AA 2.2) / 44 px recomendado |
| W14 | B | 2.4.2 / 3.1.1 | `lang="es"` correcto; título descriptivo | | Mantener |
| W15 | B | 1.4.13 / 2.1.4 | Tooltips `styles-tooltip` al hover (`data-styles-tooltip`) no accesibles por teclado | CSS | También en `:focus` |

---

## 4. Privacidad, cookies y formulario de leads (RGPD/LOPDGDD)

### 4.1 Hallazgos del original

| # | Prio | Hallazgo | Evidencia | Riesgo |
|---|------|----------|-----------|--------|
| P1 | A | **Banner de cookies cosmético**: "Aceptar/Rechazar" solo guarda la cookie `cookies_accepted=true/false`; **Clarity y Plausible se cargan antes del consentimiento** y se setean `_clck`/`_clsk` al cargar. | Playwright: cookies `_clck`, `_clsk` presentes con banner aún visible; `<script>` Clarity en `<head>` | Incumple art. 22.2 LSSI y RGPD/ePrivacy (consentimiento previo); sanciones AEPD |
| P2 | A | Banner sin botón "Configurar", sin granularidad por finalidad, sin enlace a la política de cookies; "Aceptar/Rechazar" con jerarquía visual distinta (Aceptar relleno, Rechazar contorno) | `#cookie-banner` | Guía AEPD de cookies: igual prominencia y configuración |
| P3 | A | Formulario sin casilla de consentimiento/aviso visible de tratamiento (el JS maneja `sms-consent` y `sms-marketing-consent`, pero el HTML descargado no muestra los checkboxes en la home); sin enlace a política de privacidad junto al botón | `0 checkbox`, `0 "privacy"` en el formulario | Falta de información art. 13 RGPD y de base legal |
| P4 | A | Datos de **atribución y seguimiento guardados en `localStorage` sin consentimiento** (UTM, gclid, fbclid, user agent, `_fbc/_fbp`, `submissionId` UUID persistente) y enviados con el lead | `Attribution.js`: `ganga_ft/lt/clicks/session`; `leadData`: `fbc`, `fbp`, `user_agent` | Almacenamiento no esencial exige consentimiento (art. 22 LSSI) |
| P5 | A | Transferencia a procesadores: webhooks de **Make.com** (`hook.eu2.make.com`, 2 URLs fijas en el HTML + 1 de "enrutado" que decide `ghl`/`make`) y GoHighLevel (US) con foto de referencia | `index.html` y `Attribution` JS | Exige contrato de encargado (art. 28) y cláusulas contractuales tipo si hay transferencia fuera de EEE; webhook público sin firma |
| P6 | M | Política de privacidad original: menciona RGPD pero lista datos que el formulario no recoge (fecha de nacimiento, pago, género) y no cita Clarity/Plausible/Make/GHL ni plazos de conservación ni DPO/ejercicio de derechos concreto (solo 1 mención de "responsable") | `priv.html` (7 KB) | No usar como plantilla |
| P7 | M | Teléfono con mensajes SMS/marketing: el JS guarda `consent_text_version` y fecha (buena práctica), pero el texto no se ve en la home | `leadUpload` | Replicar la **idea** de registrar versión y fecha del consentimiento |
| P8 | B | Datos de menores: tatuaje exige mayoría de edad/consentimiento parental según normativa autonómica | | Añadir confirmación de edad |

### 4.2 Requisitos para el WordPress

| Prio | Requisito | Implementación |
|------|-----------|----------------|
| A | CMP conforme (aceptar/rechazar/configurar con igual prominencia; sin scripts no esenciales antes del consentimiento; recordar 6-12 meses; revocable desde el pie "Cookies") | Complianz, CookieYes o Real Cookie Banner con bloqueo de scripts, sin `localStorage` de atribución antes del "sí" |
| A | Analítica sin cookies preferente (Plausible/Matomo sin cookies) o con consentimiento; **no cargar Clarity ni Meta Pixel sin consentimiento** | Plausible self-host o consent mode |
| A | Capa informativa en el formulario (art. 13): responsable (razón social, NIF, domicilio), finalidad (gestionar la cita), base (consentimiento/medidas precontractuales), destinatarios (hosting, CRM), conservación, derechos, enlace a política | Texto en 2 capas bajo el botón |
| A | Casilla **separada y sin premarcar** para comunicaciones comerciales/SMS/WhatsApp; guardar texto, versión, fecha, IP y URL del consentimiento | Campo oculto de versión + log |
| A | Contrato de encargado de tratamiento con el CRM/automatización y hosting; si Make/GHL (EE. UU.), cláusulas tipo/DPF | Registro de actividades de tratamiento (art. 30) |
| A | Política de privacidad, aviso legal y de cookies propias; ejercicio de derechos (email dedicado) | Redactar con asesor |
| M | Retención definida (p. ej. leads sin cita: 12 meses) y borrado automático | Cron/plugin |
| M | Verificación de edad (≥ 18) y aviso sobre fotos de referencia (no subir terceros identificables) | Checkbox |
| B | Evitar IDs persistentes en el navegador salvo necesidad técnica | |

### 4.3 Seguridad del formulario

| Prio | Control | Detalle |
|------|---------|---------|
| A | Webhook secreto nunca en cliente | El original expone las URLs de Make en el HTML (cualquiera puede enviar spam o leer). En WP: envío por **endpoint PHP/REST** con nonce y secreto en servidor; el webhook solo desde el backend |
| A | Anti-spam | Honeypot + tiempo mínimo de envío + reCAPTCHA v3/hCaptcha/Turnstile (esto último cargarlo solo con consentimiento o usar alternativa sin cookies como Turnstile/Friendly Captcha) + rate limit por IP |
| A | Validación y sanitización servidor | `sanitize_text_field`, `is_email`, validar teléfono E.164, longitud máxima; escapar en salida (`esc_html`) |
| A | CSRF | `wp_nonce` en cada envío |
| A | Subida de archivos (foto de referencia) | Lista blanca (jpg/png/webp), tamaño ≤ 5 MB, renombrar, almacenar fuera de la web o con acceso restringido, escaneo, no ejecutar PHP en `uploads` |
| M | HTTPS + cabeceras | HSTS, `X-Content-Type-Options`, `Referrer-Policy`, CSP razonable; sin exponer versión de WP |
| M | Notificación y almacenamiento | Email por SMTP autenticado (SPF/DKIM/DMARC); leads en BD con acceso restringido; copias cifradas |
| M | Logs y auditoría | Registro de consentimiento sin PII innecesaria; alerta de fallos |
| B | Protección de login | 2FA, limitar intentos, usuario no "admin" |

---

## 5. Lista de verificación de QA para aceptar el tema

Aceptar solo si todos los **A** pasan.

| Prio | Área | Criterio de aceptación | Cómo comprobar |
|------|------|------------------------|----------------|
| A | Legal | 0 imágenes/texto/logo/fuentes del original; hoja de licencias completa | Revisión visual + `grep` de `lanzadera-digital`, `b-cdn.net`, `Aro-`, `NBInternational` en el tema (debe dar 0) |
| A | Legal | Sin nombres ni fotos de celebridades sin contrato | Revisión manual |
| A | Rendimiento | PageSpeed móvil ≥ 90; LCP ≤ 2,5 s, CLS ≤ 0,1, INP ≤ 200 ms | PageSpeed Insights / Lighthouse / WebPageTest 4G |
| A | Rendimiento | Peso inicial ≤ 1,5 MB y ≤ 40 requests; ninguna imagen > 200 KB en home; hero con `fetchpriority=high` y sin lazy | DevTools Network, Playwright |
| A | Imágenes | WebP/AVIF con `srcset`, `width`/`height`, `alt` en el 100 % | Script de auditoría |
| A | Accesibilidad | 0 errores críticos en axe/WAVE; formulario con `<label>`; contraste ≥ 4,5:1 (3:1 UI); foco visible; recorrido completo solo con teclado | axe DevTools, Lighthouse, prueba manual Tab/Enter/Esc |
| A | Accesibilidad | Carruseles: pausa, flechas en español, `prefers-reduced-motion`, operables con teclado | Prueba manual + lector de pantalla (NVDA/VoiceOver) |
| A | Privacidad | Antes de aceptar: 0 cookies no esenciales, 0 peticiones a Clarity/Meta/GA; después de rechazar igual | DevTools Application/Network, Playwright |
| A | Privacidad | Casillas de consentimiento no premarcadas; textos informativos y enlace a política | Revisión manual |
| A | Formularios | Envío funcional con nonce, validación servidor, honeypot/captcha, límite de subida; email de confirmación recibido; lead registrado | Prueba E2E con casos válidos/inválidos/spam |
| A | Seguridad | Sin secretos en el HTML/JS; HTTPS; cabeceras de seguridad; plugins actualizados; sin errores PHP visibles | Security Headers, WPScan |
| A | SEO | Un H1 visible; `title` y `description` propios; canonical; OG; JSON-LD válido (`TattooParlor`); sitemap y robots correctos; sin `noindex` en producción | Rich Results Test, Search Console, Screaming Frog |
| A | Responsive | Sin scroll horizontal ni solapes en 360, 390, 768, 1024, 1440 px; banner no tapa el CTA | Playwright/BrowserStack |
| M | SEO | `hreflang` es-ES/en/x-default correcto y recíproco si hay inglés | Validador hreflang |
| M | Funcional | Menú móvil, carrusel de estilos, filtros, CTA "Reservar" que abre/lleva al formulario, enlace `tel:` y mapa | Prueba manual |
| M | Compatibilidad | Chrome, Safari iOS, Firefox, Edge (últimas 2 versiones) | Pruebas cruzadas |
| M | Tema/Mantenibilidad | Child theme o tema propio, sin dependencias abandonadas; bloques editables por cliente; sin page builder pesado | Revisión de código |
| M | Backups y actualizaciones | Copias automáticas, entorno staging, plan de actualizaciones | Verificar en hosting |
| B | Analítica | Eventos de conversión (envío de lead, clic en teléfono) configurados con consentimiento | Prueba en tiempo real |
| B | Páginas de error | 404 personalizada, redirecciones 301 correctas, sin enlaces rotos | Screaming Frog |
| B | Documentación | Guía de edición para el cliente, credenciales entregadas de forma segura | Entrega final |

---

## 6. Resumen priorizado

| Prio | Qué | Dónde |
|------|-----|-------|
| A | Imágenes, celebridades, marca, textos y fuentes del original no se pueden reutilizar; todo contenido debe ser propio y licenciado | 1 |
| A | Original pesa ~10 MB en carga inicial (~20 MB al hacer scroll), 69-72 requests; imágenes de hasta 1,45 MB | 2 |
| A | Sin schema, sin OG, sin hreflang (no existe versión inglesa), H1 oculto | 2 |
| A | Formulario sin labels, bajo contraste (1,45-3,67:1), carruseles autoplay sin pausa, controles no accesibles por teclado | 3 |
| A | Clarity y analítica se cargan antes del consentimiento; banner cosmético; webhooks de Make expuestos; datos de seguimiento sin consentimiento | 4 |
| M | Fuentes con licencia, política de privacidad inexacta, retención, validaciones de subida | 1, 4 |
| B | Detalles de enlaces, tooltips, créditos | 1, 3 |
