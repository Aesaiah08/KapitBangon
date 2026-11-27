<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'role_id',
        'name',
        'email',
        'password',
        'is_active',
        'last_login_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_login_at' => 'datetime',
            'is_active' => 'boolean',
            'password' => 'hashed',
        ];
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    public function hasRole(string|array $roles): bool
    {
        $roleName = $this->role?->name;
        if (! $roleName) {
            return false;
        }

        return in_array($roleName, (array) $roles, true);
    }

    public function hasPermission(string $permission): bool
    {
        if (! $this->role) {
            return false;
        }

        if ($this->role->name === Role::SUPER_ADMIN) {
            return true;
        }

        return $this->role->permissions()->where('name', $permission)->exists();
    }

    /**
     * @return list<string>
     */
    public function permissionNames(): array
    {
        if (! $this->role) {
            return [];
        }

        if ($this->role->name === Role::SUPER_ADMIN) {
            return Permission::query()->pluck('name')->all();
        }

        return $this->role->permissions()->pluck('name')->all();
    }
}
