<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderHistory extends Model
{
    protected $table = 'order_history';
    protected $guarded = [];

    public function order() { return $this->belongsTo(Order::class, 'id_order'); }
}
