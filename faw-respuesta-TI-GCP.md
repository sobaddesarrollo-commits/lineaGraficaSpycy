---
title: "FAW Trucks Ecuador: alojamiento del sitio web en Google Cloud Platform"
subtitle: "Respuesta técnica, arquitectura, supuestos, costos y plan de migración"
date: "10 de diciembre de 2026"
---

# FAW Trucks Ecuador: alojamiento del sitio web en Google Cloud Platform

**Para:** Departamento de TI, Grupo Ortiz (Ing. Fernando Aguilar, Gerente de TI)
**De:** Santiago [apellido], [cargo / empresa]
**Fecha:** 10 de diciembre de 2026
**Dominio principal:** `https://www.fawtrucksecuador.com.ec`
**Paquete entregado:** `FAW-Trucks-Web-2026_paquete-TI_2026-12-10_fawtrucksecuador.zip`

---

## 1. Resumen ejecutivo

- El sitio web de FAW Trucks Ecuador es **100 % estático**: HTML, CSS, JavaScript, imágenes, fuentes y fichas técnicas en PDF. **No usa base de datos ni lenguaje de servidor** (no requiere PHP ni Node.js).
- Tiene **54 páginas en 3 idiomas**: español en la raíz, inglés en `/en/` y chino en `/zh/`.
- La carpeta que se publica pesa **29 MB**, de los cuales **22 MB son 10 fichas técnicas en PDF**.
- **El sitio ya está regenerado para `www.fawtrucksecuador.com.ec`.** El paquete anterior (del 8 de diciembre) estaba hecho para `www.fawtrucks.com.ec` y queda reemplazado por el de esta fecha.
- **Fase 1 (lanzamiento):** se recomienda **Firebase Hosting** dentro del proyecto GCP de Grupo Ortiz. La alternativa es **Cloud Storage con balanceador HTTPS y Cloud CDN**. En ambos casos no hay servidores que mantener y los picos de las campañas de pauta se absorben sin redimensionar.
- **Fase 2 (primer semestre de 2027):** la web va a crecer hacia **captura de leads**: fichas técnicas a cambio del correo, consultas, pedidos e integración con CRM. Para eso hará falta un backend pequeño, una base de datos y un correo remitente (SMTP).
- **Fase 3:** un **subdominio de repuestos** (`repuestos.fawtrucksecuador.com.ec`) con catálogo y pedidos, como aplicación independiente.
- **Costo de infraestructura estimado (referencial):**

  | Fase | Costo mensual estimado |
  |---|---|
  | Fase 1 con Firebase Hosting | USD 0–20 |
  | Fase 1 con Cloud Storage, balanceador y CDN | USD 20–40 |
  | Fase 2 (adicional) | USD 10–50 |
  | Fase 3, repuestos (adicional) | USD 40–150 |

  El detalle y los supuestos están en las secciones 5 y 6.

---

## 2. Dominios

### 2.1 Decisión

| Dominio | Uso |
|---|---|
| **`www.fawtrucksecuador.com.ec`** | **Dominio principal**: canonical, SEO, sitemap y redes |
| `fawtrucksecuador.com.ec` (sin www) | Redirección 301 a `https://www.fawtrucksecuador.com.ec` |
| `[dominio registrado en eHosting]` | Redirección 301 al dominio principal. Protege la marca y capta errores de tipeo |
| `repuestos.fawtrucksecuador.com.ec` | Reservado para la fase 3 |
| `www.fawtrucks.com.ec` | **Ya no se usa.** El sitio se regeneró y no queda ninguna referencia a este dominio |

### 2.2 Qué cambió en el paquete

- `fuente/data/site.json`: `site_url` pasa a `https://www.fawtrucksecuador.com.ec`.
- El sitio se regeneró con `python3 build.py`. Se comparó contra la versión aprobada y **la única diferencia es el dominio**: 937 referencias, repartidas en canonical, hreflang, `sitemap.xml`, `robots.txt`, Open Graph y datos estructurados.
- Se actualizaron `config-servidor/nginx.conf` y `LEEME-TI.md`.
- Se agregaron dos archivos nuevos para GCP: `config-servidor/firebase.json` y `config-servidor/gcs-subir.sh`.

