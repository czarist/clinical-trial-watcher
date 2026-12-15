<p align="center"><img src="docs/logo.svg" alt="Clinical Trial Finder" width="128"></p>

<h1 align="center">Clinical Trial Finder</h1>

<h3 align="center">Importa estudios clínicos de ClinicalTrials.gov, permite buscarlos y envía un correo cuando los estudios que sigue se abren, cambian o empiezan a reclutar.</h3>

<p align="center">
  <a href="README.md">English</a> · <a href="README.pt-BR.md">Português (Brasil)</a> · <a href="README.es.md">Español</a> · <a href="README.zh-CN.md">简体中文</a> · <a href="README.zh-TW.md">繁體中文</a> · <a href="README.ja.md">日本語</a> · <a href="README.ko.md">한국어</a>
</p>

<p align="center">
  <img alt="PHP 8.6" src="https://img.shields.io/badge/PHP-8.6-777BB4?style=flat-square&logo=php&logoColor=white">
  <img alt="Laravel 13" src="https://img.shields.io/badge/Laravel-13-FF2D20?style=flat-square&logo=laravel&logoColor=white">
  <img alt="Vue 3" src="https://img.shields.io/badge/Vue-3-4FC08D?style=flat-square&logo=vuedotjs&logoColor=white">
  <img alt="TypeScript 7" src="https://img.shields.io/badge/TypeScript-7-3178C6?style=flat-square&logo=typescript&logoColor=white">
  <img alt="Node.js 26" src="https://img.shields.io/badge/Node.js-26-5FA04E?style=flat-square&logo=nodedotjs&logoColor=white">
  <img alt="npm 12.2.3" src="https://img.shields.io/badge/npm-12.2.3-CB3837?style=flat-square&logo=npm&logoColor=white">
  <img alt="MySQL 8.4" src="https://img.shields.io/badge/MySQL-8.4-4479A1?style=flat-square&logo=mysql&logoColor=white">
  <img alt="Redis 8.10" src="https://img.shields.io/badge/Redis-8.10-FF4438?style=flat-square&logo=redis&logoColor=white">
  <img alt="Status: early development" src="https://img.shields.io/badge/status-early_development-orange?style=flat-square&logo=data%3Aimage%2Fsvg%2Bxml%3Bbase64%2CPHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHZpZXdCb3g9IjAgMCAyNCAyNCI%2BPHBhdGggZmlsbD0id2hpdGUiIGQ9Ik0yMi43IDE5bC05LjEtOS4xYy45LTIuMy40LTUtMS41LTYuOS0yLTItNS0yLjQtNy40LTEuM0w5IDYgNiA5IDEuNiA0LjdDLjQgNy4xLjkgMTAuMSAyLjkgMTIuMWMxLjkgMS45IDQuNiAyLjQgNi45IDEuNWw5LjEgOS4xYy40LjQgMSAuNCAxLjQgMGwyLjMtMi4zYy41LS40LjUtMS4xLjEtMS40eiIvPjwvc3ZnPg%3D%3D">
  <a href="https://github.com/czarist/clinical-trial-watcher/actions/workflows/ci.yml"><img alt="Tests" src="https://img.shields.io/github/actions/workflow/status/czarist/clinical-trial-watcher/ci.yml?branch=main&label=tests&logo=githubactions&logoColor=white&style=flat-square"></a>
  <a href="https://github.com/czarist/clinical-trial-watcher/actions/workflows/packages.yml"><img alt="Packages audit" src="https://img.shields.io/github/actions/workflow/status/czarist/clinical-trial-watcher/packages.yml?branch=main&label=packages&logo=dependabot&logoColor=white&style=flat-square"></a>
  <img alt="Tailwind CSS 4" src="https://img.shields.io/badge/Tailwind%20CSS-4-06B6D4?style=flat-square&logo=tailwindcss&logoColor=white">
  <img alt="Font Awesome 7" src="https://img.shields.io/badge/Font%20Awesome-7-538DD7?style=flat-square&logo=fontawesome&logoColor=white">
  <img alt="AOS 2.3" src="https://img.shields.io/badge/AOS-2.3-1E88E5?style=flat-square&logo=data%3Aimage%2Fsvg%2Bxml%3Bbase64%2CPHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHZpZXdCb3g9IjAgMCAyNCAyNCI%2BPHBhdGggZmlsbD0iI2ZmZiIgZD0iTTEyIDJsNyA3aC00djZIOVY5SDV6Ii8%2BPHJlY3QgZmlsbD0iI2ZmZiIgeD0iNSIgeT0iMTciIHdpZHRoPSIxNCIgaGVpZ2h0PSIyIiByeD0iMSIgb3BhY2l0eT0iLjciLz48cmVjdCBmaWxsPSIjZmZmIiB4PSI3IiB5PSIyMC41IiB3aWR0aD0iMTAiIGhlaWdodD0iMS41IiByeD0iLjc1IiBvcGFjaXR5PSIuNCIvPjwvc3ZnPg%3D%3D">
  <img alt="Vite 8.3.8" src="https://img.shields.io/badge/Vite-8.3.8-646CFF?style=flat-square&logo=vite&logoColor=white">
  <img alt="Stripe" src="https://img.shields.io/badge/billing-Stripe-635BFF?style=flat-square&logo=stripe&logoColor=white">
  <img alt="Auth: JWT" src="https://img.shields.io/badge/auth-JWT-000000?style=flat-square&logo=jsonwebtokens&logoColor=white">
  <img alt="Docker 29.9.3" src="https://img.shields.io/badge/Docker-29.9.3-2496ED?style=flat-square&logo=docker&logoColor=white">
  <img alt="Nginx 1.30" src="https://img.shields.io/badge/Nginx-1.30-009639?style=flat-square&logo=nginx&logoColor=white">
  <img alt="Mailpit 1.34" src="https://img.shields.io/badge/Mailpit-1.34-0B6FB8?style=flat-square&logo=data%3Aimage%2Fsvg%2Bxml%3Bbase64%2CPHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHZpZXdCb3g9IjAgMCAyNCAyNCI%2BPHBhdGggZmlsbD0iI2ZmZiIgZD0iTTIgNWgyMHYxNEgyem0yIDJ2LjVsOCA1IDgtNVY3bC04IDV6Ii8%2BPC9zdmc%2B">
  <img alt="License: MIT" src="https://img.shields.io/badge/license-MIT-blue?style=flat-square&logo=opensourceinitiative&logoColor=white">
</p>

<p align="center">
  <a href="#funcionalidades">Funcionalidades</a> ·
  <a href="#stack">Stack</a> ·
  <a href="#inicio-rápido">Inicio rápido</a> ·
  <a href="#api">API</a> ·
  <a href="#cómo-funciona">Cómo funciona</a> ·
  <a href="#desarrollo">Desarrollo</a> ·
  <a href="ROADMAP.md">Hoja de ruta</a> ·
  <a href="CHANGELOG.md">Registro de cambios</a>
</p>

## Funcionalidades

### Importación desde ClinicalTrials.gov

