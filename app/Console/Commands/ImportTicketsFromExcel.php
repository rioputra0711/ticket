<?php

namespace App\Console\Commands;

use App\Services\TicketExcelImporter;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ImportTicketsFromExcel extends Command
{
    protected $signature = 'tickets:import {file : Path to the Excel file}';

    protected $description = 'Import tickets from the reference Excel workbook';

    public function handle(TicketExcelImporter $importer): int
    {
        $path = (string) $this->argument('file');

        if (! is_file($path)) {
            $this->error("File not found: {$path}");

            return self::FAILURE;
        }

        $count = DB::transaction(fn (): int => $importer->import($path));

        $this->info("Imported {$count} tickets from {$path}");

        return self::SUCCESS;
    }
}
