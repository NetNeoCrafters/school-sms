<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

/**
 * Creates and restores full SQL backups of the school database.
 *
 * This is written in pure PHP (using PDO through Laravel's DB facade)
 * instead of shelling out to the `mysqldump` command, because on a typical
 * XAMPP/Windows install `mysqldump.exe` is often not on the system PATH,
 * which would make backups silently fail. This way it always works as
 * long as the Laravel app itself can talk to the database.
 *
 * Every statement in the generated file ends with ";\n\n" --- restore()
 * relies on that exact separator to safely split the file back into
 * individual statements.
 */
class DatabaseBackupService
{
    protected const STATEMENT_SEPARATOR = ";\n\n";

    public function dump(): string
    {
        $pdo = DB::connection()->getPdo();
        $database = DB::connection()->getDatabaseName();

        $sql = "-- School SMS Database Backup\n";
        $sql .= "-- Database: {$database}\n";
        $sql .= '-- Generated: '.now()->toDateTimeString()."\n";
        $sql .= self::STATEMENT_SEPARATOR;
        $sql .= 'SET FOREIGN_KEY_CHECKS=0'.self::STATEMENT_SEPARATOR;

        $tables = collect(DB::select('SHOW TABLES'))
            ->map(fn ($row) => array_values((array) $row)[0]);

        foreach ($tables as $table) {
            $sql .= $this->dumpTableStructure($table);
            $sql .= $this->dumpTableData($table, $pdo);
        }

        $sql .= 'SET FOREIGN_KEY_CHECKS=1'.self::STATEMENT_SEPARATOR;

        return $sql;
    }

    protected function dumpTableStructure(string $table): string
    {
        $createRow = (array) DB::select("SHOW CREATE TABLE `{$table}`")[0];
        $createSql = $createRow['Create Table'] ?? array_values($createRow)[1];

        return "DROP TABLE IF EXISTS `{$table}`".self::STATEMENT_SEPARATOR
            .$createSql.self::STATEMENT_SEPARATOR;
    }

    protected function dumpTableData(string $table, \PDO $pdo): string
    {
        $sql = '';
        $rows = DB::table($table)->get();

        if ($rows->isEmpty()) {
            return $sql;
        }

        $columns = array_keys((array) $rows->first());
        $columnList = '`'.implode('`, `', $columns).'`';

        // Chunk the already-fetched collection (not a query chunk) so this
        // works even on pivot tables that have no single-column primary key.
        foreach ($rows->chunk(200) as $chunk) {
            $valueLines = $chunk->map(function ($row) use ($pdo) {
                $values = array_map(function ($value) use ($pdo) {
                    return $value === null ? 'NULL' : $pdo->quote((string) $value);
                }, (array) $row);

                return '('.implode(', ', $values).')';
            });

            $sql .= "INSERT INTO `{$table}` ({$columnList}) VALUES\n"
                .$valueLines->implode(",\n")
                .self::STATEMENT_SEPARATOR;
        }

        return $sql;
    }

    /**
     * Restores the database from a backup file's contents.
     *
     * Note: MySQL auto-commits DDL statements (DROP/CREATE TABLE), so this
     * transaction protects the INSERT statements but cannot undo a table
     * that has already been dropped and recreated if a later statement
     * fails. In practice this only matters if the .sql file itself is
     * corrupted --- a backup produced by dump() above is always safe to
     * restore in full. Always take a fresh backup before restoring an
     * older one, just in case.
     */
    public function restore(string $sqlContent): void
    {
        $statements = array_filter(
            array_map('trim', explode(self::STATEMENT_SEPARATOR, $sqlContent)),
            fn ($statement) => $statement !== '' && ! str_starts_with($statement, '--')
        );

        DB::beginTransaction();

        try {
            foreach ($statements as $statement) {
                DB::unprepared($statement);
            }
            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            throw $e;
        }
    }
}
