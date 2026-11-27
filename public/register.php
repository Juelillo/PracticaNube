<?php
require __DIR__ . '/../includes/bootstrap.php';
require __DIR__ . '/../includes/layout.php';

if (current_user()) redirect('dashboard.php');

$errors = [];
$name = $email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $name     = trim($_POST['name'] ?? '');
    $email    = trim(strtolower($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['password_confirm'] ?? '';

    if ($name === '' || mb_strlen($name) > 100)           $errors[] = 'El nombre es obligatorio (máx. 100 caracteres).';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL))       $errors[] = 'El correo no es válido.';
    if (strlen($password) < 8)                            $errors[] = 'La contraseña debe tener al menos 8 caracteres.';
    if ($password !== $confirm)                           $errors[] = 'Las contraseñas no coinciden.';

    if (!$errors) {
        $st = db()->prepare('SELECT id FROM users WHERE email = ?');
        $st->execute([$email]);
        if ($st->fetch()) $errors[] = 'Ya existe una cuenta con ese correo.';
    }

    if (!$errors) {
        $st = db()->prepare('INSERT INTO users (name, email, password_hash, created_at) VALUES (?, ?, ?, ?)');
        $st->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT), date('Y-m-d H:i:s')]);
        $_SESSION['flash'] = 'Cuenta creada. Ya puedes iniciar sesión.';
        redirect('login.php');
    }
}

layout_start('Registro'); ?>
<div class="card">
    <h1>Crear cuenta</h1>
    <?php foreach ($errors as $err): ?><div class="alert error"><?= e($err) ?></div><?php endforeach; ?>
    <form method="post" novalidate>
        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
        <label>Nombre <input type="text" name="name" value="<?= e($name) ?>" required></label>
        <label>Correo <input type="email" name="email" value="<?= e($email) ?>" required></label>
        <label>Contraseña <input type="password" name="password" minlength="8" required></label>
        <label>Confirmar contraseña <input type="password" name="password_confirm" minlength="8" required></label>
        <button type="submit">Registrarme</button>
    </form>
    <p class="muted">¿Ya tienes cuenta? <a href="login.php">Inicia sesión</a></p>
</div>
<?php layout_end();
