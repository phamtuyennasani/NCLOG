<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    use HasFactory;

    protected $table = 'packages';
    protected $guarded = [];

    public function details()
    {
        return $this->hasMany(PackagesDetail::class, 'id_package');
    }

    public function orders()
    {
        return $this->belongsToMany(Order::class, 'table_packages_detail', 'id_package', 'id_order');
    }

    public function ops()
    {
        return $this->belongsTo(User::class, 'id_ops');
    }

    public function status()
    {
        return $this->belongsTo(News::class, 'status');
    }
}
