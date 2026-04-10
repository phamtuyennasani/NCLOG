<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KiemHang extends Model
{
    protected $table = 'kiemhang';
    protected $guarded = [];

    public function order()  { return $this->belongsTo(Order::class, 'id_package'); }
    public function photos() { return $this->hasMany(KiemHangPhoto::class, 'id_package'); }
}

class KiemHangPhoto extends Model
{
    protected $table = 'kiemhang_photo';
    protected $guarded = [];

    public function kiemHang() { return $this->belongsTo(KiemHang::class, 'id_package'); }
}
