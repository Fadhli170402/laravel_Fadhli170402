<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class patients extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('patients')->insert([
            'name' => 'Jhon Doe',
            'address' => 'Jl. Merdeka No.123, Bandung',
            'phone_number' => '081234567890',
            'hospital_id' => 1
        ]);
    }
}
