<?php
require __DIR__ . '/../includes/bootstrap.php';
require __DIR__ . '/../includes/layout.php';

if (current_user()) redirect('dashboard.php');

$error = '';
$email = '';
$flash = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $email    = trim(strtolower($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';

    $st = db()->prepare('SELECT id, name, email, password_hash FROM users WHERE email = ?');
    $st->execute([$email]);
    $user = $st->fetch();

    if ($user && password_verify($password, $user['password_hash'])) {
        session_regenerate_id(true);
        $srv = server_info();
        $_SESSION['user'] = [
            'id'    => (int) $user['id'],
            'name'  => $user['name'],
            'email' => $user['email'],
        ];
        // Guardamos en qué servidor inició sesión, para compararlo después
        $_SESSION['login_server'] = $srv['name'];
        $_SESSION['login_time']   = date('Y-m-d H:i:s');

        db()->prepare('UPDATE users SET last_login_at = ?, last_login_server = ? WHERE id = ?')
            ->execute([date('Y-m-d H:i:s'), $srv['name'], $user['id']]);

        redirect('dashboard.php');
    }
    $error = 'Correo o contraseña incorrectos.';
}

layout_start('Iniciar sesión'); ?>
<div class="card">
    <h1>Iniciar sesión</h1>
    <?php if ($flash): ?><div class="alert ok"><?= e($flash) ?></div><?php endif; ?>
    <?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
    <form method="post">
        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
        <label>Correo <input type="email" name="email" value="<?= e($email) ?>" required autofocus></label>
        <label>Contraseña <input type="password" name="password" required></label>
        <button type="submit">Entrar</button>
    </form>
    <p class="muted">¿No tienes cuenta? <a href="register.php">Regístrate</a></p>
</div>
<?php layout_end();
