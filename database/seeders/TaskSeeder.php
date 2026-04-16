<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Task;

class TaskSeeder extends Seeder
{
    public function run(): void
    {
        Task::insert([
            [
                'title' => 'Купить молоко',
                'description' => null,
                'status' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Ответить на письмо',
                'description' => null,
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Записаться к врачу',
                'description' => null,
                'status' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
