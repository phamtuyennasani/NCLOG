<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CongNoDetail extends Model
{
    protected $table = 'congno_detail';
    protected $guarded = [];

    public function congno() { return $this->belongsTo(CongNo::class, 'id_congno'); }
    public function order()   { return $this->belongsTo(Order::class, 'id_order'); }
}
