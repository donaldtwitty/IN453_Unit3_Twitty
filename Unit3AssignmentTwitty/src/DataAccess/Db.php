<?php
declare(strict_types=1);

namespace App\DataAccess;

use App\Config\Config;
use PDO;

class Db
{
    private PDO $pdo;

    public function __construct(?string $connStr = null, ?string $server = null, ?string $database = null, ?string $user = null, ?string $password = null)
    {
        if ($server && $database && $user && $password) {
            // Direct connection parameters provided
            $dsn = "sqlsrv:Server=$server;Database=$database";
            $this->pdo = new PDO($dsn, $user, $password, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
        } else {
            $connStr = $connStr ?? Config::connectionString();
            $cfg = Config::parseDbUrl($connStr);

            if ($cfg['scheme'] === 'sqlite') {
                $this->pdo = new PDO($connStr, null, null, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                ]);
            } elseif ($cfg['scheme'] === 'sqlsrv') {
                $dsn = sprintf('sqlsrv:Server=%s,%d;Database=%s', $cfg['host'], $cfg['port'], $cfg['db']);
                $this->pdo = new PDO($dsn, $cfg['user'], $cfg['pass'], [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                ]);
            } else {
                $dsn = sprintf('mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4', $cfg['host'], $cfg['port'], $cfg['db']);
                $this->pdo = new PDO($dsn, $cfg['user'], $cfg['pass'], [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                ]);
            }
        }
    }

    public function pdo(): PDO
    {
        return $this->pdo;
    }

    public function fetchAll(string $sql, array $params = []): array
    {
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function fetchScalar(string $sql, array $params = []): mixed
    {
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        $val = $stmt->fetchColumn(0);
        return $val;
    }

    public function execMulti(string $sql): void
    {
        foreach (array_filter(array_map('trim', explode(';', $sql))) as $stmt) {
            if ($stmt !== '') {
                $this->pdo->exec($stmt);
            }
        }
    }
}
