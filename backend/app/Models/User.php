<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasApiTokens;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'is_active',
        'last_login_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'last_login_at' => 'datetime',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Check if user has a specific role
     */
    public function hasRole(string $role): bool
    {
        return $this->role === $role;
    }

    /**
     * Check if user has any of the given roles
     */
    public function hasAnyRole(array $roles): bool
    {
        return in_array($this->role, $roles);
    }

    /**
     * Get user abilities based on role
     */
    public function getAbilities(): array
    {
        return match($this->role) {
            'developer' => [
                'user:create', 'user:read', 'user:update', 'user:delete',
                'category:create', 'category:read', 'category:update', 'category:delete',
                'product:create', 'product:read', 'product:update', 'product:delete',
                'transaction:create', 'transaction:read', 'transaction:update', 'transaction:delete',
                'payment-method:create', 'payment-method:read', 'payment-method:update', 'payment-method:delete',
                'report:read', 'system:admin'
            ],
            'manager' => [
                'user:create', 'user:read', 'user:update',
                'category:create', 'category:read', 'category:update', 'category:delete',
                'product:create', 'product:read', 'product:update', 'product:delete',
                'transaction:create', 'transaction:read', 'transaction:update',
                'payment-method:read', 'payment-method:update',
                'report:read'
            ],
            'cashier' => [
                'product:read',
                'transaction:create', 'transaction:read',
                'payment-method:read'
            ],
            default => []
        };
    }
}
