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

        User::firstOrCreate(
            ['email' => 'admin@example.com'], // Cari berdasarkan ini
            [
                'name'     => 'Administrator',
                'password' => Hash::make('1'),
                'role_id'  => $adminRole->id,
            ]
        );


        User::firstOrCreate(
            ['email' => 'pic@example.com'], // Cari berdasarkan ini
            [
                'name'     => 'PIC User',
                'password' => Hash::make('1'),
                'role_id'  => $picRole->id,
            ]
        );
    }
}