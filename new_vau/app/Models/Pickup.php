<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pickup extends Model
{
    use HasFactory;

    protected $table = 'pickup';
    protected $guarded = [];
    protected $casts = [
        'info_pickup' => 'array',
        'info_khachhang' => 'array',
    ];

    public function user()    { return $this->belongsTo(User::class, 'id_user'); }
    public function ctv()     { return $this->belongsTo(User::class, 'id_ctv'); }
    public function shipper() { return $this->belongsTo(User::class, 'id_shipper'); }
    public function status()  { return $this->belongsTo(News::class, 'id_status'); }

    public static function generateCode(): string
    {
        do {
            $chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
            $code = 'PICK';
            for ($i = 0; $i < 8; $i++) {
                $code .= $chars[random_int(0, strlen($chars) - 1)];
            }
        } while (self::where('code', $code)->exists());

        return $code;
    }
}