- **Todo el registro y, después, solo lo que cambió.** `php artisan clinicaltrials:fetch` lee la API v2 de producción (`https://clinicaltrials.gov/api/v2/studies`, con TLS verificado), sigue `nextPageToken` por todas las páginas y registra cada ejecución. Las ejecuciones posteriores solo piden los estudios actualizados desde la última ejecución correcta.
- **Se ejecuta todos los días.** A las 03:00 (`CLINICAL_TRIALS_SCHEDULE_TIME`) el planificador encola la importación de cada registro que puede ejecutarse (que no espera una clave del operador ni un permiso por escrito). El worker `importer` las ejecuta una a la vez en la conexión de cola `imports`, cuyo `retry_after` (`IMPORTS_QUEUE_RETRY_AFTER`, 6 h 15 min) dura más que una importación, así que una importación larga nunca se inicia dos veces.
- **Se puede repetir sin riesgo.** Los estudios se identifican por su número NCT. Cada estudio y sus listas relacionadas se guardan en una sola transacción, y cada lista se sustituye por la actual, incluidas las listas vacías. Un estudio que falla se revierte y se contabiliza; la ejecución continúa.
- **Los fallos son explícitos.** Los límites de tasa (HTTP 429), los errores del servidor y los fallos de conexión se reintentan con espera exponencial, un número limitado de veces. Una ejecución que no puede leer el registro queda marcada como fallida y el comando termina con un error.
- **Los cambios se registran con su valor anterior y posterior.** Un estudio nuevo se registra como nuevo y pasa a ser la referencia. En las importaciones siguientes se comparan el estado general de reclutamiento, los centros (añadidos, eliminados o con un estado de centro distinto), las fechas de inicio y de finalización (con su precisión original: una fecha que solo indica el mes sigue siendo un mes) y los resultados publicados, y se guardan como detalles estructurados. Las listas de centros se comparan por institución y lugar, de modo que un cambio en el orden en que el registro los enumera no cuenta como cambio. Cada cambio tiene una huella estable, por lo que una importación reintentada o repetida no puede registrarlo ni notificarlo dos veces.
- **Las fechas parciales se normalizan** (`2024` → `2024-01-01`, `2024-06` → `2024-06-01`) y el contenido completo del estudio se conserva en `raw_json`.

### Otros registros

Se pueden importar doce registros más con `php artisan clinicaltrials:fetch --source=<clave>`. La planificación diaria también los importa.

| Clave | Registro | Lectura | Incremental | Uso comercial |
|---|---|---|---|---|
| `ctis` | CTIS (UE/EEE) | API JSON del portal | Sí (última actualización) | Sí, citando a la EMA |
| `isrctn` | ISRCTN | API XML | Sí (última edición) | Sí (CC BY / CC0) |
| `euctr` | EU Clinical Trials Register | Exportación en texto plano | Solo ensayos nuevos | Sí, citando el registro |
| `drks` | DRKS (Alemania) | Volcado JSON; solo entradas CC BY 4.0 (registradas o actualizadas desde 2025). Su robots.txt (`Disallow: /*#downloadModal`, leído como `Disallow: /*`) no se aplica; el volcado es una descarga pública. | Sí (última actualización) | Sí (CC BY 4.0) |
| `reec` | REEC (España) | API REST | Inscripciones de los últimos 90 días | Sí, citando a la AEMPS |
| `rebec` | ReBEC (Brasil) | Páginas web | Sí (última aprobación) | Sí (permiso obtenido) |
| `renis` | RENIS (Argentina) | Archivo XLSX | No | Sí (CC BY 4.0) |
| `health_canada` | Health Canada | API JSON | No | Sí (OGL Canada) |
| `tfda` | TFDA (Taiwán) | ZIP de CSV | No | Sí (Open Government Data License) |
| `ppb_kenya` | Pharmacy and Poisons Board (Kenia) | Páginas web | Sí (fecha de aprobación) | Sí (permiso obtenido) |
| `eda_egypt` | Egyptian Drug Authority | PDF | No | Sí (permiso obtenido) |
| `moz_ukraine` | Órdenes del Ministerio de Salud de Ucrania | Anexos en PDF | Órdenes más recientes | Sí (permiso obtenido) |

Otros ocho importadores están hechos y probados, pero permanecen desactivados hasta que el operador aporte lo que exige el registro:

| Clave | Registro | Lectura | Requiere | Uso comercial |
|---|---|---|---|---|
| `nci_cts` | NCI Clinical Trials Search API (EE. UU., cáncer) | API JSON; los estudios enlazan con sus registros de ClinicalTrials.gov | `REGISTRY_NCI_CTS_API_KEY` | Sí, citando al NCI |
| `mfds` | Planes de ensayo aprobados por el MFDS (Corea del Sur) | API de data.go.kr | `REGISTRY_MFDS_SERVICE_KEY` | Sí |
| `cris` | CRIS (Corea del Sur) | API de data.go.kr | `REGISTRY_CRIS_SERVICE_KEY` | Sí (permiso obtenido) |
| `anzctr` | ANZCTR (Australia y Nueva Zelanda) | Páginas web | Permiso por escrito, `REGISTRY_PERMISSION_ANZCTR` | Sí (permiso obtenido) |
| `umin` | UMIN-CTR (Japón) | Volcado CSV diario | Permiso por escrito, `REGISTRY_PERMISSION_UMIN` | Sí (permiso obtenido) |
| `hra` | Resúmenes de investigación de la HRA (Reino Unido) | Páginas web | Permiso por escrito, `REGISTRY_PERMISSION_HRA` | Sí (permiso obtenido) |
| `sukl` | SÚKL (Chequia) | API de búsqueda del sitio web | Permiso por escrito, `REGISTRY_PERMISSION_SUKL` | Sí (permiso obtenido) |
| `orphanet` | Ensayos clínicos de Orphanet | Volcado XML de Orphadata | Un contrato con Orphanet-AISBL, `REGISTRY_PERMISSION_ORPHANET` y `REGISTRY_ORPHANET_DUMP_URL` | Sí (permiso obtenido) |

Los mapeos de las API protegidas por clave se hicieron a partir de su documentación con fixtures sintéticas, porque no había ninguna clave disponible; revíselos en la primera ejecución real. El mapeo de UMIN se comprobó con su volcado del 06/12/2026. El PDF de la EDA se lee con un ancho de carácter fijo, así que sus columnas conservan la misma posición en todas las páginas; todas las filas de la edición del 14/10/2026 se comprobaron con el PDF publicado. Un nuevo diseño aún puede mover palabras entre columnas, así que compruebe el PDF publicado antes de confiar en un registro de la EDA.

- **Cada importador superó una revisión legal**, recogida en su clase de origen y en [docs/registries-evaluation.md](docs/registries-evaluation.md) (sección 7), que también enumera los registros que aún no se pueden importar y lo que necesita cada uno (WHO ICTRP, UMIN-CTR, CRIS, ANZCTR, HRA y otros).
- **El operador tiene permiso de uso comercial de todos los registros**, así que las entradas de todos pueden aparecer en los resúmenes con IA. Un registro añadido después cuya reutilización no esté autorizada se marca con `commercialUse: false` y queda fuera de los resúmenes con IA.
- **Acceso respetuoso.** Las solicitudes llevan un user agent con una dirección de contacto (`REGISTRY_CONTACT`, obligatoria para descargas y páginas web), respetan el Crawl-delay de robots.txt en descargas y páginas web (sus reglas Disallow no se aplican: son páginas públicas de los registros), se hacen de una en una por registro con al menos `REGISTRY_MIN_INTERVAL_MS` entre ellas y se reintentan un número limitado de veces. Un inicio de sesión, un captcha o un HTTP 401/403 detiene la ejecución: pida al registro permiso o una exportación. Una descarga más corta que su tamaño declarado se descarga de nuevo y nunca se guarda. Los certificados TLS siempre se verifican; cuando el servidor de un registro no envía un certificado intermedio (RENIS), el intermedio público de `resources/certificates/registry-intermediates.pem` completa la cadena. Nunca se elude nada.
- **Páginas almacenadas.** Cada cuerpo de respuesta se almacena (`storage/app/registry-raw/`) con su `ETag`/`Last-Modified`, de modo que las páginas sin cambios no se vuelven a descargar, y `clinicaltrials:fetch --source=<clave> --from-cache` vuelve a analizar las páginas almacenadas tras corregir un parser (pase el mismo `--since` o `--full` que la ejecución que se repite).
- **La entrada tal como se publicó** (XML, fila CSV, página web, texto del PDF) se conserva con cada estudio, y un estudio cuyo contenido normalizado no cambió no se reescribe.
- **Cambios de formato.** Una ejecución completa de un registro leído por descarga o página web que obtiene muchas menos entradas que la anterior, o cualquier ejecución cuya proporción de campos rellenados cae bruscamente, se registra como `partial` con el motivo. Las importaciones nunca eliminan estudios.

