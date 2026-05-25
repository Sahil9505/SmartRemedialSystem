<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ImportSqliteDatabase extends Command
{
    protected $signature = 'app:import-sqlite-database
        {source? : Path to the sqlite database file}
        {--truncate : Truncate MySQL tables before importing}
    ';

    protected $description = 'Import legacy SQLite data into the MySQL database.';

    public function handle(): int
    {
        $sourcePath = $this->argument('source') ?: database_path('database.sqlite');

        if (! is_string($sourcePath) || ! file_exists($sourcePath)) {
            $this->error("SQLite source database not found at: {$sourcePath}");

            return self::FAILURE;
        }

        Config::set('database.connections.sqlite.database', $sourcePath);
        DB::purge('sqlite');
        DB::reconnect('sqlite');

        $ignoredTables = [
            'migrations',
            'sessions',
            'cache',
            'cache_locks',
            'jobs',
            'job_batches',
            'failed_jobs',
            'password_reset_tokens',
        ];

        $tables = collect(DB::connection('sqlite')->select("SELECT name FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%'"))
            ->pluck('name')
            ->reject(fn ($table) => in_array($table, $ignoredTables, true))
            ->values();

        if ($tables->isEmpty()) {
            $this->warn('No importable tables were found in the SQLite database.');

            return self::SUCCESS;
        }

        if ($this->option('truncate')) {
            DB::connection('mysql')->statement('SET FOREIGN_KEY_CHECKS=0');
            foreach ($tables as $table) {
                if (Schema::connection('mysql')->hasTable($table)) {
                    DB::connection('mysql')->table($table)->truncate();
                }
            }
            DB::connection('mysql')->statement('SET FOREIGN_KEY_CHECKS=1');
        }

        $totalImported = 0;

        foreach ($tables as $table) {
            if (! Schema::connection('mysql')->hasTable($table)) {
                $this->warn("Skipping {$table}; table does not exist in MySQL.");
                continue;
            }

            $columns = Schema::connection('mysql')->getColumnListing($table);
            $rows = DB::connection('sqlite')->table($table)->get();

            if ($rows->isEmpty()) {
                $this->line("{$table}: no rows to import.");
                continue;
            }

            $payload = $rows->map(function ($row) use ($columns) {
                $row = (array) $row;

                return array_intersect_key($row, array_flip($columns));
            })->all();

            foreach (array_chunk($payload, 500) as $chunk) {
                DB::connection('mysql')->table($table)->insertOrIgnore($chunk);
                $totalImported += count($chunk);
            }

            $this->info("Imported {$table}: " . count($payload) . ' rows');
        }

        $this->newLine();
        $this->info("SQLite import complete. Processed {$totalImported} rows.");

        return self::SUCCESS;
    }
}
