<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/app/Core/Autoloader.php';

use App\Core\Autoloader;
use App\Core\Database;

Autoloader::register();
$pdo = Database::getConnection();
echo 'PostgreSQL Connected: ' . $pdo->query('SELECT version()')->fetchColumn();

  
 