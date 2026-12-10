<?php

declare(strict_types=1);

$appName = getenv('APP_NAME') ?: 'Finly';
$host = getenv('DB_HOST') ?: 'db';
$port = getenv('DB_PORT') ?: '5432';
$dbname = getenv('DB_DATABASE') ?: 'finly_db';
$user = getenv('DB_USERNAME') ?: 'finly_user';
$password = getenv('DB_PASSWORD') ?: '';

$dbStatus = 'Disconnected';
$pgVersion = null;
$errorMessage = null;

try {
    $dsn = sprintf('pgsql:host=%s;port=%s;dbname=%s', $host, $port, $dbname);
    $pdo = new PDO($dsn, $user, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);

    $dbStatus = 'Connected';
    $pgVersion = $pdo->query('SELECT version()')->fetchColumn();
} catch (Throwable $e) {
    $errorMessage = $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($appName, ENT_QUOTES, 'UTF-8') ?> — Environment Check</title>
    <style>
        body { font-family: system-ui, -apple-system, sans-serif; max-width: 680px; margin: 48px auto; padding: 0 20px; color: #1e293b; }
        .card { border: 1px solid #e2e8f0; border-radius: 10px; padding: 24px; background: #f8fafc; }
        .badge { display: inline-block; padding: 4px 10px; border-radius: 999px; font-size: 13px; font-weight: 600; }
        .ok { background: #dcfce7; color: #166534; }
        .err { background: #fee2e2; color: #991b1b; }
        code { background: #e2e8f0; padding: 2px 6px; border-radius: 4px; font-size: 13px; }
    </style>
</head>
<body>
    <div class="card">
        <h1><?= htmlspecialchars($appName, ENT_QUOTES, 'UTF-8') ?> Docker Setup</h1>
        <p><strong>PHP Version:</strong> <code><?= PHP_VERSION ?></code></p>
        <p><strong>Extensions:</strong>
            <code>pgsql: <?= extension_loaded('pgsql') ? 'ON' : 'OFF' ?></code>
            <code>pdo_pgsql: <?= extension_loaded('pdo_pgsql') ? 'ON' : 'OFF' ?></code>
        </p>
        <p><strong>PostgreSQL:</strong>
            <span class="badge <?= $dbStatus === 'Connected' ? 'ok' : 'err' ?>">
                <?= htmlspecialchars($dbStatus, ENT_QUOTES, 'UTF-8') ?>
            </span>
        </p>
        <?php if ($pgVersion): ?>
            <p><small><?= htmlspecialchars((string) $pgVersion, ENT_QUOTES, 'UTF-8') ?></small></p>
        <?php endif; ?>
        <?php if ($errorMessage): ?>
            <p style="color:#991b1b;"><small><?= htmlspecialchars($errorMessage, ENT_QUOTES, 'UTF-8') ?></small></p>
        <?php endif; ?>
    </div>
</body>
</html>
