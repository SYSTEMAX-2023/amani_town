<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Collection;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'fname',
        'lname',
        'email',
        'phone',
        'address',
        'password',
        'user_type',
        'status',
        'code',
        'nida_number',
        'user_photo',
        'id_attachment',
        'verified',
        'ward',
        'district',
        'region',
        'role_id'
    ];

    /**
     * The attributes that should be hidden for serialization.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function nextOfKins(): User|HasMany
    {
        return $this->hasMany(NextOfKin::class, 'user_id');
    }

    public function booking(): User|HasMany
    {
        return $this->hasMany(Booking::class, 'user_id');
    }

    public function payment(): User|HasMany
    {
        return $this->hasMany(Payment::class, 'user_id');
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class, 'role_id');
    }

    public function roleSlug(): ?string
    {
        return $this->role?->slug;
    }

    protected function permissionCacheKey(): string
    {
        return "user_permissions:{$this->id}";
    }

    public function clearPermissionCache(): void
    {
        cache()->forget($this->permissionCacheKey());
    }

    public function allPermissions(): Collection
    {
        return cache()->remember($this->permissionCacheKey(), 3600, function () {
            if ($this->role) {
                // load permissions as a Collection
                return $this->role->permissions()->get()->unique('id')->values();
            }
            return collect([]);
        });
    }

    public function hasPermission(string $slug): bool
    {
        $perms = $this->allPermissions();

        if (str_ends_with($slug, '.*')) {
            $prefix = rtrim($slug, '*');
            return $perms->contains(fn($p) => str_starts_with($p->slug, $prefix));
        }

        return $perms->contains(fn($p) => $p->slug === $slug || $this->matchesWildcard($slug, $p->slug));
    }

    public function hasPerm(?string $moduleSlug, ?string $subModuleSlug, string $action): bool
    {
        $candidates = [];
        if ($subModuleSlug) {
            $candidates[] = "{$subModuleSlug}.{$action}";
            $candidates[] = "{$subModuleSlug}.*";
        }
        if ($moduleSlug) {
            $candidates[] = "{$moduleSlug}.{$action}";
            $candidates[] = "{$moduleSlug}.*";
        }

        foreach ($candidates as $slug) {
            if ($this->hasPermission($slug)) return true;
        }
        return false;
    }

    protected function matchesWildcard(string $requested, string $owned): bool
    {
        if (str_ends_with($owned, '.*')) {
            $prefix = rtrim($owned, '*');
            return str_starts_with($requested, $prefix);
        }
        return false;
    }

}
