# DESIGN.md — B14 Tattoo Studio (Quito)

Sistema de diseño del tema `b14-tattoo`. Un agente que lea este archivo debe poder construir pantallas nuevas coherentes con el sitio.
Referencias de tipografía y jerarquía: `referencia/design-md/` (Nike, Lamborghini, Ferrari, Bugatti, de awesome-design-md, MIT). Estructura inspirada en gangatattoo.com; contenido, fotos y textos son propios.

## 1. Atmósfera
Oscuro, cinematográfico y directo. Fondo carbón, secciones claras color piel para respirar y para el formulario. Sin sombras ni modo claro/oscuro automático: la profundidad sale de degradados negros sobre las fotos. Las fotos mandan; el diseño las enmarca.

## 2. Color (variables `:root`, editables en Ajustes del Sitio)
| Token | Valor | Uso |
|---|---|---|
| `--c-bg` | `#181818` | Fondo principal |
| `--c-ink` | `#f0f0f0` | Texto y botón primario (fondo) |
| `--c-surface` | `#3f3f3f` | Superficies y bordes |
| `--c-skin` | `#ffdbbf` | Secciones claras, formulario |
| `--c-brown` | `#3d2219` | Texto sobre piel, botón oscuro |
| `--c-accent` | `#d4163c` | Foco de teclado, estados de error. Solo detalles: 3,4:1 sobre carbón |
| `--c-grey` | `#b6b6b6` | Texto secundario (8:1 sobre carbón) |
| `--c-wa` | `#0f7d41` | WhatsApp (blanco sobre este verde = 5,2:1) |
Regla: nunca bajar la opacidad del texto para "atenuarlo"; usar `--c-grey`. Verificar contraste ≥ 4,5:1 (texto) y ≥ 3:1 (UI).

## 3. Tipografía
Dos niveles con contraste extremo (de Nike y Lamborghini): un nivel de impacto para títulos y uno silencioso para leer.
- **Títulos:** Anton (por defecto) | Bebas Neue | Oswald | Playfair Display. Peso 400, mayúsculas, interlineado 0,92–1,02, tracking ~0.
- **Texto:** Inter (por defecto) | Space Grotesk | Manrope | Montserrat. 16/1,5, minúsculas, medida máx. 60–65 caracteres.
- Mayúsculas en títulos, menú, botones, etiquetas y filtros. El párrafo se lee en minúsculas (modo "titulos"). Existe el modo "todo en mayúsculas" como en el sitio de referencia.
- Etiquetas pequeñas (12 px) con tracking amplio (0,24em). Botones 14–15 px, peso 700, tracking 0,08em.
- Números con `font-variant-numeric: tabular-nums` (teléfonos, horarios, pasos).
| Token | Valor |
|---|---|
| `--fs-display` | `clamp(56px, 11.5vw, 128px)`, lh 0,92 (hero y cabeceras de página) |
| `--fs-h2` | `clamp(36px, 5.6vw, 64px)`, lh 1 |
| `--fs-h3` | `clamp(22px, 2.4vw, 28px)` |
| `--fs-lead` | `clamp(17px, 1.5vw, 19px)` |
| `--fs-body` | 16 px |
| `--fs-label` | 12 px |
Fuentes autoalojadas en woff2 (OFL), solo se carga la elegida; `font-display: swap`; la de títulos va precargada.

## 4. Componentes
- **Botón primario:** fondo `--c-ink`, texto `--c-bg`, radio 6 px, padding 12×22, hover a `--c-skin`/`--c-brown`.
- **Botón fantasma:** transparente, borde `ink` 45 %, hover relleno. Sobre piel, borde y texto en `--c-brown`.
- **Botón oscuro:** fondo `--c-brown`, texto `--c-skin` (sobre secciones piel).
- **Tarjeta:** foto 4:5 sin padding, título H3, texto corto; hover: zoom suave de la foto (600 ms).
- **Chip de filtro:** pastilla con borde marrón; activo = relleno marrón.
- **Formulario:** tarjeta piel, etiquetas visibles encima de cada campo, campos `#fff8f2` con borde marrón, errores en línea con icono y texto (nunca solo color), consentimientos sin premarcar.
- **WhatsApp flotante:** pastilla verde, abajo a la derecha (editable), pulso suave que respeta `prefers-reduced-motion`; sube sobre el banner de cookies.
- **Marcador de foto:** rayado diagonal + etiqueta "Imagen pendiente" (se reemplaza al subir la foto).

## 5. Espaciado y layout
Base 4 px. Contenedor 1200 px, gutter 20 px. Secciones con `clamp(56px, 9vw, 112px)` de aire vertical. Rejillas: 4 columnas (estilos), 3 (artistas), 2 en tableta, 1–2 en móvil. Corte principal del menú: 860 px. Radios: 6 / 8 / 12 px.

## 6. Movimiento
Sobrio y funcional. Entradas de 600 ms con `cubic-bezier(.4,0,.2,1)` solo en `opacity` y `transform`. Nunca `transition: all`. Hero con rotación de 5 s, botón de pausa y puntos. Todo desactivado con `prefers-reduced-motion`.

## 7. Qué evitar
Mayúsculas en párrafos largos, texto gris por opacidad, más de dos familias a la vez, sombras, degradados de color llamativos, iconos emoji, carruseles sin controles de teclado, cualquier recurso (foto, texto, fuente, logo) de otro sitio.

## 8. Guía para agentes
Antes de añadir una sección: ¿qué tokens usa?, ¿tiene valor de fábrica en `inc/defaults.php`?, ¿se edita desde ACF gratis (sin Repeater)?, ¿pasa axe y 360/390/768/1440 px? Texto con tono directo, cercano, en tuteo, frases cortas y verbos primero.
