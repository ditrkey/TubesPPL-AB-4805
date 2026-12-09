<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
//use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'role',
    ];

    public function setRoleAttribute(string $value): void
    {
        $role = strtolower(trim($value));
        $aliases = ['warga tel-u', 'warga tel u', 'warga telkom university', 'citizen'];
        $this->attributes['role'] = in_array($role, $aliases, true) ? 'warga' : $role;
    }

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'deleted_at' => 'datetime',
        ];
    }

    /**
     * Reports submitted by this user.
     */
    public function reports(): HasMany
    {
        return $this->hasMany(Report::class, 'user_id');
    }

    /**
     * Audit logs created by this user.
     */
    public function auditLogs(): HasMany
    {
        return $this->hasMany(AuditLog::class, 'user_id');
    }

    /**
     * Field assignments assigned to this user.
     */
    public function fieldAssignments(): HasMany
    {
        return $this->hasMany(FieldAssignment::class, 'user_id');
    }

    public function sosAlerts(): HasMany
    {
        return $this->hasMany(SOSAlert::class, 'user_id');
    }

    public function articles(): HasMany
    {
        return $this->hasMany(Article::class, 'user_id');
    }

    public function inventories(): HasMany
    {
        return $this->hasMany(Inventory::class, 'user_id');
    }

    /**
     * Role checking helper.
     */
    public function hasAnyRole(string|array $roles): bool
    {
        return $this->hasRole($roles);
    }

    public function hasRole(string|array $roles): bool
    {
        if (is_string($roles)) {
            $roles = explode('|', $roles);
        }

        $normalized = array_map(fn ($r) => strtolower(trim($r)), $roles);
        $userRole = strtolower($this->role ?? '');

        return in_array($userRole, $normalized, true);
    }

    public function isAdmin(): bool
    {
        return $this->hasRole(['admin', 'superadmin']);
    }

    public function isSuperAdmin(): bool
    {
        return $this->hasRole('superadmin');
    }
}
