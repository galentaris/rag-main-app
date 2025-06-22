<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Role::create(['name' => 'Admin', 'description' => 'Administrator with full access']);
        Role::create(['name' => 'PIC Project', 'description' => 'Person in Charge for a specific project']);
    }
}
