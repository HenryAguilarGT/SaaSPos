<?php

use App\Services\Database\SqliteToMysqlImporter;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('data:migrate-sqlite-to-mysql {--source=database/database.sqlite}', function (SqliteToMysqlImporter $importer) {
    $source = base_path((string) $this->option('source'));

    $this->info("Importando datos desde SQLite: {$source}");

    $counts = $importer->import($source);

    $this->newLine();
    $this->info('Importación completada.');

    foreach ($counts as $table => $count) {
        $this->line(" - {$table}: {$count}");
    }
})->purpose('Importa datos desde SQLite hacia MySQL preservando IDs y relaciones');
