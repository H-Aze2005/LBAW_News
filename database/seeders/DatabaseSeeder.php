<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    /**
     * Runs database/news-hive-seed.sql
     * The SQL reads current_setting('app.schema', true) and defaults to 'news-hive'.
     */
    public function run(): void
    {
        // Get schema name from environment (e.g., .env or .env.testing)
        $schema = env('DB_SCHEMA');

        // Load the raw SQL file
        $path = base_path('database/news-hive-seed.sql');
        $sql = file_get_contents($path);

        // Get a direct PDO connection to avoid Laravel's transaction wrapping
        $pdo = DB::connection()->getPdo();

        // If DB_SCHEMA is set, expose it to the SQL script
        if ($schema !== null) {
            $pdo->exec("SELECT set_config('app.schema', '{$schema}', false)");
        }

        // Run the SQL script directly without automatic transaction wrapping because the SQL file contains its own transaction blocks
        $pdo->exec($sql);

        // Show a message in the Artisan console
        $this->command?->info('Database seeded using schema: ' . ($schema ?? 'News Hive (default)'));
    }
}
