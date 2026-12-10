# FAW Trucks Ecuador: respuesta a TI (Grupo Ortiz) para el alojamiento en GCP

Análisis de `FAW-Trucks-Web-2026_paquete-TI_2026-12-08.zip` y borrador de respuesta.

---

## 1. Lo que hay en el zip

| Dato | Valor medido |
|---|---|
| Tipo de sitio | **Estático**: HTML, CSS, JS, imágenes, fuentes y PDF |
| Base de datos | **Ninguna** |
| Lenguaje de servidor | **Ninguno** (sin PHP ni Node). Python 3.9+ solo para regenerar el sitio en una PC, no en el servidor |
| Páginas | 54 páginas en 3 idiomas (es en la raíz, `/en/` y `/zh/`) |
| Peso del ZIP | **47 MB** (49.174.423 bytes) |
| Descomprimido total | **61 MB**, 485 archivos |
| Carpeta que se publica (`sitio/`) | **29 MB** |
| Fichas técnicas PDF | 10 PDF, **22 MB** (1,5 a 6,1 MB cada uno) |
| Imágenes | 4 MB (WebP); fuentes 452 KB |
| Librerías JS (alojadas en el sitio, sin CDN) | GSAP + ScrollTrigger, Lenis, three.js |
| Analítica | Google Tag Manager `GTM-T5LLQG4S`, GA4 `G-9B1BJPT6CW`, Meta Pixel `2665888457263948` |
| Formularios | «Cotizar / Agendar visita» abre **WhatsApp** al número de leads. **No** envían correo (sin SMTP) |
| Integraciones | Ninguna API ni CRM. El código ya tiene un punto de conexión vacío (`LEAD_ENDPOINT` en `js/config.js`) para enviar los leads por POST JSON a un backend cuando exista |
| Tareas programadas | Ninguna |
| Configuración de servidor | Incluida para Apache (`.htaccess`), nginx e IIS |

### Problema a resolver antes de enviar: el dominio no coincide

Hay **tres dominios distintos** en juego:

1. El correo de TI habla de **`www.fawtrucksecuador.com.ec`**.
2. El sitio viene generado para **`www.fawtrucks.com.ec`** (en canonical, hreflang, sitemap, robots, Open Graph y datos estructurados: 666 apariciones).
3. Tú dices que compraste **«fawtrucskec.com»** en eHosting. Seguramente hay un error de tipeo: ¿es `fawtrucksec.com`?

Hay que decidir **un solo dominio principal**. Si no es `www.fawtrucks.com.ec`, se cambia `site_url` en `fuente/data/site.json` y se vuelve a correr `python3 build.py` antes de entregar. Si no, el sitio funciona pero el SEO apunta al dominio equivocado. Los otros dominios se redirigen con un 301 al principal.

---

## 2. Lo que viene después (y por qué cambia el dimensionamiento)

Hoy el sitio es estático, pero ya tienes planificado:

- **Descargar ficha técnica a cambio del correo** (lead gate) → necesita un backend que guarde el lead y envíe el PDF o el enlace por correo.
- **Consultas y pedidos** (más que un e-commerce) → base de datos, correos transaccionales y probablemente conexión a CRM.
- **Actualizar imágenes, modelos y fichas sin depender del desarrollador** → un panel o CMS, o al menos un bucket donde el equipo suba archivos.
- **Subdominio de repuestos** (`repuestos.<dominio>`) → catálogo con búsqueda, stock y pedidos. Es una aplicación aparte, con base de datos propia.
- **Material pesado**: los PDF ya ocupan 22 MB y vendrán más (catálogos, videos).

Por eso conviene pedir a TI una arquitectura en dos fases, no solo «un hosting»:

| Fase | Qué | Servicio GCP sugerido |
|---|---|---|
| 1 (ahora) | Sitio estático | Cloud Storage + Cloud CDN con balanceador HTTPS (o Firebase Hosting). Sin servidor que mantener |
| 1 (ahora) | Fichas, imágenes y videos | Bucket propio en Cloud Storage, separado del sitio |
| 2 | API de leads y fichas a cambio de correo | Cloud Run (contenedor) + Cloud SQL (PostgreSQL o MySQL) o Firestore |
| 2 | Correo transaccional | SMTP de Google Workspace (relay) o SendGrid/Mailgun, con SPF, DKIM y DMARC en el dominio |
| 2 | Subdominio repuestos | Servicio aparte en Cloud Run + base de datos, con su propio registro DNS |

---

## 3. Dominio en eHosting: qué entregar y qué no

- **Conserva la propiedad del dominio** a nombre de la empresa (o de la marca) en eHosting. Para alojar en GCP **no hace falta transferirlo**.
- Hay dos opciones:
  - **A. Mantener el DNS en eHosting** y crear los registros que TI indique (A/AAAA para la raíz, CNAME para `www`, `repuestos`, etc.). Es lo más simple.
  - **B. Delegar el DNS a Cloud DNS de GCP** cambiando los *nameservers* en eHosting. TI administra todo, incluidos los subdominios futuros.