### Registros duplicados

Cada entrada guarda su registro (`source`) y su identificador en él (`source_id`), único por registro, de modo que volver a importar una entrada la actualiza. Los registros se enumeran en `config/registries.php`.

- **Los estudios registrados más de una vez se muestran una sola vez.** Los identificadores de registro de cada entrada (el suyo y los que cita, como un número ISRCTN o EudraCT entre los identificadores secundarios de ClinicalTrials.gov) se normalizan (`ISRCTN 12345678` e `isrctn12345678` son el mismo) y se comparan. Las entradas que comparten uno se enlazan y se agrupan: se muestra la entrada del registro que aparece primero en `config/registries.php` y las demás se conservan como sus otros registros. Los números de protocolo del patrocinador, los números de subvención y los títulos nunca se usan para fusionar estudios.
- **Las coincidencias dudosas esperan a una persona.** Dos entradas del mismo registro que comparten un identificador, o un grupo que contendría dos entradas de un mismo registro, no se fusionan: sus enlaces se marcan como `conflict`. Los operadores listan los enlaces en `GET /api/admin/trial-links` y los confirman o rechazan; las importaciones posteriores respetan la decisión. Un enlace cuyo identificador compartido desaparece se elimina y el grupo se recalcula.
- **Un estudio, una alerta.** Las búsquedas muestran cada estudio una vez, un cambio en cualquiera de sus registros se compara con el estudio, y la misma novedad comunicada por un segundo registro (la aparición del estudio en él o el mismo estado) no vuelve a coincidir ni a enviarse por correo. Un resumen tiene un elemento por estudio.
- **Datos existentes.** Ejecute `php artisan trials:reconcile-duplicates` una vez después de actualizar para indexar los identificadores de los estudios ya guardados; las importaciones lo hacen con cada estudio que guardan.

### Búsqueda

- Búsqueda paginada con filtros por palabras del título y del resumen (texto completo de MySQL), afección, palabra clave, término MeSH, estado de reclutamiento, fase, tipo de estudio, registro de origen (un estudio inscrito en varios registros coincide con cualquiera de ellos; en la aplicación web, botones con la bandera de cada registro), patrocinador, país, ciudad, fechas de inicio, de primera publicación y de última actualización, resultados y distancia a un punto.
- Una página de estudio con todas las listas relacionadas: centros, intervenciones, brazos, criterios de valoración, elegibilidad, identificadores, colaboradores, términos MeSH, publicaciones con enlaces a PubMed y los cambios de estado registrados por la importación.

### Alertas

- Una alerta es una búsqueda guardada. Después de cada importación se registran los estudios nuevos y actualizados que coinciden con ella.
- La página de un estudio ofrece una alerta para la afección principal del estudio: abre una alerta nueva con esa afección ya rellenada.
- Los correos se envían en cuanto un estudio coincide, o en un resumen diario o semanal. Los cambios de estado, como que un estudio empiece a reclutar, pueden incluirse o no.
- Las alertas básicas son gratuitas. Todos los planes tienen el mismo límite de búsquedas guardadas (`SAVED_SEARCH_LIMIT`, 100 de forma predeterminada); las búsquedas guardadas creadas por encima de un límite inferior se conservan.

### Resúmenes con IA (Pro AI y Team AI)

- Una búsqueda guardada puede tener un resumen con IA, diario o semanal, en cualquiera de los siete idiomas indicados más abajo. Desactivarlo mantiene la alerta básica en funcionamiento.
- Un resumen solo se genera cuando alguien lo pide: el botón **Obtener resumen con IA** de la página de alertas (o `POST /api/alerts/{id}/digests`) cubre el último día o la última semana completos de la búsqueda guardada. Se genera una vez en la cola, se muestra en la página y se envía por correo; pedir de nuevo el mismo periodo devuelve la misma edición sin volver a llamar al modelo. Cada cuenta puede hacer 20 solicitudes por hora.
- El backend selecciona los cambios que coincidieron con la búsqueda guardada en el periodo del informe, los cuenta y los ordena según los criterios de la búsqueda (por ejemplo, un centro que empieza a reclutar en un país que la búsqueda vigila queda por encima de un cambio de fecha). El modelo solo redacta un breve resumen factual de cada cambio a partir de los hechos registrados.
- Cada resumen muestra la búsqueda guardada, el periodo, el número de actualizaciones coincidentes, los cambios más relevantes con el motivo de la coincidencia y, para cada estudio, su número NCT, la fecha de actualización en el registro y el enlace a ClinicalTrials.gov (que el servidor construye a partir del número NCT validado). Los datos ausentes se indican como ausentes, y el resumen avisa cuando solo enumera las actualizaciones más relevantes.
- Al modelo solo se envían datos públicos del registro: ningún dato de la cuenta, dirección de correo ni nota del usuario. Su respuesta debe ser JSON vinculado a los cambios solicitados; se rechazan los resúmenes con enlaces, con otros números NCT o con afirmaciones sobre elegibilidad, tratamiento o eficacia.
- Cuando la IA está desactivada, falla tras un número limitado de reintentos o devuelve una salida no válida, el resumen usa un texto factual construido a partir de los cambios registrados, y la edición registra el motivo (`ai_disabled`, `provider_error`, `invalid_output`).
- Cada texto de resumen se almacena en caché por versión del cambio, idioma y versión del prompt, y lo reutilizan todos los suscriptores; la relevancia se calcula por búsqueda guardada.
- Cada edición tiene una identidad estable (destinatario o equipo, búsqueda guardada y periodo) y una fila de entrega por destinatario, de modo que las repeticiones del planificador y los reintentos de jobs no envían nada dos veces. El acceso de pago y la pertenencia al equipo se vuelven a comprobar antes del envío.
- Hay dos ediciones de ejemplo con datos sintéticos en `/digests/samples`, accesibles sin cuenta.

### Equipos (Team AI)

- Un suscriptor de Team AI es propietario de un equipo, con una única suscripción. El propietario invita por correo a usuarios registrados, que solo se unen si aceptan.
- Los miembros ven las búsquedas guardadas compartidas y los informes de resúmenes del equipo, y eligen si reciben por correo los resúmenes del equipo. Solo el propietario modifica el equipo, sus miembros y sus búsquedas compartidas. Todas las rutas de equipo comprueban la pertenencia.
- Cuando termina la suscripción Team AI del propietario, las búsquedas compartidas y los informes se pausan; los resúmenes con IA propios de un miembro dependen de su propio plan.

### Cuentas, planes y facturación

- Registro con confirmación por correo, inicio de sesión con JWT, renovación del token, cierre de sesión, restablecimiento de contraseña y cambios de perfil y de contraseña.
- Roles y permisos aplicados en todas las rutas protegidas: `view_clinical_trials`, `create_alerts`, `manage_users`, `manage_plans`, `manage_roles` y `manage_imports`.
- Planes, en dólares estadounidenses:

  | Plan | Precio | Incluye |
  |---|---|---|
  | Free | $0 | Búsqueda, filtros, detalles de los estudios, historial de cambios, búsquedas guardadas y alertas básicas por correo |
  | Pro AI | $19 al mes | Resúmenes con IA de sus propias búsquedas guardadas |
  | Team AI | $99 al mes por equipo | Búsquedas guardadas compartidas, resúmenes con IA compartidos y una página de informe para cada resumen del equipo |

