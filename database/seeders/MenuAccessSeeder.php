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
            'role'=>'Manajer Produksi',
            'kode_role'=>'MP',
            'list_menu'=>'Detail Transfer Produksi, Cracking, Share Line, Sortir, Cutting, Cracking Ulang, Ultraviolet, WIP Produksi, By Product',
            'status'=>1,
            'created_by'=>1,
            'updated_by'=>1,
            'created_at'=>Carbon::now(),
            'updated_at'=>Carbon::now(),
        ]);

        DB::table('menu_accesses')->insert([
            'role'=>'Supervisor Produksi',
            'kode_role'=>'MP',
            'list_menu'=>'Detail Transfer Produksi, Cracking, Share Line, Sortir, Cutting, Cracking Ulang, Ultraviolet, WIP Produksi, By Product',
            'status'=>1,
            'created_by'=>1,
            'updated_by'=>1,
            'created_at'=>Carbon::now(),
            'updated_at'=>Carbon::now(),
        ]);

        DB::table('menu_accesses')->insert([
            'role'=>'Admin Produksi',
            'kode_role'=>'AP',
            'list_menu'=>'Detail Transfer Produksi, Cracking, Share Line, Sortir, Cutting, Cracking Ulang, Ultraviolet, WIP Produksi, By Product',
            'status'=>1,
            'created_by'=>1,
            'updated_by'=>1,
            'created_at'=>Carbon::now(),
            'updated_at'=>Carbon::now(),
        ]);

        DB::table('menu_accesses')->insert([
            'role'=>'Team Leader',
            'kode_role'=>'TL',
            'list_menu'=>'Monitoring Share Line, Cutting, Cracking Ulang, Ultraviolet',
            'status'=>1,
            'created_by'=>1,
            'updated_by'=>1,
            'created_at'=>Carbon::now(),
            'updated_at'=>Carbon::now(),
        ]);

        DB::table('menu_accesses')->insert([
            'role'=>'Admin Warehouse',
            'kode_role'=>'AW',
            'list_menu'=>'Form Transfer Produksi, Incoming Bahan Baku, View Monitoring Produksi',
            'status'=>1,
            'created_by'=>1,
            'updated_by'=>1,
            'created_at'=>Carbon::now(),
            'updated_at'=>Carbon::now(),
        ]);
        
        /* DB::table('menu_accesses')->insert([
            'role'=>'Supervisor',
            'kode_role'=>'SUP',
            'list_menu'=>'',
            'status'=>1,
            'created_by'=>1,
            'updated_by'=>1,
            'created_at'=>Carbon::now(),
            'updated_at'=>Carbon::now(),
        ]);

        DB::table('menu_accesses')->insert([
            'role'=>'Supervisor Produksi',
            'kode_role'=>'SP',
            'list_menu'=>'Detail Transfer Produksi, Cracking, Share Line, Sortir, Cutting, Cracking Ulang, Ultraviolet, WIP Produksi, By Product',
            'status'=>1,
            'created_by'=>1,
            'updated_by'=>1,
            'created_at'=>Carbon::now(),
            'updated_at'=>Carbon::now(),
        ]);

        DB::table('menu_accesses')->insert([
            'role'=>'Super Admin',
            'kode_role'=>'SA',
            'list_menu'=>'All',
            'status'=>1,
            'created_by'=>1,
            'updated_by'=>1,
            'created_at'=>Carbon::now(),
            'updated_at'=>Carbon::now(),
        ]);

        DB::table('menu_accesses')->insert([
            'role'=>'Finance',
            'kode_role'=>'FIN',
            'list_menu'=>'',
            'status'=>1,
            'created_by'=>1,
            'updated_by'=>1,
            'created_at'=>Carbon::now(),
            'updated_at'=>Carbon::now(),
        ]);

        DB::table('menu_accesses')->insert([
            'role'=>'Direktur Utama',
            'kode_role'=>'DU',
            'list_menu'=>'',
            'status'=>1,
            'created_by'=>1,
            'updated_by'=>1,
            'created_at'=>Carbon::now(),
            'updated_at'=>Carbon::now(),
        ]);

        DB::table('menu_accesses')->insert([
            'role'=>'Manager Operasional',
            'kode_role'=>'MO',
            'list_menu'=>'Kedatangan Bahan Baku',
            'status'=>1,
            'created_by'=>1,
            'updated_by'=>1,
            'created_at'=>Carbon::now(),
            'updated_at'=>Carbon::now(),
        ]);

        DB::table('menu_accesses')->insert([
            'role'=>'HRD',
            'kode_role'=>'HRD',
            'list_menu'=>'Kedatangan Bahan Baku',
            'status'=>1,
            'created_by'=>1,
            'updated_by'=>1,
            'created_at'=>Carbon::now(),
            'updated_at'=>Carbon::now(),
        ]);

        DB::table('menu_accesses')->insert([
            'role'=>'Auditor',
            'kode_role'=>'AUD',
            'list_menu'=>'Kedatangan Bahan Baku',
            'status'=>1,
            'created_by'=>1,
            'updated_by'=>1,
            'created_at'=>Carbon::now(),
            'updated_at'=>Carbon::now(),
        ]);

        DB::table('menu_accesses')->insert([
            'role'=>'Kepala Warehouse',
            'kode_role'=>'KWH',
            'list_menu'=>'Kedatangan Bahan Baku',
            'status'=>1,
            'created_by'=>1,
            'updated_by'=>1,
            'created_at'=>Carbon::now(),
            'updated_at'=>Carbon::now(),
        ]);

        DB::table('menu_accesses')->insert([
            'role'=>'Admin Warehouse',
            'kode_role'=>'AWH',
            'list_menu'=>'Kedatangan Bahan Baku',
            'status'=>1,
            'created_by'=>1,
            'updated_by'=>1,
            'created_at'=>Carbon::now(),
            'updated_at'=>Carbon::now(),
        ]);

        DB::table('menu_accesses')->insert([
            'role'=>'Kepala Produksi',
            'kode_role'=>'KP',
            'list_menu'=>'Kedatangan Bahan Baku',
            'status'=>1,
            'created_by'=>1,
            'updated_by'=>1,
            'created_at'=>Carbon::now(),
            'updated_at'=>Carbon::now(),
        ]);

        DB::table('menu_accesses')->insert([
            'role'=>'Admin Produksi',
            'kode_role'=>'AP',
            'list_menu'=>'Kedatangan Bahan Baku',
            'status'=>1,
            'created_by'=>1,
            'updated_by'=>1,
            'created_at'=>Carbon::now(),
            'updated_at'=>Carbon::now(),
        ]);

        DB::table('menu_accesses')->insert([
            'role'=>'Karyawan Buruh',
            'kode_role'=>'KB',
            'list_menu'=>'Transfer Produksi,Cracking',
            'status'=>1,
            'created_by'=>1,
            'updated_by'=>1,
            'created_at'=>Carbon::now(),
            'updated_at'=>Carbon::now(),
        ]);

        DB::table('menu_accesses')->insert([
            'role'=>'Kepala Quality Control',
            'kode_role'=>'KQC',
            'list_menu'=>'Transfer Produksi,Cracking',
            'status'=>1,
            'created_by'=>1,
            'updated_by'=>1,
            'created_at'=>Carbon::now(),
            'updated_at'=>Carbon::now(),
        ]);

        DB::table('menu_accesses')->insert([
            'role'=>'Staff Quality Control',
            'kode_role'=>'SQC',
            'list_menu'=>'Transfer Produksi,Cracking',
            'status'=>1,
            'created_by'=>1,
            'updated_by'=>1,
            'created_at'=>Carbon::now(),
            'updated_at'=>Carbon::now(),
        ]); */
    } 
}
