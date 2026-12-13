# SIGEL v2 · Sistema de Gestión de Préstamo de Equipos de Laboratorio

Proyecto 2 del curso ISW-613 Programación en Ambiente Web I (UTN, sede San Carlos). Migración de SIGEL a Laravel 12 con el patrón MVC.

**Integrantes:** Warner Alberto Mora Taisigüe ([@Warner495](https://github.com/Warner495)) y Deiner Josué Brenes Soto ([@DeinerBS](https://github.com/DeinerBS)).

## Requisitos

| Herramienta | Versión |
|---|---|
| PHP | 8.2 o superior (probado con 8.2.12 de XAMPP) |
| Composer | 2.x |
| MySQL o MariaDB | La de XAMPP 8.2 |
| Git | Cualquier versión reciente |

Extensiones de PHP necesarias (en XAMPP ya vienen activas): `pdo_mysql`, `mbstring`, `openssl`, `fileinfo` y `ctype`.

## Instalación desde cero

1. Clonar el repositorio y entrar a la carpeta:

   ```bash
   git clone https://github.com/Warner495/Proyecto2_ISW-613_SIGEL_MVC.git sigel-mvc
   cd sigel-mvc
   ```

2. Instalar las dependencias:

   ```bash
   composer install
   ```

3. Crear el archivo de entorno y generar la llave de la aplicación:

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

   En Windows (PowerShell) el primer comando es `copy .env.example .env`.

4. Encender **MySQL** en el panel de XAMPP y crear la base de datos (en phpMyAdmin o en la consola de MySQL):

   ```sql
   CREATE DATABASE sigel_mvc CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

   El `.env.example` ya trae `DB_DATABASE=sigel_mvc`, usuario `root` y contraseña vacía, que es lo que usa XAMPP por defecto.

5. Crear las tablas y cargar los datos de prueba:

   ```bash
   php artisan migrate --seed
   ```

   Para empezar de cero en cualquier momento: `php artisan migrate:fresh --seed`.

6. Levantar el sitio:

   ```bash
   php artisan serve
   ```

   Abrir <http://127.0.0.1:8000>.

7. Para que salgan los correos, dejar la cola corriendo en **otra terminal** (ver la sección de cola más abajo):

   ```bash
   php artisan queue:work
   ```

## Credenciales de prueba

| Rol | Correo | Contraseña | Qué puede hacer |
|---|---|---|---|
| Administrador | `admin@sigel.local` | `Admin2026!` | Usuarios, categorías, equipos e imágenes, proveedores, configuración, reportes; consulta préstamos y calendario |
| Operador | `operador@sigel.local` | `Operador2026!` | Registra préstamos y cambia su estado; consulta equipos y calendario |
| Profesor | `ana.rodriguez@sigel.local`, `carlos.jimenez@sigel.local`, `maria.fernandez@sigel.local` | — | No ingresa al sistema: es quien recibe los préstamos |

Los seeders crean también categorías, equipos, proveedores y préstamos de ejemplo con fechas relativas al día de la instalación (incluido uno vencido), y la configuración inicial: horario de 08:00 a 17:00 y 3 días de suspensión.

## Módulos

| Módulo | Ruta | Administrador | Operador |
|---|---|---|---|
| Equipos | `/equipos` | Gestiona | Consulta |
| Imágenes de equipos | `/equipos/{equipo}/imagenes` | Sube y elimina | Consulta |
| Categorías | `/categorias` | Gestiona | — |
| Proveedores | `/proveedores` | Gestiona | — |
| Usuarios | `/usuarios` | Gestiona | — |
| Configuración | `/configuracion` | Edita | — |
| Préstamos | `/prestamos` | Consulta | Registra y cambia estado |
| Calendario de disponibilidad | `/calendario/{semana?}` | Consulta | Consulta y solicita desde una celda libre |
| Reportes (con impresión y CSV) | `/reportes` | Consulta | — |

Estados de un préstamo: `solicitado → aprobado → entregado → devuelto`, y `cancelado` desde solicitado o aprobado. Las transiciones están definidas en un solo lugar: `PrestamoService::TRANSICIONES`.

## Reglas de negocio individualizadas

| Regla | Integrante | Qué hace | Dónde está |
|---|---|---|---|
| **Regla 17 · Suspensión tras mora** | Warner | Si un profesor devuelve después de la fecha de fin, queda suspendido N días y no puede recibir préstamos nuevos. N se edita en Configuración (`dias_suspension`) | `PrestamoService::registrarDevolucion()` y `crear()`; `Usuario::estaSuspendido()` |
| **Regla 5 · Horario de atención** | Deiner | Las fechas de inicio y fin, la entrega y la devolución solo se permiten de lunes a viernes dentro del horario (`hora_inicio` y `hora_fin` en Configuración, límites inclusivos) | `HorarioAtencionService`, regla `DentroDeHorario` en `PrestamoRequest`, y `PrestamoService::cambiarEstado()` |

## Estructura del proyecto

| Carpeta | Contenido |
|---|---|
| `routes/web.php` | Rutas y su middleware (`auth`, `rol:admin`, `rol:operador`) |
| `routes/console.php` | Tarea programada |
| `app/Http/Controllers` | Controladores delgados: reciben, delegan al servicio y responden |
| `app/Http/Requests` | Validación con Form Requests y mensajes en español |
| `app/Http/Middleware/VerificarRol.php` | Middleware `rol` |
| `app/Policies/PrestamoPolicy.php` | Quién ve, registra y cambia el estado de un préstamo |
| `app/Services` | Reglas de negocio (préstamos, horario, reportes, calendario, etc.) |
| `app/Models` | Modelos Eloquent con `$fillable` explícito, relaciones y columnas en español |
| `app/Observers/BitacoraObserver.php` | Auditoría automática de crear, editar y eliminar |
| `app/Events`, `app/Listeners`, `app/Mail` | Aviso por correo, en cola, cuando cambia el estado de un préstamo |
| `app/Console/Commands` | Comando `prestamos:avisar-vencidos` |
| `resources/views` | Vistas Blade, una carpeta por módulo |
| `resources/views/components/calendario-semana.blade.php` | Componente Blade reutilizable de la matriz equipo × día |
| `database/migrations`, `database/seeders` | Estructura de la base de datos y datos de prueba |
| `storage/app/private/equipos` | Imágenes de equipos (fuera de `public/`; solo salen por una ruta con sesión) |

## Seguridad

- Contraseñas con hash bcrypt (cast `hashed`) y bloqueo de 15 minutos después de 3 intentos fallidos.
- "Recordarme" con el `remember_token` de Laravel.
- Token CSRF en todos los formularios (`@csrf`) y manejo del error 419.
- Escape de salida con `{{ }}` de Blade.
- Consultas con Eloquent y parámetros vinculados.
- Autorización en dos capas: middleware de rol en las rutas y Policy en el controlador y las vistas.
- Bloqueo de filas (`lockForUpdate`) y control de versión para evitar préstamos duplicados y ediciones simultáneas.
- Imágenes privadas, con tipo real verificado y cabecera `nosniff`.
- CSV con neutralización de fórmulas (inyección CSV).

## Cola de trabajos y tareas programadas

### Cola de trabajos

La cola usa la base de datos (`QUEUE_CONNECTION=database`, tabla `jobs`). Los correos se encolan y se procesan aparte, así la petición del usuario no espera el envío.

Con la aplicación corriendo, abrir **otra terminal** y dejar el trabajador activo:

```bash
php artisan queue:work
```

- Procesar un solo trabajo: `php artisan queue:work --once`
- Ver trabajos fallidos: `php artisan queue:failed`
- Reintentarlos: `php artisan queue:retry all`

En local los correos no se envían: con `MAIL_MAILER=log` quedan escritos en `storage/logs/laravel.log`.

### Tarea programada

| Comando | Cuándo | Qué hace |
|---|---|---|
| `prestamos:avisar-vencidos` | Todos los días a las 07:00 | Encola un correo para cada profesor con un préstamo entregado y vencido |

- Ver las tareas y su próxima ejecución: `php artisan schedule:list`
- Ejecutarla a mano: `php artisan prestamos:avisar-vencidos`
- En desarrollo, dejar el planificador activo (revisa cada minuto): `php artisan schedule:work`
- En un servidor Linux, una sola entrada de cron:

```cron
* * * * * cd /ruta/al/proyecto && php artisan schedule:run >> /dev/null 2>&1
```

- En Windows: una tarea del Programador de tareas que ejecute `php artisan schedule:run` cada minuto en la carpeta del proyecto.

Para que los avisos lleguen, la cola (`queue:work`) también tiene que estar corriendo.
