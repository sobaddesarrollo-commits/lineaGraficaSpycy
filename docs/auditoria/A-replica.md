# Auditoría A: réplica de la home de gangatattoo.com

Fecha: 2026-12-06. Capturas full-page (DPR 1): `referencia/capturas/home-390.png`, `home-768.png`, `home-1440.png`.
Stack origen: Astro + Tailwind v4 (tokens `@theme`) + JS vanilla. Analítica: Plausible y Clarity. Formularios: webhooks Make.

## 1. Calidad del clon (goclone)

| Elemento | Estado | Detalle |
|---|---|---|
| HTML | OK (231 KB) | Título, estructura y textos completos. Usa `imgs/...` relativas que **no existen** en local. |
| CSS | OK | 1 archivo Tailwind (104 KB) con todos los tokens. Hay CSS inline en `<style>` (keyframes `swipe-hint-fade`, `swipe-gesture`). |
| Imágenes | **Falta casi todo** | Solo `imgs/logoES.png`. Faltan 100 .webp del CDN (sección 4) y los favicons. |
| Fuentes | **Faltan** | El CSS apunta a `/aro/*.woff2` y `/nb/*.woff2`; no se descargaron. |
| JS | **Incompleto** | Están Artists (carrusel, filtros, "ver más"), Attribution (UTM), LeadForm (45 B) y Plausible. Faltan `leadUpload.*.js` y `phoneField.*.js` (importados), así que no hay envío ni validación de teléfono. Faltan el script del hero (`hero-dots`, `setInterval` 5 s), el menú móvil, el popup del formulario y el banner de cookies, que son inline en el HTML. |
| Vídeos | Ninguno | No hay `<video>`. |
| Webhooks | Presentes, **no reutilizar** | 2 URLs `hook.eu2.make.com` (inline y popup) pertenecen al cliente original. |
| Resto | Clarity y Plausible | No replicar; sustituir por analítica propia. |

Conclusión: sirve como referencia de maquetación y textos. No es ejecutable sin descargar assets y reescribir el JS.

## 2. Inventario de secciones (orden real)

| # | Sección | Contenido | CTA / enlaces | Repetible |
|---|---|---|---|---|
| 0 | Header fijo (`#main-header`) | Logo, nav: Artistas, Estilos, Estudio, Contacto, Academy (externo). Menú móvil `#mobile-menu`. | "Reserva tu cita" (abre popup de lead) | Ítems de menú |
| 1 | Hero (90vh móvil / 100vh desktop) | H1 "Ganga Tattoo España". 3 imágenes (`index-hero`, `hero-2`, `hero-3`) en rotación con `#hero-dots`. | Reserva tu cita | Diapositivas del hero (ilimitadas) |
| 2 | Estilos: "Maestros en diferentes estilos" | Intro + CTA "Elige el tuyo" a `/estilos-tattoo`. Tarjetas de estilo con carrusel de 4 fotos, título, descripción, 5 avatares de artistas. Hint "Toca para explorar" y gesto de swipe en móvil. | Cada tarjeta enlaza a su página de estilo | **Estilos** (10 hoy: Realismo B/N, Microrealismo B/N, Blackwork, Microrealismo Color, Realismo Color, Línea fina, Neotradicional, Anime, Mandalas, Puntillismo). Fotos por estilo (4). Avatares por estilo. |
| 3 | Artistas: "Conoce a nuestros artistas" | Texto "+20 tatuadores". Botón Filtrar (panel con búsqueda por nombre y multiselección de estilo), Limpiar. Grid `#artists-grid` con tarjeta: carrusel de 4 imágenes, nombre, estilo, "Descubre su trabajo". La mitad se oculta y "Ver más artistas" la muestra. Estado vacío "No hemos encontrado ningún artista". | `/artistas/{slug}`, `/tatuadores-españa-ganga` | **Artistas** (28 hoy; CPT). Imágenes por artista, estilos (taxonomía). |
| 4 | Celebridades: "Elegidos por celebridades globales" | Fondo desenfocado cambiante (`*-bg`), carrusel con foto y nombre (8: Lebron James, Post Malone, Arcángel, Vinicius, Peso Pluma, Lil Uzi, Lonzo Ball, Kai Cenat). Rotación automática (`setInterval` 10 s). | Sin enlace | **Celebridades** (ilimitadas; foto de fondo, foto carrusel, nombre). |
| 5 | Formulario de leads (inline) | "Reserva ahora / Agradécenos después". Campos: nombre\*, email\*, teléfono\* (intl-tel ES), idea (texto), estilo (select), artista (select). Botón Reservar con loader. Contador "quedan N" (`lead-form-remaining-*`). | POST a webhook; captura UTM, gclid, fbclid | Opciones de estilo y artista se generan desde los CPT. |
| 6 | Contacto / CTA final | "¿Dudas sobre tu proyecto?", tel `+34 667 88 31 20`, dirección (Murcia) con enlace a Google Maps, Instagram. "No te lo pienses más" + Reserva tu cita. | tel:, maps, instagram | Datos de contacto (Customizer/opciones). |
| 7 | Academy (bloque) | "Ganga Academy: prepara tu futuro como tatuador..." | Enlace externo a gangatattooacademy.com | Opcional; quitar si no aplica. |
| 8 | Footer | Términos y Condiciones, Política de Privacidad, copyright, crédito de desarrollador. | `/terminos-y-condiciones`, `/politica-de-privacidad` | Menú footer |
| 9 | Overlays | Popup del formulario (`#lead-form-popup`, mismo formulario) y banner de cookies (Rechazar/Aceptar). | | |

