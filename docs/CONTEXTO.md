# Contexto del proyecto — B14 Tattoo Studio (Quito)

**Estado (2026-12-06):** v1.0.0 del tema construida y probada en local. Falta contenido real y despliegue.

## Decisiones del cliente
- Marca real: **B14 Tattoo Studio**, Quito, Ecuador.
- Paleta y estructura oscura de gangatattoo.com (coal `#181818`, offWhite `#f0f0f0`, piel `#ffdbbf`, marrón `#3d2219`, acento `#d4163c`).
- Alcance: **Inicio, Estilos, Reservar cita (Contacto)** + botón flotante de WhatsApp. Más información e imágenes se añadirán por rondas.
- Fuentes: **mínimo 3 elegibles** (hay 4 de títulos y 4 de texto, autoalojadas).
- Imágenes: las carga el cliente después (marcadores de posición mientras tanto).
- Textos: de referencia + propios. Hosting sin límites relevantes.

## Arquitectura (ver docs/auditoria/B y docs/PLAN-maestro.md)
Tema `b14-tattoo`, prefijo `b14_`, ACF **gratis** (sin Repeater/Options Page): página oculta *Ajustes del Sitio*, campos por página, tipos de contenido `b14_estilo`, `b14_artista`, `b14_reserva` (privado). Todo campo tiene valor de fábrica en `inc/defaults.php`; con ACF desactivado el sitio sigue completo.

## Pendiente / a confirmar
1. Número real de WhatsApp, dirección, horario, correo de reservas, redes.
2. Fotos (hero, estilos, artistas, trabajos, estudio) y artistas reales.
3. Textos con "CONFIRMAR" (política de edad, tiempos de respuesta, material de un solo uso).
4. Textos legales: revisión por abogado (borradores incluidos; marco: LOPDP Ecuador).
5. SMTP real (WP Mail SMTP) y prueba de envío en el hosting.
6. Revisión con el cliente por secciones y ajustes de diseño/contenido de la página de reserva.
7. Quitar "Disuadir a los motores de búsqueda" al lanzar.

## Herramientas instaladas (2026-12-09)
- **claude-webkit** (Hainrixz): sus skills quedaron en `.claude/skills/` (ui-ux-pro-max, seo-audit, web-design-guidelines, humanizer, playwright-cli, deep-research, animación, etc.). No se copiaron su `CLAUDE.md` ni sus permisos (están pensados para landings en Next.js), ni `vercel-deploy` (sube el proyecto a un servicio externo). Uso aquí: revisión contra Web Interface Guidelines y auditoría SEO del tema.
- **awesome-design-md** (VoltAgent): referencias Nike, Lamborghini, Ferrari y Bugatti en `referencia/design-md/`. Se aplicó a la tipografía y se escribió `DESIGN.md` en la raíz con el sistema de diseño de B14.
- Cambios derivados: tipografía en dos niveles (títulos de impacto + texto legible en minúsculas; modo "todo en mayúsculas" disponible en Ajustes), escala `--fs-*`, `color-scheme`, `scroll-padding` bajo el header fijo, `touch-action`, `text-wrap`, esquema FAQPage, `lang="es-EC"`.

## v1.1.0 — Skin Datalands
Opción «Estilo visual» (`diseno`: clasico|datalands) en Ajustes. Clase de body `skin-*`, CSS extra `skin-datalands.css`. Probado: 0 violaciones axe, sin overflow horizontal a 390/1440, E2E del formulario OK.
