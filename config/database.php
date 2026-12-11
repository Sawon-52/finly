<?php

declare(strict_types=1);

return [
    'host' => getenv('DB_HOST') ?: 'db',
    'port' => getenv('DB_PORT') ?: '5432',
    'database' => getenv('DB_DATABASE') ?: 'finly_db',
    'username' => getenv('DB_USERNAME') ?: 'finly_user',
    'password' => getenv('DB_PASSWORD') ?: '',
];