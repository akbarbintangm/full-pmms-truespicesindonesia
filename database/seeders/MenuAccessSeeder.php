<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Carbon;

class MenuAccessSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('menu_accesses')->insert([
            'role' => 'Supervisor',
            'kode_role' => 'SUP',
            'list_menu' => 'Kedatangan Bahan Baku,Transfer Produksi,Cracking',
            'status' => 'Aktif',
            'created_by' => 1,
            'updated_by' => 1,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        DB::table('menu_accesses')->insert([
            'role' => 'Super Admin',
            'kode_role' => 'SA',
            'list_menu' => 'Kedatangan Bahan Baku,Transfer Produksi,Cracking',
            'status' => 'Aktif',
            'created_by' => 1,
            'updated_by' => 1,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        DB::table('menu_accesses')->insert([
            'role' => 'Finance',
            'kode_role' => 'FIN',
            'list_menu' => 'Kedatangan Bahan Baku',
            'status' => 'Aktif',
            'created_by' => 1,
            'updated_by' => 1,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);
    }
}
