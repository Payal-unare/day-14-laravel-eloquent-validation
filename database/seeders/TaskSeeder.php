<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Task;

class TaskSeeder extends Seeder
{
    public function run(): void
    {
        Task::create([
            'title' => 'Website Development',
            'description' => 'Develop the CleanTech website',
            'status' => 'in_progress',
            'due_date' => '2026-12-20',
        ]);

        Task::create([
            'title' => 'Database Management',
            'description' => 'Manage project database',
            'status' => 'pending',
            'due_date' => '2026-12-25',
        ]);
    }
}