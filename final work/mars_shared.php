<?php
// Shared navigation keeps each PHP page reachable from every other page.
session_start();
function escape($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
function database()
{
    // Local XAMPP defaults. Credentials can be supplied outside the source tree.
    $port = getenv('MARS_PORT') ?: 3306;
    return new PDO(
        "mysql:host=127.0.0.1;port=$port;dbname=mars356_draft;charset=utf8mb4",
        getenv('MARS_USER') ?: 'root',
        getenv('MARS_PASSWORD') ?: '',
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
}
function heading($title)
{
    ?>
    <!doctype html>
    <html lang="en">

    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width,initial-scale=1">
        <title><?= escape($title) ?> | Mars HQ</title>
        <a href="mars_delivery.php"></a>
        <link rel="stylesheet" href="marshq.css">
    </head>

    <body>
        <header><strong>◒ MARS HQ</strong>
            <nav>
                <?php foreach (['mars_home' => 'Overview', 'mars_delivery' => 'Delivery', 'mars_history' => 'Flight log'] as $file => $label): ?>
                    <a href="<?= $file ?>.php" <?= basename($_SERVER['SCRIPT_NAME']) === "$file.php" ? 'aria-current="page"' : '' ?>><?= $label ?></a>
                <?php endforeach ?>
            </nav>
        </header>
    <?php } ?>