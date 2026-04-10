<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class News extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'news';
    protected $guarded = [];
    protected $casts = [
        'options' => 'array',
        'options2' => 'array',
        'id_country' => 'array',
        'id_dichvu' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'hienthi');
    }

    public function scopeByType($query, string $type)
    {
        return $query->where('type', $type);
    }
}
