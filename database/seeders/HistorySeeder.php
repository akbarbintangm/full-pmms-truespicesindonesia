<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class HistorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('histories')->insert([
            'name_history' => 'Register',
            'content_history' => 'Pendaftaran Akun berhasil',
            'alert_history' => 'success',
            'action_history' => 'user-add',
            'status' => 1,
            'created_by' => 1,
            'created_at' => Carbon::now(),
            'updated_by' => 1,
            'updated_at' => Carbon::now(),
        ]);

        DB::table('histories')->insert([
            'name_history' => 'Confirm User',
            'content_history' => 'Akun Anda Terkonfirmasi',
            'alert_history' => 'success',
            'action_history' => 'user-add',
            'status' => 1,
            'created_by' => 1,
            'created_at' => Carbon::now(),
            'updated_by' => 1,
            'updated_at' => Carbon::now(),
        ]);

        DB::table('histories')->insert([
            'name_history' => 'Register',
            'content_history' => 'Pendaftaran Akun berhasil',
            'alert_history' => 'success',
            'action_history' => 'user-add',
            'status' => 1,
            'created_by' => 2,
            'created_at' => Carbon::now(),
            'updated_by' => 2,
            'updated_at' => Carbon::now(),
        ]);

        DB::table('histories')->insert([
            'name_history' => 'Confirm User',
            'content_history' => 'Akun Anda Terkonfirmasi',
            'alert_history' => 'success',
            'action_history' => 'user-add',
            'status' => 1,
            'created_by' => 2,
            'created_at' => Carbon::now(),
            'updated_by' => 2,
            'updated_at' => Carbon::now(),
        ]);

        DB::table('histories')->insert([
            'name_history' => 'Register',
            'content_history' => 'Pendaftaran Akun berhasil',
            'alert_history' => 'success',
            'action_history' => 'user-add',
            'status' => 1,
            'created_by' => 3,
            'created_at' => Carbon::now(),
            'updated_by' => 3,
            'updated_at' => Carbon::now(),
        ]);

        DB::table('histories')->insert([
            'name_history' => 'Confirm User',
            'content_history' => 'Akun Anda Terkonfirmasi',
            'alert_history' => 'success',
            'action_history' => 'user-add',
            'status' => 1,
            'created_by' => 3,
            'created_at' => Carbon::now(),
            'updated_by' => 3,
            'updated_at' => Carbon::now(),
        ]);

        DB::table('histories')->insert([
            'name_history' => 'Register',
            'content_history' => 'Pendaftaran Akun berhasil',
            'alert_history' => 'success',
            'action_history' => 'user-add',
            'status' => 1,
            'created_by' => 4,
            'created_at' => Carbon::now(),
            'updated_by' => 4,
            'updated_at' => Carbon::now(),
        ]);

        DB::table('histories')->insert([
            'name_history' => 'Unconfirm User',
            'content_history' => 'Akun Anda belum diverifikasi',
            'alert_history' => 'danger',
            'action_history' => 'user-remove',
            'status' => 1,
            'created_by' => 4,
            'created_at' => Carbon::now(),
            'updated_by' => 4,
            'updated_at' => Carbon::now(),
        ]);

        DB::table('histories')->insert([
            'name_history' => 'Register',
            'content_history' => 'Pendaftaran Akun berhasil',
            'alert_history' => 'success',
            'action_history' => 'user-add',
            'status' => 1,
            'created_by' => 5,
            'created_at' => Carbon::now(),
            'updated_by' => 5,
            'updated_at' => Carbon::now(),
        ]);

        DB::table('histories')->insert([
            'name_history' => 'Confirm User',
            'content_history' => 'Akun Anda Terkonfirmasi',
            'alert_history' => 'success',
            'action_history' => 'user-add',
            'status' => 1,
            'created_by' => 5,
            'created_at' => Carbon::now(),
            'updated_by' => 5,
            'updated_at' => Carbon::now(),
        ]);
    }
}
