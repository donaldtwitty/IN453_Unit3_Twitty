<?php
declare(strict_types=1);

namespace App\Services;

use App\DataAccess\IN453Repository;

class IN453Service
{
    private IN453Repository $repo;

    public function __construct(?string $connStr = null, ?string $server = null, ?string $database = null, ?string $user = null, ?string $password = null)
    {
        $this->repo = new IN453Repository($connStr, $server, $database, $user, $password);
    }

    public function authenticate(string $server, string $database, string $user, string $password): bool
    {
        try {
            $this->repo = new IN453Repository(null, $server, $database, $user, $password);
            // Test connection by trying to access any table
            $this->repo->getAvailableTables();
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    public function getAvailableTables(): array
    {
        return $this->repo->getAvailableTables();
    }

    public function in453aRowCount(): int
    {
        if (!$this->repo->hasTableAccess('IN453A')) {
            throw new \Exception('Access denied to IN453A table');
        }
        return $this->repo->getIN453ARowCount();
    }

    public function in453bFullNames(): array
    {
        if (!$this->repo->hasTableAccess('IN453B')) {
            throw new \Exception('Access denied to IN453B table');
        }
        $names = $this->repo->getIN453BFullNames();
        // Example business rule: filter blanks/trim
        return array_values(array_filter(array_map('trim', $names)));
    }

    public function in453cAppSummaries(): array
    {
        if (!$this->repo->hasTableAccess('IN453C')) {
            throw new \Exception('Access denied to IN453C table');
        }
        return $this->repo->getIN453CApps();
    }
}
