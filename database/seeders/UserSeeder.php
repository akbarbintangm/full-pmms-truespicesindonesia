<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Carbon;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('users')->insert([
            'id' => '1',
            'name' => 'Administrator',
            'status' => 'Aktif',
            'role' => 'NMAB',
            'email' => 'administrator@gmail.com',
            'password' => Hash::make('administrator'),
            'created_by' => 1,
            'updated_by' => 1,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        DB::table('users')->insert([
            'id' => '2',
            'name' => 'Developer',
            'status' => 'Aktif',
            'role' => 'NMAB',
            'email' => 'developer@gmail.com',
            'password' => Hash::make('developer'),
            'created_by' => 1,
            'updated_by' => 1,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        DB::table('users')->insert([
            'id' => '3',
            'name' => 'User',
            'status' => 'Nonaktif',
            'role' => 'MCF',
            'email' => 'user@gmail.com',
            'password' => Hash::make('user'),
            'created_by' => 1,
            'updated_by' => 1,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        DB::table('users')->insert([
            'id' => '4',
            'name' => 'Akbar Bintang Mahendra',
            'status' => 'Aktif',
            'role' => 'NMAB',
            'email' => 'akbarbintangmahendra@gmail.com',
            'password' => Hash::make('akbarbintangm'),
            'created_by' => 1,
            'updated_by' => 1,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);
    }
}