### 2.3 Dominio adicional registrado en eHosting

- La propiedad se conserva a nombre de la empresa en eHosting. **No hace falta transferirlo.**
- Solo hay que apuntarlo a GCP como redirección. TI elige una de dos vías:
  - **A.** Crear en el panel de eHosting los registros que TI indique (A o CNAME).
  - **B.** Delegar los *nameservers* a Cloud DNS.
- **Antes de cambiar nameservers hay que revisar si el dominio tiene correo activo (registros MX).** Si no se copian, el correo deja de funcionar.
- Se puede entregar a TI un usuario delegado del panel de eHosting, o hacer los cambios en conjunto. No se recomienda compartir la contraseña del titular.
- Hay que definir quién paga y vigila la **renovación anual** de cada dominio.

---

## 3. Respuestas a la información solicitada

### 3.1 Tecnología y base de datos

| Concepto | Respuesta |
|---|---|
| Plataforma | Sitio estático generado a medida (HTML5, CSS3, JavaScript). **No es WordPress ni Laravel** |
| Lenguaje en el servidor | **Ninguno.** No requiere PHP ni Node.js |
| Lenguaje de generación | Python 3.9 o superior, sin librerías externas. Se usa **solo para regenerar el sitio en una PC**, no en el servidor |
| Base de datos | **No aplica** en la versión actual |
| Librerías del navegador | GSAP con ScrollTrigger (animación), Lenis (scroll suave) y three.js (3D). Todas alojadas dentro del sitio, sin CDN externos |
| Idiomas | Español, inglés y chino simplificado (fuente Noto recortada a los caracteres usados) |
| Requisitos de servidor | `index.html` como documento por defecto; las URL son carpetas (`/camiones/jh6-mula/`). Página 404 propia: `/404.html`. HTTPS obligatorio |

### 3.2 Almacenamiento

| Concepto | Tamaño |
|---|---|
| Archivo ZIP | **47 MB** (49.206.543 bytes) |
| Descomprimido total (sitio, fuente y configuración) | **61 MB**, 487 archivos |
| Carpeta que se publica (`sitio/`) | **29 MB** |
| Fichas técnicas PDF | 10 archivos, **22 MB** (de 1,5 a 6,1 MB cada uno) |
| Imágenes (WebP) | 4 MB |
| Fuentes | 0,45 MB |
| Peso real por página (medido) | Inicio 870 KB; ficha de modelo 750 KB; catálogo 600 KB; cotizar 330 KB |

**Material pesado:** sí se prevé subirlo con frecuencia. Incluye fichas técnicas de modelos nuevos, catálogos PDF, galerías de imágenes y, más adelante, videos de producto y el catálogo de repuestos. Proyección a 12 meses: **1 a 5 GB**, o **5 a 20 GB** si se alojan videos propios. Se recomienda un **bucket de Cloud Storage separado para medios** (`media.fawtrucksecuador.com.ec`), servido por CDN. Los videos largos conviene publicarlos en YouTube e incrustarlos.

### 3.3 Tráfico estimado

No hay todavía datos históricos del dominio nuevo. Se trabaja con estos supuestos, que se ajustarán con GA4 al primer mes:

| Escenario | Visitas/mes | Páginas por visita | Transferencia/mes |
|---|---|---|---|
| Base (orgánico, sin pauta) | 10.000–15.000 | 3 | 20–30 GB |
| Con campañas de pauta activas | 40.000–60.000 | 2–3 | 70–110 GB |
| Pico de campaña (hora punta) | ~3.000 visitas/hora | — | ~20 peticiones/s en promedio y hasta ~100/s en ráfagas |

- **Sí habrá campañas de pauta digital** en Meta Ads y Google Ads que generarán picos. El sitio ya trae instalados Meta Pixel, Google Tag Manager y GA4.
- Al ser estático y servirse desde CDN, el volumen de peticiones no es un factor crítico y no requiere dimensionar CPU ni memoria.

### 3.4 Componentes e integraciones

