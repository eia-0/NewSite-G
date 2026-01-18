<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('furniture_prices')->insert([
            ['type' => 'табурет', 'price' => 500],
            ['type' => 'стул', 'price' => 1500],
            ['type' => 'кресло', 'price' => 3000],
            ['type' => 'диван', 'price' => 10000],
        ]);

        // Администратор
        User::create([
            'firstname' => 'Admin',
            'middlename' => 'Admin',
            'lastname' => 'Admin',
            'email' => 'admin@example.com',
            'login' => 'admin',
            'password' => Hash::make('admin2025'),
            'tel' => '+79999999999',
            'role' => 'admin',
        ]);
    }
}