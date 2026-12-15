# Memopaz · Sitio web (propuesta)

Estado al 15/12/2026: **propuesta + prototipo navegable v2 (colores del logo Memopaz)**, pendiente de revisión del cliente. No se desarrolla el tema hasta su aprobación.

| Pieza | Dónde |
|---|---|
| Propuesta + mockup (artifact con comentarios por bloque) | https://claude.ai/artifact/14kutZQE6pt9CTQV6ZmZPu |
| Fuente del prototipo | `memopaz/index.html` |
| Sistema de diseño | `memopaz/design.md` (estructura Ease Health) recoloreado con la paleta del logo: vino #56000d, piedra #f5f0ee, rosa ceniza #ecdfdc, malva #dfc9c5, gris plata #dcdcdb, papel #fdfbfa |
| Logo | `memopaz/assets/logo-memopaz.png` (recortado del JPG del cliente; pedir vector) |
| PDF para el cliente | `memopaz/Propuesta-Web-Memopaz.pdf` (propuesta + 9 mockups) |
| Mockups PNG | `memopaz/mockups/` (escritorio y móvil) |
| Estructura pedida por el cliente | `ESTRUCTURA_PAGINA_WEB_MEMOPAZ.docx` (recibido por chat) |

## Alcance propuesto
WordPress con tema a medida (método wordpress-design-md: ACF gratis, defaults.php, Ajustes del Sitio).
Secciones: Inicio, Nosotros, Servicios (funerarios, prepagados, otros, legal), Extranjeros (ES/EN),
Obituarios con condolencias moderadas, Cotizador (servicios + planes + auxilio IESS → WhatsApp),
Apoyo al duelo, Blog, Contacto.

## Inversión
$300 + IVA 15 % = **$345,00**. 50 % anticipo ($172,50) / 50 % a la publicación. Plazo 4 semanas. Validez 15 días.
Hosting y dominio a cargo del cliente.

## Por confirmar con el cliente
- [ ] Hosting (¿existe? cPanel, PHP 8, límite de correos/hora)
- [ ] Dominio (¿memopaz.com / .com.ec? ¿quién lo administra?)
- [ ] Correo que recibe formularios y landings
- [ ] WhatsApp y teléfono 24/7, dirección, horario, redes
- [ ] Precios reales del cotizador y cuotas de planes (en el mockup son de ejemplo)
- [ ] Reseña histórica, fotos, logotipo, talleres y contacto psicológico

## Datos de ejemplo en el mockup
Teléfono 0999 000 000, precios ($1.450 / $1.650 / $950 / $1.150, extras, planes $9/$15/$4/$19),
obituarios y talleres son ficticios y están marcados como ejemplo.

## Arquitectura (v2)
9 menús, 4 con submenú (16 enlaces). 17 páginas (incl. /en/foreigners) + 2 plantillas dinámicas (obituario, artículo). Detalle por página, botones y formularios en la sección 3 y 4 de la propuesta.

## Propuesta formal (estilo SpicyAds) · 15/12/2026
Documento para enviar al cliente, en hojas A4 con la identidad de SpicyAds (Anton, Hanken Grotesk, Space Mono, gradiente ají).
- Página: https://claude.ai/artifact/2SyTuMMXULKV1Z94oJNG22 · fuente `memopaz/propuesta-formal.html`
- PDF: `memopaz/Propuesta-Formal-Memopaz-SpicyAds.pdf` (10 hojas)
- Solo 2 mockups: Inicio con menú desplegable y Cotizador. Menús y submenús en la hoja 03.
- El prototipo completo (`index.html`) queda como material interno para la fase de diseño.
