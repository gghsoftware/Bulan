<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    // PK is binary(16); not auto-incrementing
    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'string'; // binary stored as PHP string

    // ✅ Include 'id' so mass-assignment works when you do User::create([... 'id' => random_bytes(16) ...])
    protected $fillable = [
        'id',
        'public_id', 'role', 'status', 'email', 'password_hash',
        'last_name', 'first_name', 'middle_name', 'suffix', 'full_name',
        'phone', 'address', 'avatar_attachment_id',
    ];

    protected $hidden = ['password_hash', 'id'];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // --- Auth column wiring ---
    public function getAuthPassword()
    {
        return $this->password_hash;
    }

    // Use public_id as the auth identifier
    public function getAuthIdentifierName()
    {
        return 'public_id';
    }

    public function getAuthIdentifier()
    {
        return $this->public_id;
    }

    // Route model binding by public_id
    public function getRouteKeyName(): string
    {
        return 'public_id';
    }

    // Normalize public_id (digits unaffected, but keep for consistency)
    public function setPublicIdAttribute($value): void
    {
        $this->attributes['public_id'] = $value !== null ? strtoupper($value) : null;
    }

    // Helpers
    public function isAdmin(): bool { return $this->role === 'admin'; }
    public function isServiceWorker(): bool { return $this->role === 'service_worker'; }

    // Scopes
    public function scopeActive($q) { return $q->where('status', 'active'); }
    public function scopeRole($q, string $role) { return $q->where('role', $role); }

    // ✅ Safety net: if you forget to set the binary PK, generate it automatically
    protected static function booted(): void
    {
        static::creating(function (self $user) {
            if (empty($user->id)) {
                $user->id = random_bytes(16);
            }
        });
    }
}