- Las cuentas nuevas empiezan en Free, sin periodo de prueba.
- Planes de pago mediante Stripe con Laravel Cashier: Stripe Checkout para la primera suscripción, cambio entre Pro AI y Team AI con prorrateo, cancelación al final del periodo, reanudación y el portal del cliente de Stripe. Los webhooks de Stripe mantienen sincronizado el plan de la cuenta. Tras una cancelación, las funciones de pago se mantienen hasta el final del periodo pagado.
- Basic, Pro y Enterprise son planes heredados. Ya no se venden y no dan acceso a funciones de IA; las suscripciones existentes a ellos, sus precios y sus clientes de Stripe se dejan como están, y sus suscriptores pueden seguir cancelando, reanudando, usando el portal del cliente o pasar a un plan actual.

### Aplicación web

Una aplicación de una sola página en Vue 3 servida por Laravel: páginas de búsqueda y de estudio, alertas con sus coincidencias y la configuración del resumen con IA, informes de resúmenes con IA, resúmenes de ejemplo, equipos (miembros, invitaciones y búsquedas compartidas), cuenta y plan, y administración de usuarios, planes, roles e importaciones. Todas las páginas usan las utilidades de Tailwind CSS 4 y funcionan en el móvil: en pantallas pequeñas, el menú y los filtros de búsqueda se abren como paneles.

Los visitantes ven un sitio público: inicio (`/`), precios (`/pricing`, leídos de la tabla de planes), fuentes de datos (`/sources`: cada registro del que se pueden importar estudios, con su licencia y atribución en el idioma del lector), términos de uso (`/terms`), política de privacidad (`/privacy`) y política de cookies (`/cookies`), en todos los idiomas. Los documentos legales tienen secciones para la UE/EEE, el Reino Unido, Brasil, Estados Unidos, Canadá, Japón, Corea del Sur, China continental, Taiwán y Latinoamérica hispanohablante; cada idioma presenta primero su propia jurisdicción en la sección de ley aplicable de los términos, con sus vías locales de protección del consumidor. Nombran al operador a partir de los ajustes `LEGAL_*` (ver `config/legal.php`). El registro exige aceptarlos; la versión aceptada (`legal.version`) y la hora se guardan en la cuenta. Un aviso de cookies pregunta antes de usar cualquier almacenamiento opcional del navegador (el idioma y el tema de color claro, oscuro o del sistema recordados en el dispositivo), y una señal Global Privacy Control cuenta como rechazo. La fuente Public Sans la sirve la propia aplicación, así que las páginas no cargan nada de terceros. La página de inicio muestra ilustraciones SVG, vistas previas del producto dibujadas con datos sintéticos, imágenes decorativas generadas con IA (`public/images/`) y capturas de la aplicación (`public/images/screenshots/`, que se regeneran con `E2E_BASE_URL=<servidor de QA> node scripts/capture-screenshots.mjs` contra una base de QA con datos sintéticos). Las secciones se animan con AOS al aparecer en pantalla, salvo cuando el visitante prefiere menos movimiento.

### Idiomas

La aplicación web, los mensajes de la API, los correos y los resúmenes con IA están disponibles en inglés (el idioma predeterminado), portugués de Brasil, español, chino simplificado, chino tradicional, japonés y coreano.

