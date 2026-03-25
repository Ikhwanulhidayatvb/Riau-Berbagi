<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('users')->delete();
        
        DB::table('users')->insert(array (
            0 => 
            array (
                'id' => 6,
                'name' => 'wan',
                'role' => 'admin',
                'saldo' => 0,
                'email' => 'ikhwanulhidayat22@gmail.com',
                'email_verified_at' => NULL,
                'password' => '$2y$12$ospRRnvHzLmG45Tlfwhh2.XYoRugD1WPLpkhBOHAfQSHGqTfrsQBu',
                'remember_token' => 'oZpCOoTmavA2ESs7jCvFmaNlXqOmUCuGKARZx7bqwRVpVpYCqpYRxLV9x4fb',
                'created_at' => '2024-03-30 21:57:12',
                'updated_at' => '2024-03-30 21:57:12',
            ),
        ));
    }
}
