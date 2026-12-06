# PLAN MAESTRO: réplica editable en WordPress de la home de gangatattoo.com

Fecha: 2026-12-06. Rol: Controlador (D). Base: auditorías A (réplica), B (arquitectura WP), C (riesgos y calidad). Este documento no contiene código del tema.

## 0. Verificación cruzada de los informes

Comprobado con grep/ls contra `referencia/gangatattoo-mirror/index.html` y `spicyads-brand/`.

| Tema | A | B | C | Verificado | Resolución |
|---|---|---|---|---|---|
| Nº de artistas | 28 | 29 | 29 | **29** enlaces únicos `/artistas/{slug}` en el HTML (el `<select>` tiene 2 `name="artist"` = formulario inline y popup). A contó mal. | Usar **29**. Corregir A. |
| Colores del original | Tema oscuro (`#181818`) | "Home clara", `--color-bg #f0f0f0`, `color-scheme: light`, "sin modo oscuro" | Cita `#181818 #ffdbbf #3d2219` | `<body class="bg-coal ... text-offWhite">`; `bg-coal` x20, `bg-fair` x18, `bg-offWhite` x24. El original es **oscuro** con secciones piel/marrón. | **B está equivocado**: invertir `--color-bg`/`--color-ink` y quitar `color-scheme: light`. |
| Paleta | `#181818 #f0f0f0 #ffdbbf #3d2219 #1e130a #b6b6b6 #3f3f3f`; omite rojo y dorado | Añade `#d4163c` (acento) y `#f5b400` | | `#d4163c` y `#f5b400` existen en el espejo (CSS/HTML). B acierta en que son tokens reales. | Tokens = A + `#d4163c` + `#f5b400`. |
| Paleta SpicyAds | | Skin alternativo o solo créditos | Dice que hay que cambiar la paleta del original | `spicyads-brand/tokens/colors.css` usa `#f07422 #e53130 #a5244a #fb8d4a` y neutros cálidos `#0e0a09 #171210`. Nada en común con gangatattoo. | Ver decisión D1. No mezclar paletas en una página. |
| Elementos repetibles | CPT artista/estilo + **repeater** `hero_slides` y `celebridad` | **Sin repeater ni Options Page** (ACF gratis); slots, textarea y CPT; página oculta "Ajustes del Sitio" | | ACF gratis no incluye Repeater ni Options Page. | **Gana B**: regla "hasta ~8 fijos = slots/textarea; más = CPT". Hero: 3 slots numerados. Celebridades: textarea (o 8 slots). |
| Formulario / envío | `wp_ajax`/REST, Make sustituido por almacenamiento propio | `admin-post` + nonce + honeypot + correo + CPT privado `gtp_reserva` | Endpoint PHP/REST propio; **sin webhook de Make en el cliente**; webhook solo desde servidor | Los 2 webhooks `hook.eu2.make.com` (x2 cada uno) son del cliente original y están expuestos. | Endpoint PHP propio, guardado + correo. Make opcional solo servidor-a-servidor con URL en `wp-config`, nunca en HTML. |
| Subida de foto de referencia | Original tiene `leadUpload` | B no la incluye | C la exige con lista blanca | Hueco | Decisión D6: fase 1 sin subida. |
| Cookies / CMP | Banner propio localStorage | Banner propio; Complianz solo "si hace falta" | **CMP conforme** (aceptar/rechazar/configurar, bloqueo previo) | Original: scripts Clarity/Plausible cargan antes del consentimiento (confirmado, 2 refs a clarity, 8 a plausible). | Decisión D4. Por defecto: banner propio con 3 botones de igual peso + analítica sin cookies, o Complianz gratis si se quiere registro. |
| Consentimiento en el formulario | No lo trata | Casilla de aceptación mencionada de pasada | Casillas separadas, capa 1/2, registro de versión/fecha/IP | `sms-consent` solo aparece en JS (2), 0 `type="checkbox"` en el HTML | **Gana C** (requisito A). B debe añadir al `reserva.php`. |
| Contenido de fábrica | "Reemplazar todo" | `defaults.php` con textos, 29 nombres, 8 celebridades, teléfono, dirección y Maps del original | **Prohibido**: nada del original (grep a 0) | Contradicción directa B vs C: los valores de fábrica de B son contenido de terceros. | **Gana C**. `defaults.php` con contenido propio ficticio (marcas "Estudio Demo", artistas "Artista 01..29" o inventados, sin celebridades). |
| Fuentes | Aro/NB, usar alternativa libre | Fábrica = fuentes propias de la marca (locales) | Propietarias, no copiar | | Gana A+C: fuentes libres autoalojadas (p. ej. Anton/Bebas + Inter, o las de SpicyAds). |
| Alcance | Solo home, enlaces a `/artistas/*` y `/estilos-tattoo` rotos | Fase 1 home; fase 2 páginas de artista y estilo | Auditó solo home (sitemap 50 URLs) | Coherente. | Solo home. Enlaces internos a anclas/filtro. |
| Peso/LCP | | Hero vídeo con póster | Hero ≤150 KB, página ≤4 MB, ≤40 requests, JS ≤100 KB | Original 10,5 MB inicial. | Presupuesto de C como criterio. B: hero vídeo opcional pero apagado por defecto. |
| Accesibilidad | Texto 10 px, mayúsculas; sugiere alt reales | `[hidden]`, reduced-motion | W1-W15 (labels, contraste, pausa, `<main>`, skip link, H1 visible) | Original: 0 `<main>`, H1 oculto (confirmado `text-transparent absolute`). | C es la norma. B debe añadir `<main>`, skip link, botón pausa, H1 visible. |
| Idioma | | | hreflang es/en; `/en/` da 404 | | Solo `es-ES`. EN fuera de alcance salvo decisión. |
| Prefijo | | `gtp` (cambiable) | | | Mantener `gtp` salvo decisión. |
| Analítica | Plausible/Clarity: no replicar | Snippet en Ajustes tras consentimiento | Sin Clarity/Meta; Plausible sin cookies preferente | Compatible. | Sin analítica en fase 1 salvo decisión D4. |

