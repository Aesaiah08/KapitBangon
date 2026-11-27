<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $superAdminRole = Role::query()->where('name', Role::SUPER_ADMIN)->first();
        $editorRole = Role::query()->where('name', Role::CONTENT_EDITOR)->first();

        User::query()->updateOrCreate(
            ['email' => 'admin@kapitbangon.org'],
            [
                'role_id' => $superAdminRole?->id,
                'name' => 'Aesaiah Marion Datu',
                'password' => Hash::make('KapItAdmin!2026'),
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        User::query()->updateOrCreate(
            ['email' => 'editor@kapitbangon.org'],
            [
                'role_id' => $editorRole?->id,
                'name' => 'Angelica Mae Cruz',
                'password' => Hash::make('KapItEditor!2026'),
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );
    }
}
