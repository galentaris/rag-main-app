<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $adminRole = Role::where('name', 'Admin')->firstOrFail();
        $picRole   = Role::where('name', 'PIC Project')->firstOrFail();

        User::create([
            'name'     => 'Administrator',
            'email'    => 'admin@example.com',
            'password' => Hash::make('1'),
            'role_id'  => $adminRole->id,
        ]);

        User::create([
            'name'     => 'PIC User',
            'email'    => 'pic@example.com',
            'password' => Hash::make('1'),
            'role_id'  => $picRole->id,
        ]);
    }
}