Huecos detectados: (1) nadie define quién es el cliente final ni si Ganga Tattoo autoriza; (2) falta política de privacidad/aviso legal/cookies propios (plantilla + abogado); (3) subida de archivos sin dueño; (4) pruebas de rendimiento del plan B no incluyen Lighthouse/axe (C sí); (5) no hay inventario de la hoja de licencias; (6) Playground sin internet no puede probar ACF (B lo reconoce).

## 1. Decisiones abiertas para el usuario (con recomendación por defecto)

| # | Decisión | Opciones | Recomendación por defecto |
|---|---|---|---|
| D1 | Identidad visual | a) tokens de gangatattoo, b) SpicyAds, c) híbrido | **a) estructura y tono oscuro del original con paleta/fuentes propias derivadas, no copia literal**; SpicyAds solo en créditos y panel. Si el cliente es SpicyAds, usar b) completo. |
| D2 | Titularidad y marca | ¿Es plantilla/demo, o el cliente es Ganga Tattoo, o un estudio distinto? | **Demo con marca ficticia "Estudio Demo"** hasta tener autorización escrita. |
| D3 | Alcance | Solo home / + artista, estilo, estudio, contacto | **Solo home** (fase 1). Enlaces a anclas. |
| D4 | Cookies y analítica | Banner propio / Complianz-CookieYes / sin analítica | **Banner propio con Aceptar, Rechazar y Configurar de igual prominencia; sin analítica en el lanzamiento**. Pasar a Complianz si el cliente exige registro formal. Nunca Clarity ni Pixel sin consentimiento. |
| D5 | Destino de leads | Solo BD+correo / además Make servidor-a-servidor | **BD (CPT privado) + correo SMTP**. Make solo si el cliente lo pide, con URL en `wp-config`. |
| D6 | Foto de referencia en el formulario | Sí / no | **No en fase 1** (menos riesgo); texto libre "describe tu idea". |
| D7 | Contenido de fábrica | Ficticio propio / reutilizar nombres y celebridades del original | **Ficticio propio**; **sin bloque de celebridades** (o apagado). |
| D8 | Fuentes | Licenciar Aro/NB / libres | **Libres autoalojadas, máx. 3 archivos woff2.** |
| D9 | Hosting | PHP, límite de correo/h, LiteSpeed | **Asumir PHP 8.2, LiteSpeed; confirmar antes de fase 6.** |
| D10 | Prefijo y nombre del tema | `gtp`/`gtp-base` | **Mantener.** |
| D11 | Idioma | Solo es-ES / +EN | **Solo es-ES.** |
| D12 | Textos legales | Plantillas + abogado / el cliente aporta | **Plantillas marcadas como borrador; revisión del abogado del cliente antes de publicar.** |
| D13 | Assets visuales | Fotos propias / banco libre / generadas | **Imágenes de muestra libres o generadas, sin personas identificables; registro de licencias.** |

## 2. Fases

