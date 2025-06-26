<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Project;

class ProjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Membuat project "General" jika belum ada
        Project::firstOrCreate(
            ['id' => 1],
            ['name' => 'General'] 
        );

    }
}