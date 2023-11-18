<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Artisan;

class RunAllSeeders extends Command
{
    protected $signature = 'db:seed-all';
    protected $description = 'Run all seeders for all tables';

    public function handle()
    {
        $tables = \DB::select('SHOW TABLES');
        foreach ($tables as $table) {
            $tableName = reset($table);
            $seederClassName = ucfirst(Str::camel($tableName)) . 'TableSeeder';
            if (class_exists($seederClassName)) {
                $this->info("Seeding: $seederClassName");
                Artisan::call('db:seed', ['--class' => $seederClassName]);
            }
        }
        $this->info('All seeders have been run.');
    }
}