- **Antes de tocar nameservers, revisa si el dominio ya tiene correo** (registros MX en eHosting). Si cambias los nameservers sin copiar los MX, el correo se cae.
- Si quieres que TI te cree un correo (`ventas@`, `leads@`, `web@`), pregunta si Grupo Ortiz usa **Google Workspace**. Si lo usa, se agrega el dominio de FAW como dominio secundario y se crean las cuentas allí. Ese mismo correo sirve como remitente SMTP para los formularios de la fase 2.

---

## 4. Borrador de respuesta

> **Asunto:** RE: Alojamiento www.fawtrucks.com.ec en GCP: información técnica
>
> Estimado [nombre],
>
> Buenas tardes, y muchas gracias al Ing. Fernando Aguilar por la aprobación.
>
> Adjunto el paquete de despliegue (`FAW-Trucks-Web-2026_paquete-TI_2026-12-08.zip`), que incluye un archivo `LEEME-TI.md` con los pasos y la configuración para Apache, nginx e IIS. Respondo a cada punto:
>
> **1. Tecnología y base de datos**
> - Sitio 100 % estático: HTML5, CSS y JavaScript, con 54 páginas en 3 idiomas (español, inglés y chino).
> - No requiere PHP, Node.js ni ningún lenguaje de servidor. Python 3.9+ se usa solo para regenerar el sitio fuera del servidor.
> - Hoy no usa base de datos.
> - Las librerías (GSAP, Lenis, three.js) y las fuentes están alojadas en el propio sitio, sin CDN externos.
>
> **2. Almacenamiento**
> - ZIP: 47 MB. Descomprimido: 61 MB (485 archivos). La carpeta que se publica (`sitio/`) pesa 29 MB.
> - De ese total, 22 MB son 10 fichas técnicas en PDF, y 4 MB son imágenes WebP.
> - Sí prevemos subir material pesado con frecuencia: fichas técnicas nuevas, catálogos PDF, galerías de imágenes y videos de producto. Sugerimos un bucket de Cloud Storage separado para estos archivos, con CDN.
>
> **3. Tráfico estimado**
> - Estimación inicial: [X] visitas al mes ([completar con los datos de GA4 o del sitio actual]).
> - Sí habrá campañas de pauta digital (Meta Ads y Google Ads) que generarán picos. El sitio ya tiene el Meta Pixel y GTM instalados. Al ser estático, recomendamos servirlo desde Cloud Storage + Cloud CDN (o Firebase Hosting), que absorbe esos picos sin dimensionar servidores.
>
> **4. Componentes e integraciones**
> - No es WordPress, así que no hay plugins.
> - Analítica: Google Tag Manager, Google Analytics 4 y Meta Pixel. Si hay CSP o firewall de salida, hay que permitir `googletagmanager.com`, `google-analytics.com`, `connect.facebook.net`, `facebook.com` y `wa.me`.
> - Formularios: hoy envían la solicitud por WhatsApp al número de leads. No usan SMTP.
> - No hay integraciones con APIs o CRM ni tareas programadas en esta versión.
>
> **Próximas fases (para tenerlo en cuenta en el dimensionamiento)**
> - Descarga de fichas técnicas a cambio del correo del usuario, y registro de consultas y pedidos. Requerirá un backend pequeño (sugerimos Cloud Run), una base de datos (Cloud SQL o Firestore) y un correo remitente SMTP. El sitio ya tiene preparado el punto de conexión para enviar los leads por POST.
> - Integración con CRM.
> - Un subdominio para repuestos (`repuestos.[dominio]`), con catálogo y pedidos.
> - Actualización periódica de imágenes y fichas por parte del equipo de marketing.
>
> **Dominio y correo**
> - Les pido confirmar el dominio final. El paquete está generado para `www.fawtrucks.com.ec`; en su correo figura `www.fawtrucksecuador.com.ec`, y además tenemos registrado `[dominio en eHosting]`. Definido el principal, regeneramos el sitio y los demás redirigen a él.
> - El dominio `[dominio en eHosting]` está registrado en eHosting. Podemos crear los registros DNS que nos indiquen o delegar los nameservers a Cloud DNS, según prefieran.
> - Les agradecería, si es posible, la creación de una cuenta de correo con el dominio de FAW (por ejemplo `leads@` o `web@`) para recibir las solicitudes y usarla como remitente SMTP en la siguiente fase.
>
> Quedo atento para coordinar los siguientes pasos.
>
> Saludos cordiales,
> Santiago [apellido]
> [cargo] | [empresa]

---

## 5. Lo que falta completar antes de enviar

- [ ] Dominio principal definitivo y nombre exacto del dominio en eHosting.
- [ ] Visitas mensuales reales (GA4 del sitio actual o meta de la campaña).
- [ ] Si el dominio en eHosting ya tiene correo activo (MX).
- [ ] Si se regenera el sitio con el dominio nuevo antes de entregar.
