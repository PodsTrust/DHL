<?php
declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

// Load .env variables from project root
Dotenv\Dotenv::createImmutable(__DIR__)->load();
