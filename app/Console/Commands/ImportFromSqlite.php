<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;

class ImportFromSqlite extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'db:import-sqlite-old
                            {--tables= : Comma-separated list of tables to import}
                            {--skip= : Comma-separated list of tables to skip}
                            {--truncate : Truncate destination tables before import}
                            {--chunk=500 : Chunk size for reading rows from SQLite}';

    /**
     * The console command description.
     */
    protected $description = 'Import data from the legacy SQLite file (sqlite_old connection) into the current default DB (e.g., MySQL).';

    public function handle(): int
    {
        $sourceConnection = 'sqlite_old';
        $targetConnection = Config::get('database.default');

        if ($targetConnection === $sourceConnection) {
            $this->error('Target connection matches source connection. Update your DB settings first.');
            return self::FAILURE;
        }

        // Verify connections
        try {
            DB::connection($sourceConnection)->getPdo();
        } catch (\Throwable $e) {
            $this->error('Cannot connect to source sqlite_old: '.$e->getMessage());
            return self::FAILURE;
        }
        try {
            DB::connection($targetConnection)->getPdo();
        } catch (\Throwable $e) {
            $this->error('Cannot connect to target '.$targetConnection.': '.$e->getMessage());
            return self::FAILURE;
        }

        $chunkSize = (int) $this->option('chunk');
        if ($chunkSize < 1) {
            $chunkSize = 500;
        }

        // Determine tables to import
        $tablesOption = $this->option('tables');
        $skipOption = $this->option('skip');

        $skip = $skipOption ? array_filter(array_map('trim', explode(',', (string) $skipOption))) : [];
        $tables = [];

        if ($tablesOption) {
            $tables = array_filter(array_map('trim', explode(',', (string) $tablesOption)));
        } else {
            // read table list directly from sqlite_master
            $raw = DB::connection($sourceConnection)->select("SELECT name FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%' ORDER BY name");
            $tables = array_map(function ($row) {
                return is_object($row) ? $row->name : Arr::get((array) $row, 'name');
            }, $raw);
        }

        // Filter skip list
        $tables = array_values(array_diff($tables, $skip));

        if (empty($tables)) {
            $this->warn('No tables to import.');
            return self::SUCCESS;
        }

        // Disable foreign key checks where applicable (MySQL)
        $this->line('Disabling foreign key checks on target...');
        try {
            DB::connection($targetConnection)->statement('SET FOREIGN_KEY_CHECKS=0');
        } catch (\Throwable $e) {
            // Ignore if not supported
        }

        $truncate = (bool) $this->option('truncate');

        foreach ($tables as $table) {
            $this->line("Importing table: {$table}");

            try {
                if ($truncate) {
                    try {
                        DB::connection($targetConnection)->table($table)->truncate();
                    } catch (\Throwable $e) {
                        // Fallback if truncate not supported due to FKs
                        DB::connection($targetConnection)->statement('DELETE FROM `'.$table.'`');
                    }
                }

                // Count rows in source
                $countRow = DB::connection($sourceConnection)->select("SELECT COUNT(*) AS c FROM `{$table}`");
                $total = (int) (is_object($countRow[0] ?? null) ? ($countRow[0]->c ?? 0) : (Arr::get((array) ($countRow[0] ?? []), 'c', 0)));
                $this->line("  Rows to import: {$total}");

                if ($total === 0) {
                    continue;
                }

                // Stream rows in chunks
                $imported = 0;
                $offset = 0;
                while ($offset < $total) {
                    $rows = DB::connection($sourceConnection)
                        ->select("SELECT * FROM `{$table}` LIMIT {$chunkSize} OFFSET {$offset}");

                    if (empty($rows)) {
                        break;
                    }

                    $payload = array_map(function ($r) {
                        return (array) $r;
                    }, $rows);

                    if (!empty($payload)) {
                        DB::connection($targetConnection)->table($table)->insert($payload);
                    }

                    $imported += count($payload);
                    $offset += $chunkSize;
                    $this->line("    Imported {$imported}/{$total}...");
                }

                $this->info("  Done: {$table}");
            } catch (\Throwable $e) {
                $this->error("  Failed: {$table} - ".$e->getMessage());
            }
        }

        // Re-enable foreign key checks
        $this->line('Re-enabling foreign key checks on target...');
        try {
            DB::connection($targetConnection)->statement('SET FOREIGN_KEY_CHECKS=1');
        } catch (\Throwable $e) {
            // Ignore if not supported
        }

        $this->info('Import completed.');
        return self::SUCCESS;
    }
}


