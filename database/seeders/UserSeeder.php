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
            'name' => 'Administrator',
            'status' => 'Aktif',
            'role' => 'Super Admin',
            'profile' => 'administrator.png',
            'email' => 'administrator@gmail.com',
            'password' => Hash::make('administrator'),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        DB::table('users')->insert([
            'name' => 'Developer',
            'status' => 'Aktif',
            'role' => 'Super Admin',
            'profile' => 'developer.png',
            'email' => 'developer@gmail.com',
            'password' => Hash::make('developer'),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        DB::table('users')->insert([
            'name' => 'User',
            'status' => 'Nonaktif',
            'role' => 'User',
            'profile' => 'user.png',
            'email' => 'user@gmail.com',
            'password' => Hash::make('user'),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);
    }
}
