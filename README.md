# Login con balanceo de carga (PHP puro, sin frameworks)

Registro, inicio de sesión y un panel que muestra **en qué servidor estás**.
Si un servidor cae y el balanceador te manda a otro, sigues logueado y el panel
avisa que cambiaste de servidor.

## Estructura

```
config.php              Configuración (se puede sobreescribir con variables de entorno)
database.sql            Tablas users y sessions (MySQL / MariaDB)
includes/bootstrap.php  Conexión BD, sesiones en BD, helpers
includes/layout.php     Plantilla HTML
public/                 <- RAÍZ WEB (DocumentRoot) de cada servidor
  login.php register.php dashboard.php logout.php
  health.php            Health-check para el balanceador
  style.css
deploy/                 Ejemplos de balanceador (Nginx o HAProxy)
```

## Arquitectura

```
            Usuario
               |
         [ Balanceador ]   (nginx o haproxy)
          /           \
  [Servidor-1]     [Servidor-2]    <- mismo código, distinto APP_SERVER_NAME
          \           /
       [ MySQL compartido ]        <- usuarios + sesiones
```

**Clave:** las sesiones se guardan en MySQL, no en archivos locales. Por eso si
Servidor-1 cae, Servidor-2 lee la misma sesión y el usuario no tiene que volver
a iniciar sesión.

## Instalación

1. **Base de datos** (una sola vez, en el servidor MySQL):
   ```
   mysql -u root -p < database.sql
   ```
   Permite conexiones remotas desde los servidores web (`bind-address` y el usuario `'login_app'@'%'`).

2. **En cada servidor web** (Apache o Nginx + PHP 8.1+ con `pdo_mysql`):
   - Copia todo el proyecto, y apunta el DocumentRoot a la carpeta `public/`.
   - Define las variables de entorno (o edita `config.php`):

   Apache (`/etc/apache2/sites-available/000-default.conf` o `.htaccess`):
   ```
   SetEnv APP_SERVER_NAME "Servidor-1"
   SetEnv DB_DSN "mysql:host=192.168.1.20;dbname=login_app;charset=utf8mb4"
   SetEnv DB_USER "login_app"
   SetEnv DB_PASS "CambiaEstaClave"
   ```
   Nginx + PHP-FPM (en el `location ~ \.php$`):
   ```
   fastcgi_param APP_SERVER_NAME "Servidor-2";
   fastcgi_param DB_DSN "mysql:host=192.168.1.20;dbname=login_app;charset=utf8mb4";
   fastcgi_param DB_USER "login_app";
   fastcgi_param DB_PASS "CambiaEstaClave";
   ```
   Si no defines `APP_SERVER_NAME`, se muestra el hostname de la máquina.

3. **Balanceador**: usa `deploy/nginx-balanceador.conf` o `deploy/haproxy.cfg`
   cambiando las IPs.

## Probar el failover

1. Entra por la IP del balanceador, regístrate e inicia sesión. Verás p.ej. *Servidor-1*.
2. Apaga ese servidor (`sudo systemctl stop apache2`).
3. Pulsa **Recargar**: ahora verás *Servidor-2* y un aviso amarillo indicando que
   iniciaste sesión en otro servidor. Sigues logueado.

También puedes ver qué servidor responde con: `curl -I http://IP_BALANCEADOR/login.php`
(cabecera `X-Served-By`).

## Probar en local (Windows, sin MySQL)

```
set DB_DSN=sqlite:C:/ruta/test.sqlite
set APP_SERVER_NAME=Servidor-1 && php -S localhost:8001 -t public
set APP_SERVER_NAME=Servidor-2 && php -S localhost:8002 -t public
```
(para SQLite crea las tablas cambiando `AUTO_INCREMENT` por `INTEGER PRIMARY KEY AUTOINCREMENT`).
