<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CongNoDailyDetail extends Model
{
    protected $table = 'congno_daily_detail';
    protected $guarded = [];

    public function congno() { return $this->belongsTo(CongNoDaily::class, 'id_congno'); }
    public function order()   { return $this->belongsTo(Order::class, 'id_order'); }
}
