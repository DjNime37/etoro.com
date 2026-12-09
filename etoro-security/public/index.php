<?php
declare(strict_types=1);
require_once __DIR__ . '/../src/Bootstrap/Application.php';
$app = new Demo\Bootstrap\Application();
$app->handle($_SERVER['REQUEST_METHOD'] ?? 'GET', $_SERVER['REQUEST_URI'] ?? '/');
