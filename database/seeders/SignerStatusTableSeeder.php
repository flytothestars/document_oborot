<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SignerStatusTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('signer_statuses')->insert([
            ['id' => 1, 'name' => 'Ожидает подписания', 'slug' => 'pending'],
            ['id' => 2, 'name' => 'Ожидает предыдущего подписанта', 'slug' => 'waiting_previous'],
            ['id' => 3, 'name' => 'Ознакомился', 'slug' => 'viewed'],
            ['id' => 4, 'name' => 'Подписал', 'slug' => 'signed'],
            ['id' => 5, 'name' => 'Отказался подписывать', 'slug' => 'rejected'],
            ['id' => 6, 'name' => 'Истёк срок', 'slug' => 'expired'],
            ['id' => 7, 'name' => 'Отозван', 'slug' => 'revoked'],
            ['id' => 8, 'name' => 'Ошибка подписания', 'slug' => 'error'],
        ]);
    }
}