| Componente | Detalle |
|---|---|
| Plugins | No aplica (no es WordPress) |
| Google Tag Manager | `GTM-T5LLQG4S`, en el `<head>` de todas las páginas |
| Google Analytics 4 | `G-9B1BJPT6CW`, en `js/config.js` con carga diferida |
| Meta Pixel | `2665888457263948`, en el `<head>` de todas las páginas |
| Formularios (Cotizar / Agendar visita) | Hoy **no envían correo ni usan SMTP**: abren WhatsApp con el mensaje armado hacia el número de leads. El código ya tiene preparado un punto de conexión (`LEAD_ENDPOINT` en `js/config.js`) para enviar los leads por POST JSON a un backend en la fase 2 |
| Descargar ficha técnica | Enlace directo al PDF, que hoy es público. Se medirá como evento `spec_download` |
| APIs y CRM | Ninguna en esta versión. Previsto para la fase 2 |
| Tareas programadas (cron) | Ninguna |
| Dominios externos a permitir (CSP o firewall) | `www.googletagmanager.com`, `www.google-analytics.com`, `*.google-analytics.com`, `connect.facebook.net`, `www.facebook.com`, `wa.me`, `api.whatsapp.com` |

---

## 4. Arquitectura propuesta en GCP

### 4.1 Fase 1: lanzamiento del sitio estático

**Opción recomendada: Firebase Hosting** (dentro de un proyecto GCP de Grupo Ortiz)

- Incluye CDN global, certificado SSL administrado y gratuito, y redirección automática de HTTP a HTTPS.
- Se publica con un solo comando: `firebase deploy`.
- Guarda versiones con **reversión en un clic**.
- Los encabezados de caché y de seguridad ya están en `config-servidor/firebase.json`.
- El dominio sin www y el dominio adicional se configuran como redirecciones desde la consola.

**Alternativa: Cloud Storage con balanceador HTTPS y Cloud CDN.** Es la opción si TI estandariza sus servicios en el balanceador, o si quiere Cloud Armor (WAF) y reglas de seguridad centralizadas.

- El bucket se configura con `index.html` como página principal y `404.html` como página de error.
- Las políticas de caché se aplican como metadatos al subir; el script `config-servidor/gcs-subir.sh` ya las define.
- Los encabezados de seguridad van como *custom response headers* del *backend bucket*.
- El certificado es administrado por Google.

### 4.2 Fase 2: captura de leads y contenido editable

| Necesidad | Solución GCP |
|---|---|
| Ficha técnica a cambio del correo; consultas y pedidos | API pequeña en **Cloud Run** que recibe el formulario, guarda el lead y envía la ficha por correo |
| Almacenar leads | **Firestore** (bajo costo) o **Cloud SQL** (PostgreSQL o MySQL) si TI prefiere SQL |
| Envío de correos | Relay SMTP de **Google Workspace**, o un servicio transaccional (SendGrid, Mailgun). Requiere registros SPF, DKIM y DMARC en el dominio |
| Integración con CRM | Desde Cloud Run, vía API o webhook hacia el CRM que use Grupo Ortiz |
| Protección contra spam | reCAPTCHA Enterprise o Turnstile, sumado al campo trampa (*honeypot*) que el sitio ya tiene |
| Credenciales | **Secret Manager**: ninguna clave queda en el código |
| Actualizar imágenes y fichas | Bucket de medios con permisos para marketing, o un CMS ligero (*headless*) que regenere el sitio. Se definirá en esa fase |

### 4.3 Fase 3: subdominio de repuestos

- Es una aplicación independiente en `repuestos.fawtrucksecuador.com.ec`.
- Tendrá catálogo con búsqueda, disponibilidad, cotización y pedidos.
- Infraestructura prevista: Cloud Run y Cloud SQL, con respaldo automático e integración con el inventario o ERP de Grupo Ortiz.
- Se dimensiona aparte cuando exista el alcance funcional.

### 4.4 DNS

Hay que crear estos registros, sea en Cloud DNS o en el proveedor actual del dominio:

| Registro | Tipo | Destino |
|---|---|---|
| `fawtrucksecuador.com.ec` | A/AAAA | IP que indique Firebase o la IP del balanceador (para redirigir a www) |
| `www.fawtrucksecuador.com.ec` | CNAME o A | Firebase Hosting o IP del balanceador |
| `media.fawtrucksecuador.com.ec` | CNAME o A | Bucket de medios (fase 2) |
| `repuestos.fawtrucksecuador.com.ec` | A o CNAME | Fase 3 |
| TXT de verificación | TXT | Firebase, Google Search Console y Meta Business (verificación de dominio) |
| SPF, DKIM y DMARC | TXT | Correo (fase 2) |

