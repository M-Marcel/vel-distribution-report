<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TestDataSeeder extends Seeder
{
    public function run(): void
    {
        $sqlFile = database_path('../nxm_assessment_2023.sql');

        if (! file_exists($sqlFile)) {
            $this->command->error("SQL dump not found at: {$sqlFile}");

            return;
        }

        DB::unprepared(file_get_contents($sqlFile));
        $this->command->info('Test data imported successfully.');
    }
}
