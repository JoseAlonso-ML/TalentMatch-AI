> [!IMPORTANT]
> **URL pública de producción (Render):** https://talentmatch-ai-yutz.onrender.com
>
> Aplicación desplegada en **Docker** sobre **Render Free Tier** con base de datos
> **MySQL en Aiven Cloud** (conexión con SSL). Al estar en el plan gratuito, el
> contenedor se suspende tras un periodo de inactividad: la **primera carga puede
> demorar ~50 segundos** mientras el contenedor se despierta (las cargas siguientes
> son inmediatas).
>
> El repositorio incluye `Dockerfile` y `docker-entrypoint.sh` listos para
> **Render + MySQL Cloud con SSL (Aiven / TiDB Cloud)**.

# TalentMatch AI — Segundo avance (Semana 11)

Plataforma web de reclutamiento con **matching inteligente** entre ofertas y postulantes.
Grupo 05 · Aplicaciones Distribuidas I · UNS.

- **Laravel 12 (MVC)** + **MySQL/MariaDB** con migraciones y seeders
- **3 roles**: Administrador, Reclutador, Postulante (login, middleware por rol)
- **CRUD**: empresas, usuarios, ofertas, perfil (experiencia y formación), postulaciones
- **IA real (Google Gemini) con 3 métodos de matching**:
  - `palabras_clave` — línea base local, sin costo ni latencia de red
  - `embeddings` — modelo `gemini-embedding-2` + similitud coseno
  - `llm` — modelo `gemini-3.5-flash-lite` (score + explicación en lenguaje natural)
- **Bitácora de IA**: guarda entrada anonimizada, salida, modelo, parámetros, tiempo y estado; incluye un **gráfico comparativo** (score y tiempo promedio por método, SVG sin dependencias)
- **Flujo real de reclutamiento**: el reclutador dueño de la oferta puede **descargar el CV PDF** del postulante (403 si es de otra empresa)
- **27 pruebas** automatizadas (PHPUnit, **75 aserciones**) y comando de experimento con P@K, R@K, nDCG@K y MRR

## Requisitos
PHP 8.2 o superior (el de XAMPP sirve), MySQL/MariaDB, Composer.

## Instalación
```bash
composer install
cp .env.example .env            # Windows: copy .env.example .env
php artisan key:generate
```
Crear la base de datos vacía `talentmatch_db` (phpMyAdmin o `CREATE DATABASE talentmatch_db;`) y revisar en `.env`:
```
DB_HOST=127.0.0.1        # en Docker: host de tu MySQL Cloud
DB_DATABASE=talentmatch_db
DB_USERNAME=root
DB_PASSWORD=             # en Docker: la clave del proveedor
```
```bash
php artisan migrate --seed       # crea las 10 tablas y los datos sintéticos
php artisan serve                # http://127.0.0.1:8000
```
En Windows con XAMPP también se puede usar `EJECUTAR.bat` (requiere MySQL encendido).

## Activar la IA
Crear una clave gratis en Google AI Studio y ponerla **solo** en el `.env` (nunca en Git):
```
GEMINI_API_KEY=tu_clave
GEMINI_MODEL=gemini-3.5-flash-lite
GEMINI_EMBED_MODEL=gemini-embedding-2
GEMINI_TIMEOUT=180
```
Sin clave la aplicación funciona y solo está disponible la línea base (`palabras_clave`).
Si Google retira un modelo, basta con cambiar su nombre en el `.env`.

## Cuentas de demostración (datos sintéticos)
| Rol | Correo | Contraseña |
|---|---|---|
| Administrador | admin@talentmatch.test | Demo2026! |
| Reclutador | reclutador@techsolutions.test | Demo2026! |
| Reclutador | reclutador@innovafinanzas.test | Demo2026! |
| Postulante | postulante1@demo.test … postulante12@demo.test | Demo2026! |

## Flujo de demostración
1. Entrar como **reclutador** → *Mis ofertas* → *Desarrollador Backend PHP/Laravel*.
2. En **Matching con IA** elegir un método (`palabras_clave`, `embeddings` o `llm`) y pulsar *Calcular ranking*.
3. Abrir el **detalle de una postulación** → *Descargar CV (PDF)* (solo el reclutador dueño de la oferta).
4. Entrar como **administrador** → *Bitácora de IA* para ver el resumen, el **gráfico comparativo** por método, la entrada, salida, modelo y tiempo.

## Pruebas
```bash
# una sola vez: CREATE DATABASE talentmatch_test;
php artisan test
```
Resultado esperado: **27 pruebas, 75 aserciones (100% OK)**.
La API de Gemini se simula con `Http::fake` en las pruebas (no usa clave real ni cuota).

## Experimento
```bash
php artisan talentmatch:experimento --metodos=palabras_clave --k=3
php artisan talentmatch:experimento --metodos=embeddings,llm --k=3 --pausa=4000
```
Resultados en `storage/app/private/experimentos/` (JSON con el resumen y CSV por par oferta–perfil).

## Despliegue en la nube (Docker + Render)
El repositorio incluye:
- `Dockerfile` — `php:8.2-apache` con `pdo_mysql`, `mbstring`, `zip`, `curl`; DocumentRoot en `/public`.
- `docker-entrypoint.sh` — fuerza **LF**, ajusta Apache al puerto `$PORT`, genera caché, ejecuta `migrate --force`, seed inicial y `storage:link`.

Variables de entorno recomendadas en producción:
```
APP_ENV=production
APP_DEBUG=false
APP_URL=https://TU-APP.onrender.com
SESSION_DRIVER=file
CACHE_STORE=file
SESSION_SECURE_COOKIE=true
# MySQL Cloud con TLS
MYSQL_ATTR_SSL_CA=/etc/ssl/certs/ca.pem
DB_SSL_VERIFY=true
```
La app confía en los proxies de Render (`trustProxies(at: '*')`) y fuerza HTTPS cuando
`APP_ENV=production` o `APP_URL` empieza con `https://`, evitando errores 419 de CSRF/sesión.

## Estructura
```
app/Http/Controllers    Auth, Panel, Empresa, Usuario, Oferta, Postulacion, Perfil, BolsaTrabajo, BitacoraIa
app/Http/Middleware     VerificarRol
app/Models              Rol, Empresa, Usuario, Perfil, Experiencia, Formacion, Oferta, Postulacion, IaInteraccion, EvaluacionExperta
app/Services/Matching   MetodoPalabrasClave, MetodoEmbeddings, MetodoLLM, ClienteGemini, ServicioMatching
app/Console/Commands    ExperimentoMatching
database/migrations     4 migraciones (10 tablas)
database/seeders        datos sintéticos + etiquetas de relevancia
resources/views         vistas Blade
tests                   Unit y Feature
Dockerfile              imagen de producción
docker-entrypoint.sh    arranque en contenedor (LF)
```
