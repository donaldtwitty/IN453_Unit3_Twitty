<?php
declare(strict_types=1);

namespace App\Auth;

use App\Services\IN453Service;

class AuthController
{
    public static function handleLogin(): ?string
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['server'], $_POST['database'], $_POST['username'], $_POST['password'])) {
            return null;
        }

        $server = trim($_POST['server']);
        $database = trim($_POST['database']);
        $username = trim($_POST['username']);
        $password = $_POST['password'];

        try {
            $service = new IN453Service(null, $server, $database, $username, $password);
            if ($service->authenticate($server, $database, $username, $password)) {
                $_SESSION['authenticated'] = true;
                $_SESSION['server'] = $server;
                $_SESSION['database'] = $database;
                $_SESSION['username'] = $username;
                $_SESSION['password'] = $password;
                header('Location: index.php');
                exit;
            }
            return 'Authentication failed - Invalid credentials';
        } catch (\Throwable $t) {
            return 'Connection Error: ' . $t->getMessage();
        }
    }

    public static function handleLogout(): void
    {
        if (isset($_GET['logout'])) {
            session_destroy();
            header('Location: index.php');
            exit;
        }
    }

    public static function isAuthenticated(): bool
    {
        return isset($_SESSION['authenticated']) && $_SESSION['authenticated'] === true;
    }
}