**Sustituir por contenido propio**: todos los textos de marca, nombres de artistas y celebridades, claims ("los mejores de España", "+20"), teléfono, dirección, Instagram, créditos del desarrollador, URLs de webhooks, descripciones de estilos (Mandalas repite el texto de Anime, error del original), título SEO y todas las fotos. Los nombres de celebridades implican derechos de imagen y de asociación: no reutilizar.

## 3. Tokens de diseño

Tema único oscuro, texto en mayúsculas, fuentes de pago (Aro, NB International Pro CG).

**Colores** (`@theme`)

| Token | Valor | Uso |
|---|---|---|
| coal | `#181818` | Fondo del body y botones oscuros |
| deep | `#000` | Degradados y overlays |
| anthracite | `#3f3f3f` | Superficies secundarias |
| offWhite | `#f0f0f0` | Texto, botón primario (fondo), bordes. Con alfa: /10, /20, /30, /80 |
| grey | `#b6b6b6` | Texto secundario |
| fair | `#ffdbbf` | Fondo de secciones claras (tono piel) |
| brown | `#3d2219` | Texto sobre fair y campos del formulario (borde al 20 %) |
| darkBrown | `#1e130a` | Fondos oscuros cálidos |
| red-500 / green-500 | oklch Tailwind | Estados de error y éxito del formulario |

Uso: bg-coal 19 veces, bg-fair 18, bg-brown 14. El formulario va sobre fondo fair/brown.

**Tipografía**

| Rol | Familia | Tamaño / interlineado | Peso | Notas |
|---|---|---|---|---|
| Body, nav, párrafos | NB International Pro CG | 16/24 (párrafo 16/20, pequeño 12/16, 14/20) | 400 | `letter-spacing 1.12px` (0.07em), `text-transform: uppercase`. Pequeño 0.84px. |
| H2 sección | Aro | 24/21.6 desktop | 400 | `padding-top 80px`; uppercase |
| H3 título de estilo | NB International | 20/20 | 400 | |
| H4 footer | NB International | 14/20 | 400 | |
| Nav (móvil) | NB International | 18/28 | 400 | enlace con fondo offWhite/10, `padding 12 16`, radio 8 |
| Inputs | NB International | 16/24, valor en brown | 400 | Filtro: 14/20, tracking 0.98px |

Familias disponibles: Aro (Normal, Condensed, Wide, Narrow, Extended, y cursivas), NB International Pro CG (Light 300, Regular 400, Book 450, Medium 500, Bold 700, y cursivas, más Mono). Pesos realmente usados en la home: 400 (principal); NB 300/500/700 cargados bajo demanda. `font-display: swap`.
Nota: Aro y NB International son comerciales; el cliente debe licenciar o elegir alternativa.

**Espaciado y forma**

| Token | Valor |
|---|---|
| `--spacing` | 0.25rem (escala Tailwind) |
| Botón primario | `padding 8px 16px`, radio 6px, fondo offWhite, texto coal, borde 1px offWhite |
| Campos formulario | `padding 16px 8px 8px` (etiqueta flotante), radio 6px, borde brown/20, foco `ring-2 brown/30` |
| Enlaces de menú | radio 8px |
| Avatares | 28px móvil / 32px desktop, círculo, borde 2px, solape con `margin-left` negativo y transición |
| Radios disponibles | xs 2, sm 4, md 6, lg 8, xl 12, 2xl 16 px |
| Sombras | Ninguna (`box-shadow: none`); la profundidad viene de degradados negros (`from-black/80 via-black/30 to-transparent`, `to-top black/70`) |
| Hero | `h-[90vh]` móvil, `h-screen` desde md |
| Secciones | Alturas 1440: 900, 990, 2153, 1202, 852 px |

**Breakpoints** (Tailwind v4 por defecto): sm 40rem (640), md 48rem (768, corte principal móvil/desktop), lg 64rem (1024), xl 80rem (1280), 2xl 96rem (1536). También `@media(hover:hover)` para hovers.

