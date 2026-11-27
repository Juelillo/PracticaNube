<?php
declare(strict_types=1);

$config = require __DIR__ . '/../config.php';

/* ---------- Conexión a la base de datos ---------- */
function db(): PDO
{
    static $pdo = null;
    global $config;
    if ($pdo === null) {
        $pdo = new PDO($config['db']['dsn'], $config['db']['user'], $config['db']['pass'], [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
    }
    return $pdo;
}

/* ---------- Sesiones guardadas en la BD (compartidas entre servidores) ---------- */
class DbSessionHandler implements SessionHandlerInterface
{
    public function __construct(private PDO $pdo, private int $lifetime) {}

    public function open(string $path, string $name): bool { return true; }
    public function close(): bool { return true; }

    public function read(string $id): string
    {
        $st = $this->pdo->prepare('SELECT data FROM sessions WHERE id = ? AND last_activity > ?');
        $st->execute([$id, time() - $this->lifetime]);
        $row = $st->fetch();
        return $row ? (string) $row['data'] : '';
    }

    public function write(string $id, string $data): bool
    {
        $st = $this->pdo->prepare('REPLACE INTO sessions (id, data, last_activity) VALUES (?, ?, ?)');
        return $st->execute([$id, $data, time()]);
    }

    public function destroy(string $id): bool
    {
        return $this->pdo->prepare('DELETE FROM sessions WHERE id = ?')->execute([$id]);
    }

    public function gc(int $max_lifetime): int|false
    {
        $st = $this->pdo->prepare('DELETE FROM sessions WHERE last_activity < ?');
        $st->execute([time() - $this->lifetime]);
        return $st->rowCount();
    }
}

session_set_save_handler(new DbSessionHandler(db(), $config['session_lifetime']), true);
session_name('APPSESSID'); // mismo nombre de cookie en todos los servidores
session_set_cookie_params([
    'lifetime' => 0,
    'path'     => '/',
    'httponly' => true,
    'samesite' => 'Lax',
    'secure'   => is_https(),
]);
session_start();

/* ---------- Helpers ---------- */
function is_https(): bool
{
    return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
}

function e(?string $s): string
{
    return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
}

function redirect(string $to): never
{
    header('Location: ' . $to);
    exit;
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_check(): void
{
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        http_response_code(419);
        exit('Token CSRF inválido. Recarga la página e inténtalo de nuevo.');
    }
}

function current_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

function require_login(): array
{
    $u = current_user();
    if (!$u) redirect('login.php');
    return $u;
}

/** Información del servidor que está atendiendo ESTA petición. */
function server_info(): array
{
    global $config;
    return [
        'name'     => $config['server_name'],
        'hostname' => gethostname(),
        'ip'       => $_SERVER['SERVER_ADDR'] ?? $_SERVER['LOCAL_ADDR'] ?? 'desconocida',
        // IP real del cliente (el balanceador la manda en X-Forwarded-For)
        'client'   => trim(explode(',', $_SERVER['HTTP_X_FORWARDED_FOR'] ?? '')[0]) ?: ($_SERVER['REMOTE_ADDR'] ?? ''),
    ];
}

// Cabecera útil para depurar el balanceo desde el navegador / curl
header('X-Served-By: ' . $config['server_name']);
