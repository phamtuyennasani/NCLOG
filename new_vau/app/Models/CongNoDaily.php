<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CongNoDaily extends Model
{
    use HasFactory;

    protected $table = 'congno_daily';
    protected $guarded = [];

    public function ctv()      { return $this->belongsTo(User::class, 'id_ctv'); }
    public function user()     { return $this->belongsTo(User::class, 'id_user'); }
    public function ketoan()    { return $this->belongsTo(User::class, 'id_ketoan'); }
    public function sale()      { return $this->belongsTo(User::class, 'id_sale'); }
    public function daily()     { return $this->belongsTo(Member::class, 'id_daily'); }
    public function details()   { return $this->hasMany(CongNoDailyDetail::class, 'id_congno'); }

    public function orders()
    {
        return $this->belongsToMany(Order::class, 'table_congno_daily_detail', 'id_congno', 'id_order');
    }
}