### Fase 0. Insumos y permisos
- Entregables: respuestas a D1-D13; acceso a hosting (PHP, SMTP, correo destino real); logo y marca propios o confirmación de demo; `docs/LICENCIAS.md` (hoja origen/autor/licencia/fecha); inventario de textos legales disponibles.
- Aceptación: D2, D7, D8 y D13 cerradas; ninguna imagen del CDN `lanzadera-digital` en el repo de trabajo del tema.

### Fase 1. Tokens y prototipo con comentarios
- Entregables: `tokens` en `:root` (colores, tipografía, espaciado, radios, movimiento) con comentario de origen por variable; prototipo HTML estático de la home en 390/768/1440 con **código de sección visible** (H1-H10 de B, alineado con A) para revisión; corrección de contraste (nunca opacidad en texto).
- Aceptación: ratios de contraste texto >=4,5:1 y UI >=3:1 calculados; las 10 secciones presentes en el orden de A; cliente puede comentar por código.

### Fase 2. Tema y ACF gratis
- Entregables: tema `gtp-base` según estructura de B (sin `defaults` del original), CPT `gtp_artista`, `gtp_estilo`, `gtp_reserva` (privado), opcionales `gtp_galeria`/`gtp_testimonio`, página "Ajustes del Sitio", grupos ACF gratis con claves estables, `<main>`, skip link, H1 visible, un H2 por sección, valores por defecto sin ACF.
- Aceptación: `php -l` y `node --check` a 0 errores; tema funciona con ACF desactivado; sin repeater ni Options Page; `grep` de marcas del original = 0.

### Fase 3. Contenido de fábrica propio y assets WebP
- Entregables: `defaults.php` con textos originales, 29 artistas ficticios (o N decidido), 10 estilos, 3 slides de hero, sin celebridades; imágenes WebP propias con `srcset`, `width/height`, `alt` descriptivo; fuentes libres woff2 autoalojadas; `LICENCIAS.md` completa.
- Aceptación: hero <=150 KB, miniaturas <=60 KB, ninguna imagen >200 KB; 100 % con alt; grep de `lanzadera-digital`, `b-cdn.net`, `Aro-`, `NBInternational` en el tema = 0.

### Fase 4. Formulario seguro + cookies + SMTP
- Entregables: formulario con `<label>`, `autocomplete`, errores en línea (`role=alert`, botón no deshabilitado), nonce, honeypot, tiempo mínimo, límite por IP, validación servidor (E.164, longitudes), casilla de privacidad y casilla comercial separada sin premarcar, capa informativa art. 13, confirmación de edad, registro de versión/fecha/IP/URL del consentimiento, guardado en `gtp_reserva`, correo por SMTP; banner de cookies conforme y revocable (enlace "Cookies" en el pie); páginas de privacidad, aviso legal y cookies (borrador).
- Aceptación: criterios A de Privacidad, Formularios y Seguridad (sección 3); retención definida (12 meses sugeridos).

### Fase 5. Pruebas locales
- Entregables: informe en `docs/pruebas/` con Playground (sin internet, tema activado, páginas creadas), Playwright a 360/390/768/1024/1060/1440 (incluido menú móvil), axe y Lighthouse móvil, flujo E2E del formulario (válido, honeypot, nonce inválido, email malo, teléfono vacío), prueba con ACF desactivado, prueba de red con cookies sin consentimiento.
- Aceptación: todos los criterios A de la sección 3 en verde; lo que requiera ACF real o SMTP real queda marcado "pendiente de staging".

### Fase 6. Despliegue cPanel
- Entregables: `gtp-base.zip` en `dist/`, `INSTALACION.md`, `GUIA-DESARROLLADOR.md`, `CONTEXTO.md`, guía de edición para el cliente; WordPress en staging/subdominio; AutoSSL; plugins cerrados (ACF gratis, 1 SEO, 1 caché, WP Mail SMTP, UpdraftPlus, 1 seguridad); "Disuadir buscadores" activo hasta el lanzamiento.
- Aceptación: SMTP real probado (SPF/DKIM/DMARC); copia previa y zip anterior guardados; PageSpeed móvil >=90 en staging; cabeceras de seguridad.

### Fase 7. Revisión con el cliente por códigos de sección
- Entregables: enlace de staging; hoja de revisión con códigos H1-H10 (ID, comentario, estado); ronda de cambios; acta de aprobación; checklist de cliente de C (sección 1.3) firmado.
- Aceptación: aprobación escrita; checklist legal A cerrado; recién entonces se quita el `noindex`.

## 3. Criterios de aceptación globales (A de C; se acepta solo si todos pasan)

