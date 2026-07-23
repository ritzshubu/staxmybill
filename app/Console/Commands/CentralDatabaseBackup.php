<?php

namespace App\Console\Commands;

use App\Services\DatabaseSqlExporter;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class CentralDatabaseBackup extends Command
{
    protected $signature = 'central:backup';

    protected $description = 'Create a secured backup of the central database (retained, stored outside public).';

    public function handle()
    {
        $backupDir = storage_path('app/backups/central');
        if (! is_dir($backupDir)) {
            @mkdir($backupDir, 0700, true);
        }

        // Protect the folder against direct web access even if the path is exposed
        $htaccess = $backupDir . '/.htaccess';
        if (! file_exists($htaccess)) {
            @file_put_contents($htaccess, "Deny from all\n");
        }
        $indexHtml = $backupDir . '/index.html';
        if (! file_exists($indexHtml)) {
            @file_put_contents($indexHtml, '');
        }

        $timestamp = Carbon::now()->format('Y-m-d_His');
        $filename  = 'central-backup-' . $timestamp . '.sql';
        $outputPath = $backupDir . '/' . $filename;

        try {
            /** @var DatabaseSqlExporter $exporter */
            $exporter = app(DatabaseSqlExporter::class);
            $exporter->export(DB::connection(), $outputPath);
        } catch (\Throwable $e) {
            if (file_exists($outputPath)) {
                @unlink($outputPath);
            }
            $this->line('ERROR_DETAILS: ' . $e->getMessage());
            return 1;
        }

        if (! file_exists($outputPath) || filesize($outputPath) === 0) {
            $this->line('ERROR_DETAILS: Backup file is empty or missing after export.');
            if (file_exists($outputPath)) {
                @unlink($outputPath);
            }
            return 1;
        }

        @chmod($outputPath, 0600);

        $this->line('BACKUP_FILE: ' . $filename);
        return 0;
    }
}
