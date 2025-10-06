<?php
declare(strict_types=1);

namespace App\DataAccess;

class IN453Repository
{
    private Db $db;

    public function __construct(?string $connStr = null, ?string $server = null, ?string $database = null, ?string $user = null, ?string $password = null)
    {
        $this->db = new Db($connStr, $server, $database, $user, $password);
    }

    /** Returns the number of rows in IN453A */
    public function getIN453ARowCount(): int
    {
        $sql = "SELECT COUNT(*) FROM IN453A";
        return (int)$this->db->fetchScalar($sql);
    }

    /** Returns a list of concatenated first + last names from IN453B */
    public function getIN453BFullNames(): array
    {
        $sql = "SELECT CONCAT(first_name, ' ', last_name) AS full_name FROM IN453B";
        $rows = $this->db->fetchAll($sql);
        return array_map(fn($r) => $r['full_name'], $rows);
    }

    /** List of app names and versions from IN453C */
    public function getIN453CApps(): array
    {
        $sql = "SELECT AppName, AppVersion FROM IN453C";
        $rows = $this->db->fetchAll($sql);
        return array_map(fn($r) => sprintf('%s (v%s)', $r['AppName'], $r['AppVersion']), $rows);
    }

    /** Check if user has access to a specific table */
    public function hasTableAccess(string $tableName): bool
    {
        try {
            $sql = "SELECT COUNT(*) FROM $tableName WHERE 1=0";
            $this->db->fetchScalar($sql);
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    /** Get available tables for current user */
    public function getAvailableTables(): array
    {
        $tables = ['IN453A', 'IN453B', 'IN453C'];
        return array_filter($tables, fn($table) => $this->hasTableAccess($table));
    }
}