- La aplicación web se abre en el idioma del navegador cuando está disponible (si no, en inglés) y tiene un menú de idioma en la cabecera, en las páginas de inicio de sesión y en la página de la cuenta. Las fechas, los números y los precios siguen el idioma elegido.
- Cada cuenta guarda su idioma (`locale`): se define en el registro y se cambia con el menú o con `PUT /api/account/locale`. Los correos (confirmación, restablecimiento de contraseña, alertas, invitaciones a equipos) usan el idioma del destinatario; un resumen con IA usa el idioma elegido para su búsqueda guardada.
- La API responde en el idioma de la cabecera `Accept-Language`, que la aplicación web siempre envía, y recurre al inglés en su defecto. La respuesta incluye `Content-Language`.
- Los datos del registro (títulos de los estudios, resúmenes, afecciones, centros) se mantienen en el idioma del registro. En la página de un estudio, el lector puede pedir una traducción automática del título, el resumen, las afecciones y los criterios de elegibilidad al idioma de la interfaz y volver al original cuando quiera. Es gratuita para todas las cuentas, se marca como traducción automática (el original sigue siendo la referencia), se guarda y se comparte con todos los lectores de ese idioma, y se rehace cuando cambia el texto del registro. Funciona con un [LibreTranslate](https://github.com/LibreTranslate/LibreTranslate) propio (AGPL-3.0) en el contenedor `translator`: inícielo con `docker-compose --profile translation up -d translator` y defina `TRANSLATION_ENABLED=true`. Las traducciones nuevas tienen un límite por cuenta (`TRANSLATION_PER_USER_PER_HOUR`, 30) y los criterios de elegibilidad largos se cortan en `TRANSLATION_MAX_CHARS` (20000 caracteres por estudio).

Las traducciones están en `lang/<locale>/` y `lang/<locale>.json` para el backend y en `resources/js/i18n/locales/` para la aplicación web. El inglés es la fuente: las pruebas fallan cuando a otro idioma le falta una clave o un marcador de posición.

> Los datos de los estudios proceden de un registro público. No constituyen consejo médico, ni una recomendación de tratamiento, ni una decisión sobre quién puede participar en un estudio.

## Stack

Versiones instaladas el 2026-11-23. Las restricciones están en `composer.json` y `package.json`.

| Capa | Tecnología |
|---|---|
| Lenguaje y framework | PHP 8.6, Laravel 13.43 |
| Base de datos | MySQL 8.4 LTS (datos, búsqueda de texto completo, cola y sesiones) |
| Caché | Redis 8.10 mediante Predis 3.7 (caché, limitación de tasa, lista negra de JWT) |
| Autenticación | JWT con `tymon/jwt-auth` 2.3 |
| Facturación | Stripe mediante Laravel Cashier 16.11 |
| Cliente HTTP | Guzzle 8.6 (cliente HTTP de Laravel) para la API de ClinicalTrials.gov |
| Correo | Laravel Mail y notificaciones (`MAIL_MAILER`; SMTP hacia Mailpit en desarrollo local, con la bandeja de entrada en `http://localhost:8025`) |
| Aplicación web | Vue 3.5, Vue Router 5.5, Pinia 4.1, TypeScript 7.0, Tailwind CSS 4.3, Font Awesome 7.3 Free, flag-icons 7.6, AOS 2.3 (animaciones al desplazarse), Public Sans (servida desde `public/fonts/`) |
| Build del front-end | Vite 8.3, `laravel-vite-plugin` 3.2, `@vitejs/plugin-vue` 6.0 |
| Pruebas y calidad de PHP | PHPUnit 13.4, Mockery 1.6, Faker 1.24, Collision 8.9, Laravel Pint 1.32, Ignition 2.13 (páginas de error) |
| Pruebas y calidad del front-end | Vitest 5.1, Vue Test Utils 2.6, jsdom 31, `vue-tsc` 3.3 (sobre `@typescript/typescript6` 6.0) |
| Herramientas | Composer 2.11, Node.js 26, npm 12.2.3, Laravel Tinker 3.2 |
| Contenedores | Docker Compose: PHP-FPM, worker de cola, worker de importación, planificador, MySQL, Redis, nginx 1.30, Node.js (Vite) |
| CI | GitHub Actions |
| IA | Cualquier API de chat completions compatible con OpenAI, mediante el cliente HTTP de Laravel (opcional) |
| Servicios externos | API v2 de ClinicalTrials.gov, Stripe, un proveedor de IA compatible con OpenAI, PubMed (enlaces por PMID) |

Laravel Breeze 2.4 y Laravel Sail 1.71 están instalados como dependencias de desarrollo procedentes del esqueleto de Laravel, pero no se usan: la aplicación tiene su propio front-end en Vue y se ejecuta con su propio archivo de Docker Compose. TypeScript 7 comprueba los archivos `.ts`. Su compilador nativo ya no tiene la API de JavaScript que necesita `vue-tsc`, así que `npm run typecheck:vue` ejecuta `vue-tsc` sobre el paquete oficial de TypeScript 6, `@typescript/typescript6` (`scripts/vue-tsc.cjs`), para comprobar los archivos `.vue`; `npm run typecheck` ejecuta ambos. Redis usa Predis porque la extensión phpredis todavía no compila en PHP 8.6. `package.json` sustituye `glob` y `minimatch` por versiones corregidas, porque `@vue/test-utils` sigue dependiendo de versiones vulnerables.

## Inicio rápido

### Requisitos

- Docker y Docker Compose
- Los puertos `8000` (web), `3306` (MySQL), `5173` (Vite) y `8025` (Mailpit) libres en el host, u otros puertos definidos en `.env` (`APP_PORT`, `FORWARD_DB_PORT`, `VITE_PORT`, `FORWARD_MAILPIT_UI_PORT`)

### Levantar el stack

```sh
cp .env.example .env
docker-compose up -d --build
docker-compose exec app php artisan db:seed
docker-compose exec app php artisan clinicaltrials:fetch --max-pages=1
```

`.env.example` ya contiene los valores de base de datos que usa `docker-compose.yml`. Al arrancar, el contenedor `app` espera a MySQL, ejecuta `composer install` cuando el volumen Docker `vendor` está vacío o cambió `composer.lock` (las dependencias PHP viven en ese volumen y no en el bind mount, lo que mantiene rápidas las peticiones en Docker Desktop; la carpeta `vendor/` del host no se actualiza, así que ejecuta `composer install` también allí si tu editor la usa), genera `APP_KEY` y `JWT_SECRET` cuando están vacíos y ejecuta las migraciones. Los contenedores `queue` y `scheduler` ejecutan los jobs encolados y la programación diaria, `redis` aloja la caché y el contenedor `node` ejecuta el servidor de desarrollo de Vite.

Abra `http://localhost:8000` e inicie sesión con el administrador creado por el seeder, `admin@admin.com` / `password`. Estas credenciales son solo para desarrollo local. Todo correo que envía la aplicación (confirmación, restablecimiento de contraseña, alertas, resúmenes, invitaciones) llega a la bandeja de entrada de Mailpit en `http://localhost:8025`, no a un buzón real.

`--max-pages=1` importa una primera página de 100 estudios. Sin esa opción, la primera ejecución lee todo el registro, lo que tarda horas.

Para compilar la aplicación web en lugar de ejecutar el servidor de desarrollo: `docker-compose run --rm node npm run build`.

### Configuración de otros registros

Defina `REGISTRY_CONTACT` en `.env` con una URL o dirección de correo electrónico con la que los operadores de los registros puedan contactarle; las importaciones por descarga o página web no se ejecutan sin ella. Tras obtener cambios en el `Dockerfile` (instala `poppler-utils` para los registros en PDF), reconstruya la imagen con `docker-compose up -d --build`. Después importe un registro cada vez, por ejemplo `docker-compose exec app php artisan clinicaltrials:fetch --source=isrctn --max-pages=1`.

La página **Acceso a los registros** del panel de administración indica, para cada registro, lo que aún falta (una clave, un permiso por escrito, una confirmación del uso de pago), a quién contactar y los pasos a seguir. Los registros que necesitan una clave del operador la leen de `REGISTRY_<KEY>_SERVICE_KEY` o `REGISTRY_<KEY>_API_KEY` (consulte `.env.example`). Los registros que necesitan permiso por escrito permanecen desactivados hasta que se registra con `REGISTRY_PERMISSION_<KEY>=true`; establézcalo solo después de que el registro lo haya concedido por escrito.

### Configuración de la facturación

La búsqueda y las alertas básicas funcionan sin Stripe. Configure la facturación y pruebe todos los flujos primero en un sandbox de Stripe (modo de prueba); las claves live van al final.

**Sandbox (modo de prueba)**

1. En el Dashboard de Stripe, cree un sandbox y copie sus claves de prueba (`pk_test_…`, `sk_test_…`) en `STRIPE_KEY` y `STRIPE_SECRET` de `.env`. Nunca las incluya en un commit.
2. Ejecute `docker-compose exec app php artisan billing:create-test-prices`. Crea en el sandbox los precios mensuales en USD de Pro AI ($19.00) y Team AI ($99.00) una sola vez (una segunda ejecución los encuentra por su lookup key), rechaza una clave live y muestra las líneas `STRIPE_PRICE_PRO_AI` y `STRIPE_PRICE_TEAM_AI` para poner en `.env`.
3. Ejecute `docker-compose exec app php artisan billing:check-prices`. Copia los IDs a los planes y comprueba que cada precio está activo y cobra cada mes el importe del plan en USD; si no, falla e indica el problema. El checkout realiza la misma comprobación y rechaza un precio que no coincida.
4. Reciba los webhooks con la Stripe CLI: `docker-compose --profile stripe up -d stripe` reenvía a `/stripe/webhook` los eventos que maneja Cashier. Ponga en `STRIPE_WEBHOOK_SECRET` el secreto que muestra `docker-compose --profile stripe run --rm stripe listen --print-secret`.
5. Pruebe con las tarjetas de prueba de Stripe, con cualquier fecha futura y cualquier CVC: `4242 4242 4242 4242` paga, `4000 0025 0000 3155` pide 3-D Secure y `4000 0000 0000 0341` se acepta pero falla en el siguiente cobro (pago fallido). Pruebe el checkout, el cambio entre Pro AI y Team AI, la cancelación, la reanudación y el pago fallido, y compruebe que la suscripción, las funciones de IA y el espacio del equipo siguen cada webhook.
6. En la configuración del sandbox, active el portal del cliente (métodos de pago, facturas, cancelación) y ajuste los recibos y los impuestos que necesite el operador. Deje desactivadas en el portal la pausa y el cambio de correo: la aplicación no tiene estado de pausa y el correo pertenece a la cuenta de la aplicación. Para cobrar impuestos, active Stripe Tax (dirección de origen y registros) y luego defina `BILLING_AUTOMATIC_TAX=true`: Checkout calcula el impuesto, pide la dirección de facturación y acepta un número fiscal. Déjelo en `false` mientras Stripe Tax esté inactivo; si no, Stripe rechaza el checkout. Stripe no ofrece Stripe Tax a cuentas registradas en Brasil. Los precios incluyen impuestos (`billing.tax_behavior` = `inclusive`) y `billing:check-prices` informa de un precio que suma el impuesto aparte.

**Paso a producción**

1. Active la cuenta de Stripe. En modo live, cree los mismos productos y precios y repita la configuración del portal, los recibos y los impuestos: nada se copia del sandbox.
2. Sustituya `STRIPE_KEY`, `STRIPE_SECRET`, `STRIPE_PRICE_PRO_AI` y `STRIPE_PRICE_TEAM_AI` por los valores live y vuelva a ejecutar `billing:check-prices`.
3. Cree el webhook de producción con `docker-compose exec app php artisan cashier:webhook --url=https://<your-host>/stripe/webhook` (eventos de Cashier) y ponga su secreto en `STRIPE_WEBHOOK_SECRET`. La Stripe CLI es solo para desarrollo local.
4. Haga una compra con una tarjeta real, compruebe el flujo completo y reembólsela.

Suscripciones existentes: la migración `2026_11_24_000001_add_free_and_ai_plans` marca Basic, Pro y Enterprise como heredados sin cambiar sus precios, los IDs de precio de Stripe, las suscripciones ni los clientes. Un suscriptor de un plan heredado lo conserva, facturado como antes, sin funciones de IA. Mantenga definido el `stripe_price_id` de los planes heredados (página Planes en Administración) para que los webhooks sigan asociándose a sus suscripciones; no hace falta asignar nada a los planes nuevos. Las cuentas que seguían dentro del antiguo periodo de prueba de 14 días al registrarse ahora usan Free.

### Configuración de la IA

Los resúmenes con IA funcionan sin proveedor: en ese caso usan el resumen factual. Para que los textos los redacte un modelo, defina en `.env`:

```sh
AI_DIGESTS_ENABLED=true
AI_BASE_URL=https://api.openai.com/v1   # any OpenAI-compatible API
AI_API_KEY=...                          # server-side only
AI_MODEL=...                            # a model name the provider accepts
# Checked with Z.ai GLM: AI_BASE_URL=https://api.z.ai/api/paas/v4 and AI_MODEL=glm-5.3
```

Límites: `AI_TIMEOUT` (segundos, 30), `AI_RETRIES` (2) y `AI_RETRY_SLEEP_MS` (2000), `AI_MAX_INPUT_CHARS` (12000 caracteres por solicitud), `AI_MAX_OUTPUT_TOKENS` (1200) y `AI_DIGEST_MAX_ITEMS` (10 estudios por resumen). El log registra el estado, la duración, los aciertos de caché y el número de tokens de cada resumen, nunca la clave de la API ni la entrada y salida del modelo. Los operadores ven la generación de cada edición (`ai`, `partial` o `fallback`) y el motivo de la alternativa en `GET /api/admin/digests`.

Los resúmenes con IA no se programan, así que el modelo solo se llama para los resúmenes que alguien pidió. El contenedor `queue` genera y envía el resumen solicitado. Un operador todavía puede encolar a mano todas las ediciones de un periodo con `php artisan digests:dispatch daily|weekly`.

### Probarlo en local

1. Inicie sesión como el administrador del seeder e importe una página de estudios (ver arriba).
2. Cree una alerta en la página Alertas: funciona en Free. Su sección de resumen con IA muestra los resúmenes de ejemplo y la acción para mejorar el plan.
3. Abra `http://localhost:8000/digests/samples` para ver las dos ediciones de ejemplo.
4. Sin Stripe, asigne manualmente un plan a una cuenta en Tinker para probar las pantallas de pago, por ejemplo con una fila local en `subscriptions` con `stripe_status` `active` y el `plan_id` de Pro AI o de Team AI. Después active un resumen con IA, ejecute otra importación y pulse **Obtener resumen con IA** en la página de alertas (cubre ayer o la semana pasada) o ejecute `php artisan digests:dispatch daily --end=tomorrow` (así el periodo incluye el día de hoy); con `MAIL_MAILER=log`, el correo del resumen se escribe en `storage/logs/laravel.log` y el informe aparece en la página Resúmenes con IA.

## API

Todas las rutas están bajo `/api` y devuelven JSON. Las rutas protegidas requieren `Authorization: Bearer <access_token>`.

| Método | Ruta | Acceso | Descripción |
|---|---|---|---|
| `POST` | `/auth/register` | pública | Crea una cuenta (`locale` opcional; si no, el idioma de la solicitud); devuelve un token (201); `accept_terms` debe aceptarse |
| `POST` | `/auth/login` | pública, 5 intentos por minuto | Token, o HTTP 401 si las credenciales no son válidas |
| `POST` | `/auth/refresh` | token | Token nuevo |
| `POST` | `/auth/logout` | token | Invalida el token (204) |
| `GET` | `/auth/me` | token | Usuario actual, roles, permisos y resumen de facturación |
| `POST` | `/auth/forgot-password` | pública | Envía por correo un enlace de restablecimiento |
| `POST` | `/auth/reset-password` | pública | Define una contraseña nueva con el token recibido por correo |
| `GET` | `/auth/verify-email/{user}/{hash}` | enlace firmado | Confirma el correo y redirige a la aplicación web |
| `POST` | `/auth/email/verification-notification` | token | Vuelve a enviar el enlace de confirmación |
| `PUT` | `/account/profile`, `/account/password` | token | Cambia el nombre y el correo, o la contraseña |
| `PUT` | `/account/locale` | token | Cambia el idioma de la cuenta (`locale`: `en`, `pt_BR`, `es`, `zh_CN`, `zh_TW`, `ja`, `ko`) |
| `GET` | `/trials` | `view_clinical_trials` | Búsqueda, un resultado por estudio, cada uno con su `registry`, su `registry_url` y la `attribution` que exigen sus condiciones; filtros más abajo (incluido `source[]`, la clave de un registro), `sort`, `page`, `per_page` (hasta 100) |
| `GET` | `/trials/{nct_id}` | `view_clinical_trials` | Estudio con todas sus listas relacionadas, sus `identifiers` normalizados y sus otros registros (`also_registered_as`, o `duplicate_of` para una entrada mostrada bajo otra) |
| `GET` | `/trials/{source}/{source_id}` | `view_clinical_trials` | Cualquier estudio por la clave del registro (por ejemplo `umin`) y su identificador en él, con el mismo contenido que la fila anterior. La aplicación web la usa para los registros sin número NCT. |
| `GET` | `/trials/{source}/{source_id}/translations/{locale}` | `view_clinical_trials` | La traducción automática guardada del texto del estudio a `locale` (p. ej. `pt_BR`); 404 cuando no hay una para el texto actual |
| `POST` | `/trials/{source}/{source_id}/translations/{locale}` | `view_clinical_trials` | Traduce el texto del estudio a `locale` y lo guarda (gratis, con límite por hora); `same_language: true` cuando ya está en ese idioma; 503 cuando la traducción está desactivada o el traductor no responde |
| `GET` `POST` | `/alerts` | `create_alerts`, correo confirmado | Lista o crea búsquedas guardadas; `team_id` para las compartidas de un equipo (el propietario crea, los miembros listan) |
| `GET` `PATCH` `DELETE` | `/alerts/{id}` | propietario; los miembros del equipo pueden leer las compartidas | Lee, modifica o elimina una búsqueda guardada, incluidos `ai_digest_enabled`, `ai_digest_frequency` (`daily`, `weekly`) y `ai_digest_language` (`en`, `pt_BR`, `es`, `zh_CN`, `zh_TW`, `ja`, `ko`) |
| `GET` | `/alerts/{id}/matches` | propietario, miembros del equipo | Estudios que coincidieron |
| `POST` | `/alerts/{id}/digests` | propietario, miembros del equipo; Pro AI o Team AI | Pide el resumen con IA del último día o semana completos: 202 con la edición `pending` mientras se genera, 200 cuando ya está `generated` o `empty`; el mismo periodo devuelve siempre la misma edición. 422 si la búsqueda guardada está en pausa o su resumen con IA está desactivado; 20 solicitudes por hora |
| `GET` | `/plans` | pública | Free, Pro AI y Team AI con precios en USD y funciones |
| `GET` | `/digests/samples` | pública | Dos ediciones de resumen de ejemplo con datos sintéticos |
| `GET` | `/registries` | pública | Registros de los que se pueden importar estudios, con licencia, atribución y enlace a sus términos |
| `GET` | `/legal` | pública | Datos del operador, versión y estado de revisión de los documentos legales |
| `GET` | `/digests`, `/digests/{id}` | correo confirmado; destinatario o miembro del equipo | Ediciones de resúmenes (`?team_id=` para un equipo) y un informe con su contenido |
| `GET` `POST` | `/teams` | correo confirmado | Sus equipos; crear uno (Team AI) |
| `GET` `PATCH` `DELETE` | `/teams/{id}` | miembro (lectura), propietario (modificar, eliminar) | Un equipo con sus miembros |
| `PATCH` | `/teams/{id}/membership` | miembro | Recibir o no por correo los resúmenes del equipo |
| `POST` `DELETE` | `/teams/{id}/invitations`, `/teams/{id}/invitations/{invitation}` | propietario | Invita por correo a un usuario registrado; retira una invitación |
| `DELETE` | `/teams/{id}/members/{user}` | propietario, o el propio miembro para salir | Elimina a un miembro |
| `GET` `POST` | `/team-invitations`, `/team-invitations/{id}/accept`, `/team-invitations/{id}/decline` | el usuario invitado | Invitaciones dirigidas a su correo; aceptar o rechazar |
| `GET` | `/billing` | correo confirmado | Plan efectivo y suscripción |
| `POST` | `/billing/plan` | correo confirmado | Elige un plan; devuelve `checkout_url` cuando hace falta un pago |
| `POST` | `/billing/cancel`, `/billing/resume` | correo confirmado | Cancela al final del periodo, o mantiene la suscripción |
| `GET` | `/billing/portal` | correo confirmado | URL del portal del cliente de Stripe |
| `GET` `PATCH` | `/admin/users`, `/admin/users/{id}` | `manage_users` | Lista usuarios; cambia roles y plan |
| `GET` `POST` `PATCH` `DELETE` | `/admin/plans`, `/admin/plans/{id}` | `manage_plans` | Todos los planes, incluidos los heredados; gestión de planes |
| `GET` `PUT` | `/admin/roles`, `/admin/permissions`, `/admin/roles/{id}/permissions` | `manage_roles` | Gestión de los permisos de los roles |
| `GET` `POST` | `/admin/imports` | `manage_imports` | Ejecuciones de importación; encola una importación (202) |
| `GET` | `/admin/digests` | `manage_imports` | Ediciones de resúmenes con estado, generación, motivo de la alternativa y métricas (sin contenido) |
| `GET` | `/admin/registries` | `manage_imports` | Por registro: lo que falta para usar sus datos (`status`: `active`, `confirmation_advised`, `paid_use_unconfirmed`, `needs_key`, `needs_permission`), a quién contactar, qué ajustes cambiar y si cada uno está definido (nunca su valor), su licencia y su última importación; además, los registros que todavía no se pueden importar. Se muestra en la aplicación web en Administración > Acceso a los registros |
| `GET` | `/admin/trial-links` | `manage_imports` | Enlaces entre entradas que comparten un identificador de registro; `status` = `conflict` (predeterminado), `auto`, `confirmed` o `rejected` |
| `PATCH` | `/admin/trial-links/{id}` | `manage_imports` | Confirma o rechaza un enlace (`status`: `confirmed` o `rejected`); las entradas se reagrupan |

Filtros de búsqueda: `q`, `condition`, `keyword`, `mesh_term`, `sponsor`, `country`, `city`, `status[]`, `phase[]`, `study_type[]`, `has_results`, `start_date_from`/`_to`, `first_posted_from`/`_to`, `last_update_from`/`_to`, y `latitude` + `longitude` + `radius_km`. `sort` acepta `-last_update_post_date` (predeterminado), `last_update_post_date`, `±start_date`, `±study_first_post_date`, `±brief_title` y `relevance`.

Un token ausente o no válido devuelve 401; la falta de permisos o los registros de otro usuario o equipo, 403; una función de pago sin el plan correspondiente (resúmenes con IA, espacio de equipo), 402; el límite de búsquedas guardadas, 403; y una entrada no válida, 422 con los errores por campo.

```sh
TOKEN=$(curl -s -X POST http://localhost:8000/api/auth/login -H "Content-Type: application/json" \
  -d '{"email":"admin@admin.com","password":"password"}' | jq -r .access_token)

curl "http://localhost:8000/api/trials?condition=asthma&status[]=RECRUITING&country=Brazil" \
  -H "Authorization: Bearer $TOKEN" -H "Accept: application/json"
```

## Cómo funciona

```text
Import:  scheduler → ImportClinicalTrialsJob → ClinicalTrialImporter
           → ClinicalTrialsGovClient (pages, retries) → StudyMapper → ClinicalTrialSynchronizer (one transaction per study)
           → ClinicalTrialsImported event → MatchAlertsJob → AlertMatcher → AlertNotifier (email)
Digests: user request (POST /alerts/{id}/digests) → DigestRequester → GenerateDigestJob → DigestGenerator (identity, lock, entitlement)
           → DigestBuilder (DigestRanker, ChangeSummarizer → AiProvider or factual text) → DigestDeliverer (email)
API:     nginx → PHP-FPM (Laravel) → routes/api.php → Form Request → controller → service
Web app: Laravel serves resources/views/app.blade.php → Vue 3 + Vue Router + Pinia → /api
```

- `app/Services/ClinicalTrials/Import/` contiene la importación. Cada registro es un `RegistrySource` (`app/Services/Registries/`) con un `StudyRegistryClient` y un `StudyPayloadMapper`; `clinicaltrials:fetch --source=<key>` elige uno (`clinicaltrials_gov` de forma predeterminada) y cada registro mantiene su propio cursor incremental. El mapper es una función pura del contenido recibido y el sincronizador se encarga de la persistencia.
- `app/Services/Registries/` contiene la lista de registros (`SourceRegistry`), la normalización de identificadores (`IdentifierParser`) y la deduplicación (`DuplicateLinker`, que se ejecuta en la transacción de cada estudio). `Fetching/RegistryFetcher` es la única vía por la que los importadores acceden a un registro; `Parsing/` contiene los lectores de HTML, CSV, XLSX, texto de PDF y tablas de ancho fijo; `Sources/<Registro>/` contiene cada importador (origen con su revisión legal, cliente, mapeador).
- `app/Services/ClinicalTrials/Search/` construye la búsqueda a partir de pequeñas clases `TrialFilter` registradas en `AppServiceProvider`. Las alertas reutilizan los mismos criterios y filtros.
- `app/Services/ClinicalTrials/Changes/` contiene los hechos monitorizados de un estudio y el `ChangeDetector` puro que los compara.
- `app/Services/Alerts/` aplica el límite de búsquedas guardadas, cruza las importaciones con las alertas y envía los correos. `app/Services/Billing/` contiene las reglas de los planes y `Entitlements`; a Stripe se accede mediante la interfaz `SubscriptionGateway`. `app/Services/Teams/` gestiona los equipos y las invitaciones.
- `app/Services/Digests/` construye los resúmenes; al modelo se accede mediante la interfaz `AiProvider` (`OpenAiCompatibleProvider`).
- `app/Http/` mantiene los controladores ligeros: los Form Requests validan, los servicios deciden y los API Resources dan forma al JSON.
- El stack de Docker tiene ocho servicios: `app` (PHP 8.6 FPM), `queue`, `importer` (importaciones de los registros), `scheduler`, `mysql` (MySQL 8.4), `redis` (Redis 8.10, el almacén de caché, que también usan el limitador de tasa y la lista negra de JWT), `nginx` y `node` (Node.js 26 y Vite). Laravel se comunica con Redis mediante Predis (`REDIS_CLIENT=predis`), porque la extensión phpredis todavía no compila en PHP 8.6.

## Desarrollo

```sh
docker-compose exec app php artisan test
docker-compose exec app php artisan test --coverage-clover=storage/app/coverage.xml --coverage-text
docker-compose exec app php scripts/check-coverage.php storage/app/coverage.xml 80
docker-compose exec app ./vendor/bin/pint --test
docker-compose run --rm node npm run typecheck
docker-compose run --rm node npm test
docker-compose exec app php artisan registries:check-health
npm run test:e2e:install
npm run test:e2e
npm run test:performance
```

Para las pruebas locales de navegador, apunta `E2E_BASE_URL` a un servidor QA separado y usa una base distinta de `clinical_saas_test`, reservada a PHPUnit. Antes de cargar los datos, configura `STRIPE_PRICE_PRO_AI=price_e2e_pro_ai` y `STRIPE_PRICE_TEAM_AI=price_e2e_team_ai`; son IDs sintéticos y Playwright intercepta el checkout. Ejecuta `DatabaseSeeder` y después `QualityGateSeeder`. La suite usa un worker y el navegador en inglés. Los fallos de CI guardan trazas, capturas y el log del servidor en `playwright-failures` (7 días). La suite se ejecuta en CI y pasó en main.

Si proporcionas la configuración QA mediante variables de entorno, inicia el servidor con `php artisan serve --no-reload` para que el proceso HTTP conserve esa configuración.

La comprobación de salud realiza una lectura mínima con los adaptadores configurados, valida la estructura y no guarda estudios. El workflow [registry-health.yml](.github/workflows/registry-health.yml) se ejecuta a las 00:00 y 12:00 UTC y también admite ejecuciones manuales. El job define `CACHE_STORE=array` porque no tiene un servicio Redis y `.env.example` apunta la caché al host `redis`. El job instala `poppler-utils` para los registros en PDF. Una fuente con un fallo conocido del registro figura con su motivo en `registries.health.degraded` (`config/registries.php`; TFDA desde el 2026-12-14, Health Canada desde el 2026-12-04): se sigue comprobando, su fallo se informa con `"outcome":"degraded"` y el motivo en `known_issue`, y no hace fallar la ejecución. CI publica `storage/app/coverage.xml` y ejecuta una puerta del 80 % para la cobertura PHP de líneas, métodos y clases; el CI en main (ejecución 46685531942) midió 94,19 %, 81,20 % y 90,74 %, por lo que las tres puertas de backend ya se superan. La cobertura de funciones web se informa por separado en `coverage/web/index.html`.

Playwright y k6 deben usar únicamente un entorno QA desechable. Los workflows E2E y de rendimiento cargan datos sintéticos en un servicio MySQL aislado; no ejecutes `QualityGateSeeder` en producción. Instala k6 antes de `npm run test:performance`. GitHub Actions está configurado para guardar el resumen semanal de rendimiento como artefacto `performance-baseline` (lunes a las 05:00 UTC, o a mano). Esa ejecución todavía no ha ocurrido.

- Las pruebas de PHP se ejecutan en una base de datos MySQL dedicada, `clinical_saas_test`, que crea `docker/mysql/init/` cuando se crea por primera vez el volumen de MySQL. Para un volumen existente, créela una vez: `docker-compose exec mysql mysql -uroot -proot -e "CREATE DATABASE clinical_saas_test; GRANT ALL ON clinical_saas_test.* TO 'clinical_user'@'%';"`.
- Las pruebas de importación usan `Http::fake()` con una respuesta de la API grabada en `tests/Fixtures/`; las pruebas de facturación usan `Tests\Fakes\FakeSubscriptionGateway` y las de resúmenes `Tests\Fakes\FakeAiProvider`, con el correo simulado. `tests/Feature/Mail/EmailContentTest.php` envía cada correo por el mailer `array` en los siete idiomas y comprueba el asunto, el cuerpo, los enlaces y la plantilla de correo traducida. Las pruebas nunca llaman a ClinicalTrials.gov, a Stripe ni a un proveedor de IA.
- GitHub Actions: `.github/workflows/packages.yml` audita los archivos lock de Composer y npm (insignia *packages*), y `.github/workflows/ci.yml` ejecuta Pint, las pruebas PHP, el chequeo de tipos, las pruebas Vue y el build en pushes y pull requests a `main`, tags y ejecuciones manuales. `.github/workflows/security.yml` ejecuta CodeQL, Semgrep, Gitleaks y auditorías de dependencias; `registry-health.yml` comprueba las fuentes dos veces al día; `performance.yml` registra una línea base semanal con k6. Las ramas fluyen de `dev` a `hom` y a `main`. El 2026-12-01, el lock corregido de Symfony 8.1 superó `composer audit` y `npm audit`; CI (ejecución 46700146269), Packages (ejecución 46700146112) y Security (ejecución 46700146046) pasaron en main. El 2026-12-06 `minimatch` 11.0.10 resolvió un nuevo aviso de `npm audit` (GHSA-3924-r96c-gp9w); CI (ejecución 47615965422), Packages (ejecución 47615965413) y Security (ejecución 47615965300) pasaron en main.

El esquema se define únicamente mediante las migraciones de `database/migrations/`. Añada una migración nueva para cada cambio de esquema; no edite migraciones que ya se hayan ejecutado. `database/schema/mysql-schema.sql` es una instantánea de esas migraciones: en una base de datos vacía, `php artisan migrate` la carga y luego ejecuta solo las migraciones más recientes, lo que reduce la preparación de la base de pruebas en Docker Desktop de unos 7 minutos a alrededor de 1,5. No contiene datos, así que una instalación nueva sigue necesitando `php artisan db:seed` para planes, roles y permisos. La imagen de la aplicación incluye el cliente MySQL 8.4 de Oracle para cargarla. Después de añadir migraciones, actualícela desde la base de pruebas: `docker-compose exec -e DB_DATABASE=clinical_saas_test app php artisan schema:dump`.

## Estructura del proyecto

```text
app/
  Console/Commands/      clinicaltrials:fetch, trials:reconcile-duplicates, alerts:send-digests, digests:dispatch, billing:check-prices, billing:create-test-prices
  Enums/                 statuses, phases, permissions, alert and digest frequency, team role
  Http/                  Controllers/Api (and Admin/), Requests/, Resources/, Middleware/
  Jobs/, Events/, Listeners/, Notifications/, Policies/
  Models/                User, Role, Permission, Plan, Subscription, Alert, AlertMatch, ImportRun,
                         Team, TeamMember, TeamInvitation, Digest, DigestItem, DigestDelivery, ChangeSummary
  Models/ClinicalTrials/ ClinicalTrial, its related lists and ClinicalTrialChange
  Services/              Auth/, ClinicalTrials/{Import,Search,Changes}, Registries/{Fetching,Parsing,Sources,...},
                         Alerts/, Billing/, Teams/, Digests/, Ai/, Admin/
config/                  clinicaltrials.php, registries.php, billing.php, ai.php, auth.php, jwt.php
lang/                    API, email and digest text per language (en, pt_BR, es, zh_CN, zh_TW, ja, ko)
database/                migrations/, factories/, seeders/
docs/                    logo, registries evaluation
resources/js/            Vue app: pages/, components/, stores/, api/, i18n/ (catalogs per language)
routes/                  api.php, web.php (web app), console.php (schedule)
tests/                   Feature/, Unit/, Fixtures/
```

## Fuente de los datos

Los datos de los estudios proceden de [ClinicalTrials.gov](https://clinicaltrials.gov/), gestionado por la Biblioteca Nacional de Medicina de EE. UU. Los registros describen estudios inscritos y no constituyen consejo médico. Consulte el registro oficial antes de basarse en cualquier detalle de un estudio. Los demás registros se enumeran en [Otros registros](#otros-registros); los datos de cada uno se muestran con su atribución. [docs/registries-evaluation.md](docs/registries-evaluation.md) recoge la revisión legal de cada registro estudiado.

## Licencia

[MIT](LICENSE-MIT).
