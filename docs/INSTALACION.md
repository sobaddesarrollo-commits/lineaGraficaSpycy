# Instalación y edición — Tema B14 Tattoo Studio

Tema WordPress sin compilación (CSS y JS planos). Requiere WordPress 6.2+ y PHP 8.0+.

## 1. Instalar (cPanel o cualquier hosting)
1. Instala WordPress (Softaculous o manual) con **PHP 8.1 o superior** y SSL activo.
2. **Apariencia → Temas → Añadir nuevo → Subir tema** y sube `dist/b14-tattoo.zip`. Actívalo.
3. **Plugins → Añadir nuevo**: instala y activa **Advanced Custom Fields** (versión gratuita, no PRO).
4. Al activar el tema se crean solas: páginas *Inicio, Estilos, Reservar cita, Ajustes del Sitio* (privada), tres páginas legales en borrador, 8 estilos y 6 artistas de ejemplo, y se fija la portada. El sitio queda oculto a buscadores.
5. **Ajustes → Enlaces permanentes**: elige "Nombre de la entrada".

## 2. Primeros pasos obligatorios
- **Páginas → Ajustes del Sitio**: cambia el número de **WhatsApp** (viene uno de ejemplo), teléfono visible, dirección, enlace de Google Maps, horario, redes y correo que recibe las reservas.
- **Artistas** y **Estilos** (menú lateral): reemplaza los de ejemplo por los reales y sube sus fotos.
- **Páginas → Inicio / Estilos / Reservar cita**: ajusta textos y sube las fotos (cada foto vacía muestra un marcador "Imagen pendiente").
- Revisa los textos marcados **CONFIRMAR** y las tres páginas legales (son borradores: deben revisarse con un abogado antes de publicar).
- **Plugins recomendados**: WP Mail SMTP (para que lleguen los correos), UpdraftPlus (copias), un plugin de caché (excluir páginas *Inicio* y *Reservar cita*) y uno de SEO (Rank Math o Yoast).
- Al lanzar: **Ajustes → Lectura → desmarcar "Disuadir a los motores de búsqueda"**.

## 3. Qué se edita y dónde
| Quiero cambiar… | Dónde |
|---|---|
| Colores, **fuentes (4 de títulos y 4 de texto)**, mayúsculas, WhatsApp flotante, logo | Páginas → Ajustes del Sitio |
| Textos y fotos del Inicio, Estilos y Reservar cita | Editar cada página |
| Estilos de tatuaje (texto + 4 fotos) | Estilos |
| Artistas (foto, estilos, Instagram) | Artistas |
| Solicitudes recibidas | Reservas (solo lectura; botón para abrir WhatsApp) |
| Opiniones | Inicio / Reservar cita → pestaña Opiniones (apagado hasta que añadas reales) |
| Menú | Automático. Para uno propio: Apariencia → Menús |

Listas cortas (valores, pasos, preguntas): una línea por elemento con el formato `Título | Texto`.

## 4. Actualizar el tema
Nunca edites el servidor a mano. Sube el zip nuevo (Apariencia → Temas → Añadir). Haz copia antes. Si hay pantalla blanca: renombra la carpeta del tema por File Manager y sube el zip anterior.

## 5. Pruebas hechas
`php -l` y `node --check` sin errores; WordPress 6.x real con ACF; axe-core (WCAG 2.1 AA) 0 violaciones; ~50 KB y 6 peticiones por página sin fotos; formulario con nonce, honeypot, tiempo mínimo, límite por IP y validación en servidor. Informe: `docs/pruebas/`.

## Estilo visual (v1.1.0)

En **Ajustes del Sitio → Estilo visual** hay dos diseños con la misma estructura, menús e información:

- **clasico**: paleta oscura inspirada en gangatattoo (por defecto).
- **datalands**: fondo negro, UI en Martian Mono, botones píldora, acento magenta único y wordmark gigante «B14» (basado en el DESIGN.md Datalands).

También se puede elegir mayúsculas (`titulos` / `si` / `no`). El skin Datalands se carga solo si está activo (`assets/css/skin-datalands.css` + fuentes Martian Mono).
Desviaciones de Datalands por accesibilidad: contrastes verificados con axe (0 violaciones), foco visible y `prefers-reduced-motion` respetado.
