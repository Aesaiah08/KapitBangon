<?php

namespace App\Console\Commands;

use App\Models\Role;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class CreateAdminCommand extends Command
{
    protected $signature = 'cms:create-admin
                            {--name= : Full name of the administrator}
                            {--email= : Email address}
                            {--password= : Password (min 8 characters)}
                            {--role=super_admin : Role name (super_admin, administrator, content_editor)}';

    protected $description = 'Create or promote a CMS administrator account';

    public function handle(): int
    {
        $name = $this->option('name') ?: $this->ask('Administrator name', 'KapItBangon Admin');
        $email = $this->option('email') ?: $this->ask('Administrator email');
        $password = $this->option('password') ?: $this->secret('Password (min 8 characters)');
        $roleName = (string) $this->option('role');

        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->error('Please provide a valid email address.');
            return self::FAILURE;
        }

        if (strlen((string) $password) < 8) {
            $this->error('Password must be at least 8 characters.');
            return self::FAILURE;
        }

        $role = Role::query()->where('name', $roleName)->first();
        if (! $role) {
            $this->error("Role '{$roleName}' was not found. Run php artisan db:seed first.");
            return self::FAILURE;
        }

        $user = User::withTrashed()->updateOrCreate(
            ['email' => $email],
            [
                'role_id' => $role->id,
                'name' => $name,
                'password' => Hash::make($password),
                'is_active' => true,
                'deleted_at' => null,
            ]
        );

        $this->info("CMS user ready: {$user->email} (Role: {$role->label})");

        return self::SUCCESS;
    }
}
