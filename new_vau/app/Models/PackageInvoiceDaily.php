<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PackageInvoiceDaily extends Model
{
    protected $table = 'package_invoices_daily';
    protected $guarded = [];

    public function order() { return $this->belongsTo(Order::class, 'id_order'); }
}
