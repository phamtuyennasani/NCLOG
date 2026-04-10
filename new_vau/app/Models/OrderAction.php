<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderAction extends Model
{
    protected $table = 'order_action';
    protected $guarded = [];

    public function order() { return $this->belongsTo(Order::class, 'id_order'); }
    public function user()  { return $this->belongsTo(User::class, 'id_user'); }
}