**Animaciones y comportamiento**

| Efecto | Detalle |
|---|---|
| Transiciones | opacity 0.3s `cubic-bezier(.4,0,.2,1)` en overlays; avatares: margin/transform/filter 0.3s ease |
| Carrusel de estilo/artista | `scroll-snap` horizontal, `scrollTo` suave. En desktop, al pasar el ratón avanza solo cada 1200 ms con barra de progreso que va y viene; al salir vuelve a 0. En móvil, swipe nativo. |
| Swipe hint | `swipe-hint-fade` y `swipe-gesture` (mano), solo móvil, una vez (`localStorage hasSwipedCarousel`), 3 s |
| "Ver más artistas" | Revela las tarjetas ocultas con fade 0.5s y retardo escalonado de 80 ms |
| Hero | Rotación cada 5 s con puntos |
| Celebridades | Cambio cada 10 s |
| `pulse` | Loader del botón de envío |

## 4. Assets a descargar

**Fuentes** (de `https://gangatattoo.com/`): `/aro/Aro-{Normal,Condensed,Wide,Narrow,Extended}.woff2` (+ `.woff`, + variantes `Italic`); `/nb/NBInternationalProCG-{Light,Regular,Book,Medium,Bold,Mono}.woff2` (+ `.woff`, cursivas). Solo se cargaron en la home: Aro Normal, Condensed, Wide, Extended; NB Light, Regular, Medium, Bold. Licencia comercial, no reutilizables sin permiso.

**Logo y favicons**: `https://gangatattoo.com/logoES.png` (ya local en `imgs/logoES.png`); favicons `https://lanzadera-digital.b-cdn.net/gangatattoolosangeles.com/Utils/favicon-{dark,light}.ico`. Sustituir por la marca del cliente.

**Imágenes** (prefijo `https://lanzadera-digital.b-cdn.net/`, 100 .webp, cabeceras 60-320 KB; los retratos miden 1869x2523 y 2336x3504 px, conviene reescalar al descargar). Todas se sustituyen por fotos propias; descargar solo como referencia de composición.

| Grupo | Ruta | Nº |
|---|---|---|
| Hero | `gangatattoo.com/New/{index-hero,hero-2,hero-3}.webp` | 3 |
| Estilos | `gangatattoo.com/Styles/{Realismo,Microrealismo,Blackwork,Realismo%20color}/carousel-{1..4}.webp`; `Fineline/carousel-{1..3}`; `Neotradicional/carousel-1`; `Anime/carousel-1` | 21 |
| Artistas (28 en el selector; 20 cargadas en la home) | `gangatattoo.com/Artists/{Aaron,AlbertoFernandez,AndreaArroniz,Barcelo,Boga,CarlosSalgado,CristianGanga,Dezda,Elena,EvaLopez,FranFernandez,Galdo,Heco}/{profile-picture,gallery-image-1,gallery-image-3,gallery-image-5}.webp`; `Honart` y `Honey` y `Juanantitos`: `profile-picture.webp` en `gangatattoo.com/Artists/`; sus galerías en `gangatattoolosangeles.com/Artists/{Honart,Juanantitos}/gallery-image-{1,3,5}.webp` | 55 |
| Celebridades | `gangatattoolosangeles.com/New/Celebrities/{lebron,post-malone,arcangel,vinicius,peso-pluma,lil-uzi,lonzo-ball,kai-cenat}-{bg,carousel}.webp` | 16 |
| Decorativa | `gangatattoolosangeles.com/New/Utils/color-blur.webp` | 1 |

Las imágenes de "estilos" y "artistas" que no cargaron al hacer scroll (resto de artistas, 2.º bloque) son lazy; la lista completa por artista sigue el patrón `Artists/{Carpeta}/...`. Para la réplica bastan 3 a 4 artistas de muestra.

## 5. Recomendaciones para el tema WP

1. CPT `artista` (nombre, estilos, 4 imágenes, enlace), CPT `estilo` (título, descripción, 4 fotos, artistas), CPT/repeater `celebridad` (nombre, foto, fondo) y repeater `hero_slides`. Contacto y textos clave en opciones del tema.
2. Componentes JS propios: carrusel scroll-snap con autoavance en hover, filtros por estilo y nombre, rotación del hero y celebridades, popup + formulario con `wp_ajax`/REST (sustituir Make por almacenamiento propio), intl-tel-input o `inputmode=tel`, captura de UTM en cookie.
3. Tokens a variables CSS (`--color-coal`, etc.) y fuentes a `@font-face` locales con alternativas libres si no hay licencia.
4. Accesibilidad: el original usa todo mayúsculas con tracking amplio y texto gris `#b6b6b6` sobre `#181818` (contraste correcto, ~8:1). Añadir `alt` reales y control por teclado en carruseles.
