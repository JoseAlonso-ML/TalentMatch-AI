# TalentMatch AI — Segundo avance (Semana 11)

Plataforma web de reclutamiento con **matching inteligente** entre ofertas y postulantes.
Grupo 05 · Aplicaciones Distribuidas I · UNS.

- **Laravel 12 (MVC)** + **MySQL** con migraciones y seeders
- **3 roles**: Administrador, Reclutador, Postulante (login, middleware por rol)
- **CRUD**: empresas, usuarios, ofertas, perfil (experiencia y formación), postulaciones
- **IA real (Google Gemini)**: ranking por *embeddings* y por *LLM* con explicación, contra una **línea base** de palabras clave
- **Bitácora de IA**: cada evaluación guarda entrada anonimizada, salida, modelo, parámetros y tiempo
- **25 pruebas** automatizadas (PHPUnit) y comando de experimento con P@K, R@K, nDCG@K y MRR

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
DB_HOST=127.0.0.1        # en Docker: db
DB_DATABASE=talentmatch_db
DB_USERNAME=root
DB_PASSWORD=             # en Docker: root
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
GEMINI_MODEL=gemini-3.5-flash
GEMINI_EMBED_MODEL=gemini-embedding-2
```
Sin clave la aplicación funciona y solo está disponible la línea base. Si Google retira un modelo, basta con cambiar su nombre en el `.env`.

## Cuentas de demostración (datos sintéticos)
| Rol | Correo | Contraseña |
|---|---|---|
| Administrador | admin@talentmatch.test | Demo2026! |
| Reclutador | reclutador@techsolutions.test | Demo2026! |
| Reclutador | reclutador@innovafinanzas.test | Demo2026! |
| Postulante | postulante1@demo.test … postulante12@demo.test | Demo2026! |

## Flujo de demostración
1. Entrar como **reclutador** → *Mis ofertas* → *Desarrollador Backend PHP/Laravel*.
2. En **Matching con IA** elegir un método y pulsar *Calcular ranking*.
3. Entrar como **administrador** → *Bitácora de IA* para ver entrada, salida, modelo y tiempo.

## Pruebas
```bash
# una sola vez: CREATE DATABASE talentmatch_test;
php artisan test
```
La API de Gemini se simula con `Http::fake` en las pruebas (no usa clave real ni cuota).

## Experimento
```bash
php artisan talentmatch:experimento --metodos=palabras_clave --k=3
php artisan talentmatch:experimento --metodos=embeddings,llm --k=3 --pausa=4000
```
Resultados en `storage/app/private/experimentos/` (JSON con el resumen y CSV por par oferta–perfil).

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
```
