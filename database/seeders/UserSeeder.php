<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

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
            'name' => 'Administrator',
            'status' => 1,
            'role' => /* 'NMAB' */ 'SA',
            'email' => 'administrator@gmail.com',
            'password' => Hash::make('administrator'),
            'created_by' => 1,
            'updated_by' => 1,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        DB::table('users')->insert([
            'name' => 'Developer',
            'status' => 1,
            'role' => /* 'NMAB' */ 'SA',
            'email' => 'developer@gmail.com',
            'password' => Hash::make('developer'),
            'created_by' => 2,
            'updated_by' => 2,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        DB::table('users')->insert([
            'name' => 'Programmer',
            'status' => 1,
            'role' => /* 'NMAB' */ 'SA',
            'email' => 'programmer@gmail.com',
            'password' => Hash::make('programmer'),
            'created_by' => 3,
            'updated_by' => 3,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        DB::table('users')->insert([
            'name' => 'User',
            'status' => 0,
            'role' => /* 'MCF' */ 'FIN',
            'email' => 'user@gmail.com',
            'password' => Hash::make('user'),
            'created_by' => 4,
            'updated_by' => 4,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        DB::table('users')->insert([
            'name' => 'Akbar Bintang Mahendra',
            'status' => 1,
            'role' => /* 'NMAB' */ 'SA',
            'email' => 'akbarbintangmahendra@gmail.com',
            'password' => Hash::make('akbarbintangm'),
            'created_by' => 5,
            'updated_by' => 5,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);
    }
}
