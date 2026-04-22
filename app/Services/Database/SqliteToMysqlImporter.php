<?php

namespace App\Services\Database;

use Illuminate\Support\Facades\DB;
use RuntimeException;

class SqliteToMysqlImporter
{
    /**
     * Ordered by dependencies so foreign keys can be restored safely.
     *
     * @var list<string>
     */
    protected array $tables = [
        'tenants',
        'users',
        'tenant_fel_configs',
        'suppliers',
        'brands',
        'categories',
        'presentations',
        'customers',
        'products',
        'sales',
        'sale_items',
        'electronic_documents',
        'product_restocks',
    ];

    /**
     * @return array<string, int>
     */
    public function import(string $sqlitePath, int $chunkSize = 500): array
    {
        if (! is_file($sqlitePath)) {
            throw new RuntimeException("No se encontró la base SQLite en: {$sqlitePath}");
        }

        $sqlite = new \PDO('sqlite:' . $sqlitePath);
        $sqlite->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);
        $sqlite->setAttribute(\PDO::ATTR_DEFAULT_FETCH_MODE, \PDO::FETCH_ASSOC);

        $mysql = DB::connection('mysql');
        $importedCounts = [];

        $mysql->statement('SET FOREIGN_KEY_CHECKS=0');

        try {
            foreach (array_reverse($this->tables) as $table) {
                $mysql->table($table)->truncate();
            }

            foreach ($this->tables as $table) {
                $rows = $this->fetchRows($sqlite, $table);
                $commonColumns = $this->resolveCommonColumns($sqlite, $table);

                $importedCounts[$table] = count($rows);

                if ($rows === [] || $commonColumns === []) {
                    continue;
                }

                $payload = array_map(function (array $row) use ($commonColumns) {
                    return array_intersect_key($row, array_flip($commonColumns));
                }, $rows);

                foreach (array_chunk($payload, $chunkSize) as $chunk) {
                    $mysql->table($table)->insert($chunk);
                }
            }
        } finally {
            $mysql->statement('SET FOREIGN_KEY_CHECKS=1');
        }

        return $importedCounts;
    }

    /**
     * @return list<array<string, mixed>>
     */
    protected function fetchRows(\PDO $sqlite, string $table): array
    {
        $statement = $sqlite->query("SELECT * FROM {$table} ORDER BY id");

        return $statement ? $statement->fetchAll() : [];
    }

    /**
     * @return list<string>
     */
    protected function resolveCommonColumns(\PDO $sqlite, string $table): array
    {
        $sqliteColumns = $this->sqliteColumns($sqlite, $table);
        $mysqlColumns = DB::connection('mysql')
            ->getSchemaBuilder()
            ->getColumnListing($table);

        return array_values(array_intersect($sqliteColumns, $mysqlColumns));
    }

    /**
     * @return list<string>
     */
    protected function sqliteColumns(\PDO $sqlite, string $table): array
    {
        $statement = $sqlite->query("PRAGMA table_info({$table})");
        $columns = $statement ? $statement->fetchAll() : [];

        return array_map(fn (array $column) => (string) $column['name'], $columns);
    }
}
