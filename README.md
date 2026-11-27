# PracticaNube: login con Laravel y balanceo de carga

Aplicación Laravel 12 con registro e inicio de sesión propios (sin Breeze ni plantillas).
Cuando inicias sesión, una tarjeta muestra **en qué servidor estás**. Si un servidor cae
y el balanceador te manda a otro, sigues con la sesión iniciada y el panel avisa del cambio.

## Arquitectura

```
            Usuario
               |
         [ Balanceador ]   (nginx o haproxy, ver deploy/)
          /           \
  [Servidor-1]     [Servidor-2]    <- mismo código, distinto APP_SERVER_NAME
          \           /
       [ MySQL compartido ]        <- usuarios + sesiones + caché
```

**Clave:** `SESSION_DRIVER=database`. Las sesiones se guardan en MySQL, no en archivos
de cada servidor, así cualquier servidor reconoce al usuario. Todos los servidores deben
usar la **misma** base de datos y la **misma** `APP_KEY`; si la clave es distinta, la
cookie de sesión no se puede descifrar y el usuario pierde la sesión al cambiar de servidor.

## Archivos principales

| Archivo | Para qué |
|---|---|
| `routes/web.php` | Rutas de login, registro, panel y logout |
| `app/Http/Controllers/AuthController.php` | Login, registro y logout; guarda en qué servidor iniciaste sesión |
| `app/Http/Controllers/DashboardController.php` | Datos de la tarjeta del servidor |
| `resources/views/auth/` | Formularios de login y registro |
| `resources/views/dashboard.blade.php` | Tarjeta "Estás en el servidor…" y aviso de cambio |
| `public/css/app.css` | Estilos (CSS normal, sin Tailwind ni npm) |
| `config/app.php` (`server_name`) | Lee `APP_SERVER_NAME` del `.env`; si no existe, usa el hostname |
| `app/Http/Middleware/AddServedByHeader.php` | Cabecera `X-Served-By` en cada respuesta |
| `bootstrap/app.php` | `trustProxies` para obtener la IP real del cliente detrás del balanceador |
| `deploy/` | Ejemplos de configuración de Nginx y HAProxy |

## Instalación en cada servidor

Requisitos: PHP 8.2+ (con `pdo_mysql`), Composer y Apache o Nginx. No hace falta Node.js.

```bash
git clone https://github.com/Juelillo/PracticaNube.git
cd PracticaNube
composer install --no-dev --optimize-autoloader
cp .env.example .env
```

Edita el `.env`:

```
APP_SERVER_NAME=Servidor-1        # Servidor-2 en el otro, etc.
APP_KEY=base64:...                # LA MISMA en todos los servidores
DB_HOST=192.168.1.20              # IP del MySQL compartido
DB_DATABASE=practica_nube
DB_USERNAME=practica
DB_PASSWORD=...
```

- En el **primer** servidor genera la clave con `php artisan key:generate` y copia
  ese `APP_KEY` al `.env` de los demás.
- Ejecuta las migraciones **una sola vez**, desde un solo servidor: `php artisan migrate --force`.
- Apunta el DocumentRoot de Apache/Nginx a la carpeta `public/` y da permisos de
  escritura a `storage/` y `bootstrap/cache/`.

## Balanceador

Usa `deploy/nginx-balanceador.conf` o `deploy/haproxy.cfg` cambiando las IPs.
HAProxy comprueba la salud de cada servidor con la ruta `/up`, que ya trae Laravel.

## Probar el failover

1. Entra por la IP del balanceador, regístrate e inicia sesión. Verás, por ejemplo, *Servidor-1*.
2. Apaga ese servidor (`sudo systemctl stop apache2`).
3. Pulsa **Recargar**: verás *Servidor-2* y un aviso amarillo indicando que iniciaste
   sesión en otro servidor. Sigues con la sesión iniciada.

Para ver qué servidor responde: `curl -I http://IP_BALANCEADOR/login` (cabecera `X-Served-By`).

## Probar en local (Windows con XAMPP)

Arranca MySQL desde XAMPP, crea la base `practica_nube`, ejecuta `php artisan migrate`
y luego, en dos terminales y desde la carpeta `public`:

```
set "APP_SERVER_NAME=Servidor-1" && php -S 127.0.0.1:8001 ../vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php
set "APP_SERVER_NAME=Servidor-2" && php -S 127.0.0.1:8002 ../vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php
```

Inicia sesión en http://127.0.0.1:8001 y luego abre http://127.0.0.1:8002/dashboard en el
mismo navegador: verás el cambio de servidor sin perder la sesión.
