# Comedor El Sazón de María José

Sistema web contable y de apoyo a la decisión de inversión para el **Comedor El Sazón de María José** (San Miguel, El Salvador).

Proyecto Integrador de **Sistemas Contables** y **Técnicas de Programación para Internet**.
Universidad de El Salvador, Facultad Multidisciplinaria Oriental. Ciclo II-2026.

---

## Descripción

El sistema registra la información contable real del comedor y, a partir de ella, evalúa automáticamente una decisión de inversión: comprar **equipo de cocina nuevo** (Alternativa A) o **equipo usado** (Alternativa B).

Cada dato importante queda enlazado a su evidencia (factura, cotización, recibo o entrevista), de modo que cualquier resultado se puede rastrear hasta su fuente.

### Funciones principales

- **Libro Diario**: registro de partidas con validación de partida doble.
- **Alternativas de inversión**: costo inicial, vida útil, valor de salvamento, costos de operación, ingresos, TMAR e impuesto.
- **Evidencias**: carga de archivos JPG, PNG o PDF enlazados a una partida o a un dato específico de una alternativa.
- **Análisis**: Libro Mayor (cuentas T), Balanza de Comprobación, Estado de Costo de Producción y evaluación de la inversión (VPN, TIR, CAUE, B/C, depreciación y análisis después de impuestos).
- **Reportes**: Estado de Resultados, Balance General y verificación cruzada (cálculo manual frente al sistema).
- **Seguridad**: inicio de sesión, registro, roles (administrador y usuario de consulta) y límite de intentos.

---

## Tecnologías

| Componente | Versión |
|---|---|
| Laravel | 12 |
| PHP | 8.4 (Apache) |
| PostgreSQL | 17 |
| Docker / Docker Compose | Última versión de Docker Desktop |
| Bootstrap | 5.3 (CDN) |
| Bootstrap Icons | 1.11 (CDN) |

---

## Requisitos

- [Docker Desktop](https://www.docker.com/products/docker-desktop/) instalado y encendido.
- [Git](https://git-scm.com/).
- No se necesita instalar PHP, Composer ni PostgreSQL en la computadora: todo corre dentro de Docker.

---

## Instalación

**1. Clonar el repositorio**

```bash
git clone https://github.com/VilmaBarrios/ProyectoFinalSazonMariaJose.git
cd ProyectoFinalSazonMariaJose
```

**2. Crear el archivo de configuración**

```bash
cp www/.env.example www/.env
```

En `www/.env`, revisar que la conexión a la base de datos sea esta (la contraseña debe coincidir con la definida en `compose.yaml`):

```dotenv
DB_CONNECTION=pgsql
DB_HOST=db
DB_PORT=5432
DB_DATABASE=proyecto_final
DB_USERNAME=postgres
DB_PASSWORD=
```

**3. Levantar los contenedores**

```bash
docker compose up -d --build
```

**4. Instalar dependencias y preparar Laravel** (dentro del contenedor)

```bash
docker compose exec servidor bash
composer install
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
exit
```

**5. Abrir el sistema**

[http://localhost:8085](http://localhost:8085)

---

## Usuario de prueba

| Correo | Contraseña | Rol |
|---|---|---|
| admin@comedor.com | admin123 | Administrador |

Las cuentas creadas desde la pantalla de registro quedan como **usuario de consulta** (solo lectura).

---

## Servicios y puertos

| Servicio | Contenedor | Dirección |
|---|---|---|
| Aplicación web | `servidor` | http://localhost:8085 |
| Base de datos PostgreSQL | `db` | localhost:5435 |
| pgAdmin | `pgadmin` | http://localhost:8088 |

---

## Estructura del proyecto

```
ProyectoFinal/
├── Docker/                     Configuración de Docker (Dockerfile, Apache, PHP)
├── compose.yaml                Definición de los contenedores
└── www/                        Proyecto Laravel
    ├── app/
    │   ├── Http/Controllers/
    │   │   ├── Captura/        Login, registro, panel, Libro Diario, Alternativas, Evidencias
    │   │   ├── Analisis/       Libro Mayor, Balanza, Costos, Evaluación de inversión
    │   │   └── Reportes/       Estados financieros y verificación cruzada
    │   ├── Http/Middleware/    SoloAdmin (control de roles)
    │   ├── Http/Requests/      Validaciones de formularios
    │   ├── Models/             Modelos Eloquent
    │   └── Services/Analisis/  Cálculos contables y de Ingeniería Económica
    ├── database/
    │   ├── migrations/         Estructura de las tablas
    │   └── seeders/            Datos iniciales del comedor y usuario administrador
    ├── resources/views/
    │   ├── layouts/            Plantillas generales (panel y login)
    │   ├── captura/            Vistas del módulo de registro
    │   ├── analisis/           Vistas del módulo de análisis
    │   └── reportes/           Vistas del módulo de reportes
    ├── routes/
    │   ├── web.php             Incluye las rutas de cada módulo
    │   ├── captura.php
    │   ├── analisis.php
    │   └── reportes.php
    └── tests/                  Pruebas automáticas
```

---

## Base de datos

| Tabla | Contenido |
|---|---|
| `users` | Usuarios y su rol (`admin` o `usuario`) |
| `accounts` | Catálogo de cuentas con tipo, naturaleza y elemento del costo (MPD, MOD, CIF) |
| `journal_entries` | Partidas del Libro Diario |
| `entry_details` | Líneas de cada partida (debe y haber) |
| `investment_alternatives` | Alternativas de inversión y sus parámetros |
| `evidences` | Documentos de respaldo (relación polimórfica con partidas y alternativas) |

El seeder `ComedorSeeder` carga 15 cuentas, las 7 partidas del mes verificadas y las alternativas A y B.

---

## Comandos útiles

Fuera del contenedor (PowerShell o terminal):

```bash
docker compose up -d                  # encender
docker compose stop                   # apagar sin perder datos
docker compose exec servidor bash     # entrar al contenedor de PHP
```

Dentro del contenedor:

```bash
php artisan migrate                   # crear tablas nuevas
php artisan db:seed                   # cargar datos iniciales
php artisan migrate:fresh --seed      # reiniciar la base de datos (borra todo)
php artisan optimize:clear            # limpiar caché de rutas, vistas y configuración
php artisan route:list                # ver todas las rutas
php artisan test                      # ejecutar las pruebas
```

> **Importante:** no usar `docker compose down -v`, porque borra el volumen de la base de datos.

---

## Flujo de trabajo con Git

- `main`: versión final y estable.
- `desarrollo`: integración del trabajo del equipo.
- Cada integrante trabaja en su propia rama y la une a `desarrollo` mediante un Pull Request.

```bash
git add .
git commit -m "Descripción del cambio"
git push origin nombre-de-la-rama
```

---

## Equipo

- Vilma Mercedes Barrios Reyes
- Vilma Maria Gutiérrez Juarez
- Madelyn Johana Martínez Romero

Universidad de El Salvador · Facultad Multidisciplinaria Oriental · Ciclo II-2026

---

*Proyecto con fines exclusivamente académicos. La información del comedor se usa con autorización de su propietaria.*