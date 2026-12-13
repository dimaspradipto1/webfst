<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Collection;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'roles',
        'is_active',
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
        ];
    }

    /**
     * Get user roles as an array.
     */
    public function getRolesArrayAttribute(): array
    {
        if (empty($this->roles)) {
            return ['user'];
        }
        if (is_array($this->roles)) {
            return $this->roles;
        }
        if (str_starts_with($this->roles, '[') && str_ends_with($this->roles, ']')) {
            $decoded = json_decode($this->roles, true);
            if (is_array($decoded)) {
                return $decoded;
            }
        }

        return array_values(array_filter(array_map('trim', explode(',', $this->roles))));
    }

    /**
     * Check if user has one or more roles (Admin always returns true).
     */
    public function hasRole(string|array $role): bool
    {
        $roles = $this->roles_array;
        if (in_array('admin', $roles)) {
            return true;
        }
        if (is_array($role)) {
            return ! empty(array_intersect($role, $roles));
        }

        return in_array($role, $roles);
    }

    /**
     * Check if user specifically possesses a role (without admin fallback).
     */
    public function hasExactRole(string $role): bool
    {
        return in_array($role, $this->roles_array);
    }

    public function isAdmin(): bool
    {
        return in_array('admin', $this->roles_array);
    }

    public function isPenulis(): bool
    {
        return in_array('penulis', $this->roles_array);
    }

    public function isOrganisasi(): bool
    {
        return in_array('organisasi', $this->roles_array);
    }

    public function isLaboran(): bool
    {
        return in_array('laboran', $this->roles_array);
    }

    /** Laboratorium yang ditugaskan kepada akun laboran */
    public function laboratorium(): BelongsToMany
    {
        return $this->belongsToMany(Sarana::class, 'sarana_user');
    }

    /** Program studi yang dikelola (role "prodi": kotak saran prodi) */
    public function prodiKelolaan(): BelongsToMany
    {
        return $this->belongsToMany(Layanan::class, 'layanan_user');
    }

    /** Jabatan struktural yang dipegang akun (tujuan disposisi Saran) */
    public function jabatans(): BelongsToMany
    {
        return $this->belongsToMany(Jabatan::class);
    }

    /** Jabatan aktif yang dipegang (di-cache per request) */
    public function jabatanAktif(): Collection
    {
        if (! $this->relationLoaded('jabatans')) {
            $this->load(['jabatans' => fn ($q) => $q->where('is_active', true)->urut()->with('prodi:layanans.id,judul', 'labs:saranas.id,nama')]);
        }

        return $this->jabatans;
    }

    public function punyaJabatan(): bool
    {
        return $this->exists && $this->jabatanAktif()->isNotEmpty();
    }

    /** Akun yang dapat membuka kotak Saran & Masukan */
    public function bisaKelolaSaran(): bool
    {
        return $this->isAdmin() || $this->hasExactRole('saran') || $this->hasExactRole('prodi') || $this->hasExactRole('laboran') || $this->punyaJabatan();
    }
}
