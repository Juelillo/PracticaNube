<?php
function layout_start(string $title): void
{
    $srv = server_info(); ?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title) ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="server-bar">Atendido por: <strong><?= e($srv['name']) ?></strong> (<?= e($srv['ip']) ?>)</div>
<main class="container">
<?php }

function layout_end(): void
{ ?>
</main>
</body>
</html>
<?php }
