<?php

$_SESSION['csrf'] ??= bin2hex(random_bytes(32));

$flash = $_SESSION['flash'] ?? null;
$base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
$base = preg_replace('#/public$#', '', $base);

unset($_SESSION['flash']);

function escape(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Minhas Tarefas</title>
    <link rel="stylesheet" href="<?= $base ?>/assets/style.css">
</head>
<body>
    <?php if (!empty($_SESSION['user_id'])): ?>
        <nav class="nav">
            <div class="container">
                <a href="<?= $base ?>/">
                    <strong>Minhas Tarefas</strong>
                </a>

                <div>
                    Olá, <?= escape($_SESSION['user_name']) ?>

                    <form method="post" action="<?= $base ?>/logout" class="inline-form">
                        <input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?>">
                        <button type="submit">Sair</button>
                    </form>
                </div>
            </div>
        </nav>
    <?php endif; ?>

    <main class="container">
        <?php if ($flash !== null): ?>
            <div class="alert <?= $flash['type'] === 'success' ? 'success' : '' ?>">
                <?= escape($flash['message']) ?>
            </div>
        <?php endif; ?>

        <?php require_once $this->viewPath; ?>
    </main>
</body>
</html>
