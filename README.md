# SIGEL v2 · Sistema de Gestión de Préstamo de Equipos de Laboratorio

Proyecto 2 del curso ISW-613 Programación en Ambiente Web I (UTN). Migración de SIGEL a Laravel 12 con el patrón MVC.

## Requisitos
_(pendiente)_

## Instalación
_(pendiente)_

## Credenciales de prueba
_(pendiente)_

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