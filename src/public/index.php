<?php

use Illuminate\Contracts\Http\Kernel;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Проверка на установку зависимостей
if (file_exists(__DIR__.'/../storage/framework/maintenance.php')) {
    require __DIR__.'/../storage/framework/maintenance.php';
}

// Автозагрузка Composer
require __DIR__.'/../vendor/autoload.php';

// Загрузка приложения
$app = require_once __DIR__.'/../bootstrap/app.php';

// Создание экземпляра ядра
$kernel = $app->make(Kernel::class);

// Обработка запроса
$response = $kernel->handle(
    $request = Request::capture()
)->send();

// Завершение работы
$kernel->terminate($request, $response);