---

## 5. Supuestos

1. **Dominio:** `www.fawtrucksecuador.com.ec` es el dominio principal y definitivo. Grupo Ortiz es su titular o tiene control sobre su DNS.
2. **Tráfico:** el escenario base es de 10.000 a 15.000 visitas al mes, con 40.000 a 60.000 en meses de pauta. Se revisa con GA4 a los 30 días.
3. **Peso por visita:** unos 1,5 MB de promedio con caché del navegador, según lo medido en el sitio real. Un 10 % de las visitas descarga una ficha de unos 2,2 MB.
4. **Audiencia:** principalmente Ecuador y Latinoamérica. El tráfico desde China continental es marginal (ver el riesgo en la sección 7.1).
5. **Contenido:** los modelos, fichas y textos los actualiza la agencia o desarrollador con la fuente, y TI publica. Esto aplica hasta que la fase 2 habilite la edición por parte de marketing.
6. **Formularios:** hasta la fase 2 los leads llegan por WhatsApp al número de leads configurado, así que no se requiere SMTP en el lanzamiento.
7. **Proyecto GCP:** el proyecto, la facturación, IAM y los respaldos del lado de la infraestructura los administra TI de Grupo Ortiz.
8. **Precios:** son referenciales, en USD sin impuestos, tomados de las tarifas públicas de GCP vigentes a diciembre de 2026. Deben validarse con la calculadora oficial ([cloud.google.com/products/calculator](https://cloud.google.com/products/calculator)) o con el acuerdo comercial que tenga Grupo Ortiz con Google.

---

## 6. Costos estimados (referenciales, USD por mes)

### 6.1 Fase 1: sitio estático

| Rubro | Opción A: Firebase Hosting | Opción B: Cloud Storage, balanceador y CDN |
|---|---|---|
| Almacenamiento (menos de 1 GB) | Incluido en la cuota gratuita | < 0,10 |
| Transferencia, escenario base (20–30 GB) | 0–3 (10 GB gratis, luego ~0,15/GB) | 2–3 (~0,08–0,10/GB vía CDN) |
| Transferencia con pauta (70–110 GB) | 9–15 | 7–11 |
| Balanceador HTTPS (regla de reenvío) | No aplica | ~18 |
| Certificado SSL administrado | Gratis | Gratis |
| Cloud DNS (1–2 zonas) | ~0,50–1 | ~0,50–1 |
| Cloud Armor (WAF, opcional) | No aplica | +6–10 |
| **Total estimado** | **USD 1–16** | **USD 21–40** |

### 6.2 Fase 2: leads, correo y medios (adicional)

| Rubro | Costo estimado |
|---|---|
| Cloud Run (API de leads; bajo volumen, dentro de la cuota gratuita la mayor parte del tiempo) | 0–5 |
| Firestore, **o bien** Cloud SQL (instancia mínima con 10 GB) | 0–3, **o bien** 10–30 |
| Bucket de medios (5–20 GB, más la transferencia de PDF y videos) | 1–10 |
| Secret Manager, Cloud Logging y Monitoring | 0–2 |
| reCAPTCHA Enterprise (hasta 10.000 evaluaciones/mes gratis) | 0 |
| Correo transaccional: relay de Workspace (incluido) **o bien** SendGrid o Mailgun | 0 **o bien** ~15–20 |
| **Total adicional estimado** | **USD 10–50** |

### 6.3 Fase 3: repuestos (adicional, a dimensionar con el alcance)

| Rubro | Costo estimado |
|---|---|
| Cloud Run (aplicación de repuestos) | 5–30 |
| Cloud SQL con respaldos (y alta disponibilidad si se requiere) | 30–100 |
| Búsqueda, almacenamiento e imágenes del catálogo | 5–20 |
| **Total adicional estimado** | **USD 40–150** |

### 6.4 Otros costos, fuera de la infraestructura GCP

| Rubro | Costo referencial | Responsable |
|---|---|---|
| Renovación de `fawtrucksecuador.com.ec` (NIC.ec) | ~USD 35–60 al año | Titular del dominio |
| Renovación del dominio adicional en eHosting | Según el plan de eHosting | Titular del dominio |
| Cuentas de correo con el dominio (Google Workspace) | ~USD 7–14 por usuario al mes, según el plan | Grupo Ortiz |
| Desarrollo de las fases 2 y 3 (backend, CRM, repuestos) | Se cotiza aparte | Agencia o desarrollador |
| Mantenimiento de contenido (modelos, fichas, textos) | Según el acuerdo | Agencia o desarrollador |

---

## 7. Consideraciones y riesgos

### 7.1 Acceso desde China

El sitio tiene versión en chino y fue construido sin CDN externos justamente para que cargue en China. Sin embargo, **los servicios de Google (Firebase, Cloud CDN, GTM y GA4) suelen estar bloqueados o ser muy lentos en China continental.** Si es importante que FAW casa matriz o los socios en China vean el sitio, hay dos caminos:

- Aceptar el riesgo, porque la audiencia objetivo es Ecuador.
- Publicar un espejo de `/zh/` en un proveedor con presencia en Hong Kong o China.

Se recomienda probar el acceso desde China después del lanzamiento.

### 7.2 SEO y migración

- **¿Existe hoy un sitio publicado en `fawtrucksecuador.com.ec`?** Si existe, hay que pedir la lista de sus URL actuales para crear **redirecciones 301** de las páginas antiguas a las nuevas. Así no se pierde el posicionamiento.
- Después del lanzamiento hay que hacer tres cosas:
  - Dar de alta el dominio en **Google Search Console**, verificarlo por DNS y enviar `sitemap.xml`.
  - **Verificar el dominio en Meta Business**, porque el Pixel lo necesita para las campañas.
  - Revisar que el contenedor de GTM tenga el dominio nuevo en sus activadores, si aplica.

### 7.3 Correo y DNS

- Si `fawtrucksecuador.com.ec` ya tiene correo activo, **cualquier cambio de nameservers debe conservar los registros MX, SPF y DKIM existentes.**
- **Solicitud a TI:** crear una cuenta con el dominio (por ejemplo `leads@fawtrucksecuador.com.ec` o `web@fawtrucksecuador.com.ec`) para tres usos:
  1. Recibir las solicitudes de la web.
  2. Servir como remitente SMTP en la fase 2.
  3. Dar de alta Search Console, Meta Business y Google Ads con una cuenta corporativa, y no con una personal.

### 7.4 Protección de datos personales (LOPDP, Ecuador)

La fase 2 recogerá correos, teléfonos y nombres. Por la **Ley Orgánica de Protección de Datos Personales** hará falta:

- Un **aviso de privacidad** publicado en el sitio.
- Una **casilla de consentimiento** en cada formulario.
- Una finalidad declarada para los datos.
- Plazos de conservación.
- Acceso restringido a la base de leads.

Grupo Ortiz es el responsable del tratamiento. Conviene que lo revise su área legal antes de activar la captura de correos.

### 7.5 Fichas técnicas y captura de correo

Hoy los PDF son públicos y los indexa Google, lo que favorece el SEO. Cuando se active «ficha a cambio del correo» hay que decidir entre dos modelos:

- **Mantener las fichas públicas** y pedir el correo como opción, para recibir actualizaciones.
- **Moverlas a un bucket privado** y entregarlas por un enlace firmado que caduca, enviado al correo.

La segunda opción capta más leads, pero quita esos PDF de Google.

### 7.6 Seguridad y operación

- Habilitar HTTPS obligatorio y HSTS una vez estable.
- Acceso por IAM con mínimo privilegio. Las personas que publican entran con su cuenta y rol de despliegue, sin claves compartidas.
- Guardar versiones del sitio (Firebase lo hace solo; en Cloud Storage se activa *object versioning*).
- Programar **alertas de presupuesto** en la facturación de GCP; por ejemplo, alertas al 50 %, 90 % y 100 % de USD 50.
- Monitorear la disponibilidad con *uptime checks* de Cloud Monitoring, que son gratuitos.
- Mantener la fuente y el sitio publicado sincronizados: **todo cambio se hace en `fuente/` y se regenera.** No conviene editar el HTML publicado a mano.

### 7.7 Rendimiento

- three.js (650 KB) se carga solo en la página de inicio para el efecto 3D. El resto de páginas pesan entre 330 y 750 KB.
- Las imágenes están en WebP y las fuentes en WOFF2. La caché ya está configurada: un año para `/assets/` y revalidación inmediata para el HTML.
- La ficha del CA1040 Tiger VR pesa 6,1 MB. Se recomienda optimizarla a menos de 2 MB en la próxima actualización de contenido.

---

## 8. Responsabilidades

| Tarea | TI Grupo Ortiz | Agencia / desarrollador | Marketing FAW |
|---|---|---|---|
| Proyecto GCP, facturación e IAM | **Responsable** | — | — |
| DNS, SSL y redirecciones | **Responsable** | Apoyo | — |
| Publicar el paquete | **Responsable** | Apoyo | — |
| Cuentas de correo con el dominio | **Responsable** | — | Solicita |
| Contenido (modelos, fichas, textos, imágenes) | Publica | **Regenera** | **Aprueba** |
| Analítica, Pixel y GTM | — | **Configura** | Usa |
| Search Console y verificación en Meta | DNS (TXT) | **Configura** | — |
| Desarrollo de las fases 2 y 3 | Infraestructura | **Desarrolla** | Define requisitos |
| Aviso de privacidad (LOPDP) | — | Implementa | Legal aprueba |

---

## 9. Plan de trabajo (fase 1)

| Paso | Acción | Responsable | Estimado |
|---|---|---|---|
| 1 | Confirmar el dominio principal y el acceso a su DNS | TI | Día 1 |
| 2 | Crear el proyecto GCP y Firebase Hosting (o bucket y balanceador) | TI | Día 1–2 |
| 3 | Publicar `sitio/` en una URL temporal (`*.web.app`) y revisarla | TI y agencia | Día 2 |
| 4 | Configurar el dominio, el certificado SSL y las redirecciones (sin www y dominio adicional) | TI | Día 2–3 (la propagación del DNS puede tardar hasta 48 h) |
| 5 | Lista de verificación posterior a la publicación (anexo B) | Agencia | Día 3 |
| 6 | Search Console, sitemap y verificación del dominio en Meta | Agencia y TI | Día 3–4 |
| 7 | Alertas de presupuesto y monitoreo | TI | Día 4 |
| 8 | Primer informe de tráfico (GA4) para recalibrar la estimación | Agencia | Día 30 |

---

## 10. Información que necesitamos de TI

1. ¿Prefieren **Firebase Hosting** o **Cloud Storage con balanceador y CDN**?
2. ¿Quién administra hoy el DNS de `fawtrucksecuador.com.ec`, y tiene correo activo (MX)?
3. ¿Hay un sitio publicado actualmente en ese dominio? Si lo hay, necesitamos la lista de URL para las redirecciones 301.
4. ¿Grupo Ortiz usa **Google Workspace**? ¿Es posible crear `leads@` o `web@fawtrucksecuador.com.ec`?
5. ¿Qué CRM usan, si lo hay, para planificar la integración de la fase 2?
6. ¿Existe una política de CSP, WAF o firewall de salida que debamos considerar?
7. ¿Quién tendrá permiso de despliegue (cuentas y roles IAM)?

---

## 11. Borrador del correo de respuesta

> **Asunto:** RE: Alojamiento www.fawtrucksecuador.com.ec en GCP: información técnica
>
> Estimado [nombre],
>
> Buenas tardes, y muchas gracias al Ing. Fernando Aguilar por la aprobación.
>
> Adjunto el paquete de despliegue actualizado (`FAW-Trucks-Web-2026_paquete-TI_2026-12-10_fawtrucksecuador.zip`), ya generado para el dominio **www.fawtrucksecuador.com.ec**, junto con un documento con la arquitectura sugerida, los supuestos y los costos estimados. Respondo a cada punto:
>
> **Tecnología y base de datos:** es un sitio 100 % estático (HTML5, CSS y JavaScript) con 54 páginas en español, inglés y chino. No requiere PHP, Node.js ni base de datos. Python 3.9 se usa solo para regenerar el sitio fuera del servidor.
>
> **Almacenamiento:** el ZIP pesa 47 MB y descomprimido ocupa 61 MB. Lo que se publica (`sitio/`) pesa 29 MB, de los cuales 22 MB son 10 fichas técnicas en PDF. Sí prevemos subir material pesado con frecuencia (fichas, catálogos, imágenes y videos), así que sugerimos un bucket de medios separado, servido por CDN.
>
> **Tráfico estimado:** entre 10.000 y 15.000 visitas al mes en escenario base, y entre 40.000 y 60.000 en meses con campañas de Meta y Google Ads, con picos de hasta unas 100 peticiones por segundo. Al ser estático, recomendamos Firebase Hosting (o Cloud Storage con Cloud CDN), que absorbe los picos sin dimensionar servidores.
>
> **Componentes e integraciones:** no hay plugins. La analítica es Google Tag Manager, GA4 y Meta Pixel. Los formularios hoy envían la solicitud por WhatsApp y no usan SMTP. No hay APIs, CRM ni tareas programadas en esta versión.
>
> **Próximas fases:** en 2027 prevemos captura de leads (fichas técnicas a cambio del correo, consultas y pedidos), integración con CRM y un subdominio de repuestos. Esto requerirá Cloud Run, una base de datos y un correo remitente. El documento adjunto lo detalla.
>
> Para avanzar les agradeceríamos:
>
> 1. Confirmar la opción de hosting y quién administra el DNS de fawtrucksecuador.com.ec.
> 2. Indicar si hay un sitio o correo activo en ese dominio.
> 3. Crear, si es posible, una cuenta `leads@fawtrucksecuador.com.ec` para recibir solicitudes y dar de alta Search Console y Meta Business.
>
> Además contamos con un dominio adicional registrado en eHosting, que podemos apuntar como redirección al dominio principal según nos indiquen.
>
> Quedo atento para coordinar los siguientes pasos.
>
> Saludos cordiales,
> Santiago [apellido]
> [cargo] | [empresa] | [teléfono]

---

## Anexo A. Contenido del paquete

```
faw-trucks-web/
├── LEEME-TI.md            instrucciones de despliegue (dominio actualizado)
├── sitio/                 LO QUE SE PUBLICA (29 MB), incluye .htaccess oculto
├── config-servidor/
│   ├── firebase.json      NUEVO: configuración para Firebase Hosting (caché y seguridad)
│   ├── gcs-subir.sh       NUEVO: publicación en Cloud Storage con políticas de caché
│   ├── apache.htaccess    Apache
│   ├── nginx.conf         nginx (dominio actualizado)
│   └── web.config         IIS
└── fuente/                código fuente para regenerar (python3 build.py)
```

Para Firebase Hosting, desde la carpeta `faw-trucks-web/`, primero se copia la configuración a la raíz del paquete:

```bash
cp config-servidor/firebase.json .
```

Y luego se publica en el proyecto:

```bash
firebase deploy --only hosting --project [ID-DEL-PROYECTO]
```

## Anexo B. Verificación después de publicar

- [ ] `https://www.fawtrucksecuador.com.ec/` carga con imágenes, animaciones y tipografías.
- [ ] `http://` y la versión sin www redirigen a `https://www.fawtrucksecuador.com.ec/`.
- [ ] El dominio adicional de eHosting redirige al principal.
- [ ] `/en/` y `/zh/` cargan, y el selector de idioma cambia de página.
- [ ] `/camiones/jh6-mula/` carga, y «Descargar ficha técnica» abre el PDF.
- [ ] `/cotizar/`: al enviar el formulario se abre WhatsApp con el mensaje armado.
- [ ] Una URL inexistente muestra la página 404 de FAW.
- [ ] `robots.txt` dice `Allow: /` y `sitemap.xml` abre con URL de `fawtrucksecuador.com.ec`.
- [ ] La pestaña Red del navegador no muestra errores 404 en CSS, JS ni fuentes.
- [ ] GA4 en tiempo real y Meta Pixel Helper registran visitas.
- [ ] Search Console está verificado y el sitemap enviado.
