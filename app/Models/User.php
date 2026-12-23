<?php

namespace App\Models;

use App\Enums\AccountType;
use App\Enums\RoleName;
use App\Enums\UserStatus;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

// account_type and status are deliberately not mass assignable.
#[Fillable(['name', 'username', 'email', 'phone', 'password', 'locale'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'account_type' => AccountType::class,
            'status' => UserStatus::class,
        ];
    }

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class);
    }

    public function studentProfile(): HasOne
    {
        return $this->hasOne(StudentProfile::class);
    }

    public function parentProfile(): HasOne
    {
        return $this->hasOne(ParentProfile::class);
    }

    public function passwordRecoveryRequests(): HasMany
    {
        return $this->hasMany(PasswordRecoveryRequest::class);
    }

    public function isActive(): bool
    {
        return $this->status === UserStatus::Active && ! $this->trashed();
    }

    public function hasRole(RoleName|string $role): bool
    {
        $roleName = $role instanceof RoleName ? $role->value : $role;

        return $this->isActive()
            && $this->roles()->where('name', $roleName)->exists();
    }

    public function activeRole(): ?string
    {
        if (! $this->isActive()) {
            return null;
        }

        $activeRoles = array_map(fn (RoleName $case) => $case->value, RoleName::cases());

        return $this->roles()
            ->whereIn('name', $activeRoles)
            ->value('name');
    }

    public function hasPermission(string $permission): bool
    {
        return $this->isActive()
            && $this->roles()->whereHas('permissions', fn ($q) => $q->where('name', $permission))->exists();
    }

    /** @return list<string> */
    public function permissionNames(): array
    {
        if (! $this->isActive() || $this->account_type !== AccountType::Staff) {
            return [];
        }

        return $this->roles()
            ->with('permissions:id,name')
            ->get()
            ->flatMap(fn (Role $role) => $role->permissions->pluck('name'))
            ->unique()
            ->values()
            ->all();
    }

    public function revokeAllAuthTokens(): void
    {
        $this->tokens()->delete();
    }
}
