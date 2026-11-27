<?php
require __DIR__ . '/../includes/bootstrap.php';
require __DIR__ . '/../includes/layout.php';

$user        = require_login();
$srv         = server_info();
$loginServer = $_SESSION['login_server'] ?? $srv['name'];
$failover    = $loginServer !== $srv['name'];

layout_start('Panel'); ?>
<div class="card wide">
    <h1>Hola, <?= e($user['name']) ?> 👋</h1>
    <p class="muted"><?= e($user['email']) ?></p>

    <div class="server-box">
        <span class="label">Estás conectado al servidor</span>
        <span class="server-name"><?= e($srv['name']) ?></span>
    </div>

    <?php if ($failover): ?>
        <div class="alert warn">
            Iniciaste sesión en <strong><?= e($loginServer) ?></strong>, pero ahora te está atendiendo
            <strong><?= e($srv['name']) ?></strong>. El balanceador te cambió de servidor y tu sesión se mantuvo.
        </div>
    <?php endif; ?>

    <table>
        <tr><th>Servidor actual</th><td><?= e($srv['name']) ?></td></tr>
        <tr><th>Hostname</th><td><?= e($srv['hostname']) ?></td></tr>
        <tr><th>IP del servidor</th><td><?= e($srv['ip']) ?></td></tr>
        <tr><th>Servidor donde iniciaste sesión</th><td><?= e($loginServer) ?></td></tr>
        <tr><th>Hora de inicio de sesión</th><td><?= e($_SESSION['login_time'] ?? '-') ?></td></tr>
        <tr><th>Tu IP</th><td><?= e($srv['client']) ?></td></tr>
    </table>

    <div class="actions">
        <a class="btn secondary" href="dashboard.php">Recargar</a>
        <form method="post" action="logout.php">
            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
            <button type="submit">Cerrar sesión</button>
        </form>
    </div>
</div>
<?php layout_end();