1. **Legal:** 0 imágenes, textos, logo o fuentes del original; hoja de licencias completa; sin celebridades sin contrato; grep de `lanzadera-digital|b-cdn.net|Aro-|NBInternational` = 0.
2. **Rendimiento:** PageSpeed móvil >=90; LCP <=2,5 s, CLS <=0,1, INP <=200 ms; peso inicial <=1,5 MB, <=40 requests, página <=4 MB; ninguna imagen >200 KB; hero `fetchpriority=high` y sin lazy; JS <=100 KB; <=3 woff2.
3. **Imágenes:** WebP con `srcset`, `width/height` y `alt` en el 100 %.
4. **Accesibilidad:** 0 errores críticos en axe/WAVE; `<label>` en todo campo; contraste >=4,5:1 (UI >=3:1); foco visible; recorrido solo con teclado; carruseles con pausa, etiquetas en español, `prefers-reduced-motion`; `<main>` y skip link.
5. **Privacidad:** antes de aceptar y tras rechazar, 0 cookies no esenciales y 0 peticiones a Clarity/Meta/GA; casillas no premarcadas; texto informativo y enlace a política.
6. **Formularios:** envío con nonce, validación servidor, honeypot/captcha, correo recibido y lead registrado; E2E válido/inválido/spam.
7. **Seguridad:** sin secretos en HTML/JS (ni webhooks); HTTPS; cabeceras; sin errores PHP visibles; plugins actualizados.
8. **SEO:** un H1 visible; title y description propios; canonical; Open Graph; JSON-LD `TattooParlor` válido; sitemap y robots; sin `noindex` en producción.
9. **Responsive:** sin scroll horizontal ni solapes en 360, 390, 768, 1024, 1440 px (y menú a 1060); el banner no tapa el CTA.
Criterios M (hreflang si hay EN, compatibilidad Chrome/Safari iOS/Firefox/Edge, backups, mantenibilidad) y B (analítica, 404, documentación) se verifican en fase 6-7 sin bloquear.

## 4. Riesgos principales

| Riesgo | Mitigación |
|---|---|
| Uso de material de terceros (imágenes, marca, celebridades, textos, fuentes) | Contenido propio desde fase 3; grep automático en cada entrega; hoja de licencias |
| Réplica suplanta a un negocio real | D2: marca ficticia hasta autorización escrita |
| Consentimiento y RGPD/LSSI | CMP conforme, formulario con capas, textos legales revisados por abogado |
| Informes B y A con datos erróneos (tema claro, 28 artistas, defaults reales) | Correcciones de la sección 0 antes de construir |
| Rendimiento (original 10 MB) | Presupuesto de peso desde fase 3 y medición en fase 5 |
| Correo no llega / spam | SMTP autenticado, CPT de respaldo, honeypot + nonce + límite |
| Caché sirve nonce caducado | `DONOTCACHEPAGE` o nonce por JS |
| ACF no probable offline | Todo funciona con valores por defecto; prueba ACF en staging |
| Pantalla blanca al subir zip | `php -l`, copia previa, renombrado por File Manager |
| Alcance crece (artista/estilo) | Fase 2 fuera de este plan salvo D3 |

## 5. Roles de agente en la fase de construcción

| Rol | Responsabilidad |
|---|---|
| A. Réplica | Mantiene el inventario de secciones y tokens; corrige datos (29 artistas, paleta oscura); revisa que el prototipo y el tema sigan el orden y comportamiento observados; no entrega assets del original. |
| B. Arquitecto WP | Estructura del tema, CPT, ACF gratis, `inc/*`, plantillas, `defaults.php` propio; aplica las correcciones de la sección 0 (tema oscuro, sin defaults de terceros, consentimiento en formulario). |
| C. Riesgos y calidad | Redacta/ejecuta la verificación de criterios A; hoja de licencias; textos legales en borrador; revisión de accesibilidad y privacidad en cada fase. |
| D. Controlador | Mantiene este plan, resuelve contradicciones, aprueba paso de fase, lleva el registro de decisiones D1-D13 y los greps de "0 contenido del original". |
| Constructor (front) | Tokens, CSS, JS mínimo (menú, carruseles scroll-snap, filtro, cookies), responsive y reduced-motion. |
| Constructor (back) | `forms.php`, `gtp_reserva`, SMTP, nonce/honeypot/límites, retención. |
| QA | Playground, Playwright, axe, Lighthouse, E2E del formulario; informe de fase 5. |
| Despliegue | `dist/` zip, cPanel, SSL, SMTP real, copias; staging y paso a producción con aprobación del cliente. |
