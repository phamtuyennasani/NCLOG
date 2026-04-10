<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles;

    protected $table = 'user';
    protected $guarded = [];
    protected $hidden = ['password', 'remember_token'];
    protected $casts = [
        'options' => 'json',
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'id_sale');
    }

    public function province(): BelongsTo
    {
        return $this->belongsTo(Province::class, 'id_province');
    }

    public function ward(): BelongsTo
    {
        return $this->belongsTo(Ward::class, 'id_ward');
    }

    public function isActive(): bool
    {
        return $this->status && in_array('hienthi', explode(',', $this->status));
    }

    public function getRoleLabelAttribute(): string
    {
        return match ((string) $this->role) {
            '1', 'admin' => 'Quản trị',
            '2', 'ketoan' => 'Kế toán',
            '3', 'sale' => 'Sale',
            '4', 'ops' => 'OPS',
            '5', 'cs' => 'CSKH',
            '6', 'shipper' => 'Shipper',
            default => 'Nhân viên',
        };
    }

    /**
     * Override password — table_user stores plain-text passwords.
     */
    public function setPasswordAttribute($value): void
    {
        $this->attributes['password'] = $value;
    }

    /**
     * Override morph class — DB stores "AppModelsUser" (no backslash escaping).
     */
    public function getMorphClass(): string
    {
        return 'AppModelsUser';
    }
}
