<?php

namespace App\Console\Commands;

use App\Services\DatabaseSqlExporter;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class DatabaseBackUp extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'database:backup';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $backupDir = storage_path().'/app/public/backup';
        if (!is_dir($backupDir)) {
            @mkdir($backupDir, 0755, true);
        }

        foreach (glob($backupDir.'/*') as $filename) {
            $path = $backupDir.'/'.basename($filename);
            @unlink($path);
        }

        $filename = 'backup-'.Carbon::now()->format('Y-m-d').'.sql';
        $outputPath = $backupDir.'/'.$filename;

        try {
            /** @var DatabaseSqlExporter $exporter */
            $exporter = app(DatabaseSqlExporter::class);
            $exporter->export(DB::connection(), $outputPath);
        } catch (\Throwable $e) {
            if (file_exists($outputPath)) {
                @unlink($outputPath);
            }
            $this->line('ERROR_DETAILS: '.$e->getMessage());
            return 1;
        }

        if (!file_exists($outputPath) || filesize($outputPath) === 0) {
            $this->line('ERROR_DETAILS: Backup file is empty or missing after export.');
            return 1;
        }

        return 0;
    }
}
