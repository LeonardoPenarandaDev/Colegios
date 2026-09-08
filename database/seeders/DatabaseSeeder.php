<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        foreach (UserRole::cases() as $role) {
            User::factory()->create([
                'name' => $role->label().' Demo',
                'username' => $role->value,
                'email' => $role->value.'@colegios.test',
                'role' => $role,
                'password' => bcrypt('password'),
            ]);
        }
    }
}
