<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PackagesDetail extends Model
{
    protected $table = 'packages_detail';
    protected $guarded = [];

    public function package() { return $this->belongsTo(Package::class, 'id_package'); }
    public function order()   { return $this->belongsTo(Order::class, 'id_order'); }
}
