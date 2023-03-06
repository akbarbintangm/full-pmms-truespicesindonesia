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
        /* All Directives */
        DB::table('menu_accesses')->insert([
            'role' => 'Super Admin',
            'kode_role' => 'SA',
            'list_menu' => 'Semua',
            'status' => 1,
            'created_by' => 1,
            'updated_by' => 1,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        DB::table('menu_accesses')->insert([
            'role' => 'Finance',
            'kode_role' => 'FIN',
            'list_menu' => 'Semua',
            'status' => 1,
            'created_by' => 1,
            'updated_by' => 1,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        DB::table('menu_accesses')->insert([
            'role' => 'Direktur Utama',
            'kode_role' => 'DU',
            'list_menu' => 'Semua',
            'status' => 1,
            'created_by' => 1,
            'updated_by' => 1,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        DB::table('menu_accesses')->insert([
            'role' => 'Manager Operasional',
            'kode_role' => 'MO',
            'list_menu' => 'Semua',
            'status' => 1,
            'created_by' => 1,
            'updated_by' => 1,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        DB::table('menu_accesses')->insert([
            'role' => 'HRD',
            'kode_role' => 'HRD',
            'list_menu' => 'Semua',
            'status' => 1,
            'created_by' => 1,
            'updated_by' => 1,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        DB::table('menu_accesses')->insert([
            'role' => 'Auditor',
            'kode_role' => 'AUD',
            'list_menu' => 'Semua',
            'status' => 1,
            'created_by' => 1,
            'updated_by' => 1,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        /* Warehousing */
        DB::table('menu_accesses')->insert([
            'role' => 'Kepala Warehouse',
            'kode_role' => 'KW',
            'list_menu' => 'Master Data, Dashboard, Incoming, Transfer Produksi, Share Line (Sisa Hasil), Sample QC, Metal Detector, Rapid Test, Racking, OKKPD, Shipment',
            'status' => 1,
            'created_by' => 1,
            'updated_by' => 1,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        DB::table('menu_accesses')->insert([
            'role' => 'Admin Warehouse',
            'kode_role' => 'AWH',
            'list_menu' => 'Master Data, Dashboard, Incoming, Transfer Produksi, Share Line (Sisa Hasil), Sample QC, Metal Detector, Rapid Test, Racking, OKKPD, Shipment',
            'status' => 1,
            'created_by' => 1,
            'updated_by' => 1,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        DB::table('menu_accesses')->insert([
            'role' => 'Kepala Quality Control',
            'kode_role' => 'KQC',
            'list_menu' => 'Master Data, Dashboard, Incoming, Sample QC, Rapid Test, Racking, OKKPD, Shipment',
            'status' => 1,
            'created_by' => 1,
            'updated_by' => 1,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        DB::table('menu_accesses')->insert([
            'role' => 'Quality Control',
            'kode_role' => 'QC',
            'list_menu' => 'Master Data, Dashboard, Incoming, Sample QC, Rapid Test, Racking, OKKPD, Shipment',
            'status' => 1,
            'created_by' => 1,
            'updated_by' => 1,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        /* Production */
        DB::table('menu_accesses')->insert([
            'role' => 'Kepala Produksi',
            'kode_role' => 'KP',
            'list_menu' => 'Master Data, Dashboard, Incoming, Transfer Produksi, Share Line, Sample QC, Metal Detector, Rapid Test',
            'status' => 1,
            'created_by' => 1,
            'updated_by' => 1,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        DB::table('menu_accesses')->insert([
            'role' => 'Supervisor Produksi',
            'kode_role' => 'SP',
            'list_menu' => 'Master Data, Dashboard, Incoming, Transfer Produksi, Share Line, Sample QC, Metal Detector, Rapid Test',
            'status' => 1,
            'created_by' => 1,
            'updated_by' => 1,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        DB::table('menu_accesses')->insert([
            'role' => 'Admin Produksi',
            'kode_role' => 'AP',
            'list_menu' => 'Transfer Produksi, Share Line, Sample QC, Metal Detector, Rapid Test',
            'status' => 1,
            'created_by' => 1,
            'updated_by' => 1,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        /* Staff */
        DB::table('menu_accesses')->insert([
            'role' => 'Karyawan Buruh',
            'kode_role' => 'KB',
            'list_menu' => 'Tidak Ada',
            'status' => 1,
            'created_by' => 1,
            'updated_by' => 1,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);
    }
}
