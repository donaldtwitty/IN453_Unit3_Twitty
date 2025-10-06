<?php
declare(strict_types=1);
session_start();

// Load autoloader
spl_autoload_register(function ($class) {
    $class = str_replace('\\', '/', $class);
    $paths = [
        __DIR__ . '/../src/' . $class . '.php',
        __DIR__ . '/../src/DataAccess/' . basename($class) . '.php',
        __DIR__ . '/../src/Services/' . basename($class) . '.php',
        __DIR__ . '/../src/Auth/' . basename($class) . '.php',
        __DIR__ . '/../config/' . basename($class) . '.php',
    ];
    foreach ($paths as $p) if (file_exists($p)) {
        require $p;
        return;
    }
});

use App\Auth\AuthController;
use App\Services\IN453Service;

// Handle authentication
$error = AuthController::handleLogin();
AuthController::handleLogout();

// Check if authenticated
if (!AuthController::isAuthenticated()) {
    include 'views/login.php';
    exit;
}

// Load data for authenticated user
$service = new IN453Service(null, $_SESSION['server'], $_SESSION['database'], $_SESSION['username'], $_SESSION['password']);

$rowCount = 0;
$names = [];
$apps = [];
$availableTables = [];

try {
    $availableTables = $service->getAvailableTables();

    if (in_array('IN453A', $availableTables)) {
        $rowCount = $service->in453aRowCount();
    }
    if (in_array('IN453B', $availableTables)) {
        $names = $service->in453bFullNames();
    }
    if (in_array('IN453C', $availableTables)) {
        $apps = $service->in453cAppSummaries();
    }
} catch (Throwable $t) {
    $error = $t->getMessage();
}

include 'views/dashboard.php';