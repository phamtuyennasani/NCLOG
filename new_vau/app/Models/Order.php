<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class Order extends Model
{
    use HasFactory;

    protected $table = 'orders';
    protected $guarded = [];
    protected $casts = [
        'info_sender' => 'array',
        'info_receiver' => 'array',
        'info_pickup' => 'array',
        'info_ctv' => 'array',
        'dichvu' => 'array',
        'payment' => 'array',
        'shipper_status' => 'array',
        'last_update_info' => 'array',
        'last_update_dichvu' => 'array',
        'last_update_pickup' => 'array',
    ];

    // Relations
    public function sale()    { return $this->belongsTo(User::class, 'id_sale'); }
    public function ctv()   { return $this->belongsTo(User::class, 'id_ctv'); }
    public function ketoan() { return $this->belongsTo(User::class, 'id_ketoan'); }
    public function manager() { return $this->belongsTo(User::class, 'id_manager'); }
    public function cs()     { return $this->belongsTo(User::class, 'id_cs'); }
    public function ops()     { return $this->belongsTo(User::class, 'id_ops'); }
    public function customer() { return $this->belongsTo(Member::class, 'id_customer', 'uuid'); }

    public function notes()    { return $this->hasMany(OrderNote::class, 'id_order'); }
    public function photos()   { return $this->hasMany(OrderPhoto::class, 'id_order'); }
    public function actions()  { return $this->hasMany(OrderAction::class, 'id_order'); }
    public function history()  { return $this->hasMany(OrderHistory::class, 'id_order')->orderByDesc('thoigian'); }
    public function packages() { return $this->hasMany(OrderPackage::class, 'id_order'); }
    public function packagesThucte() { return $this->hasMany(OrderPackageThucte::class, 'id_order'); }
    public function packagesDaily() { return $this->hasMany(OrderPackageDaily::class, 'id_order'); }

    public function packagesDetail()
    {
        return $this->belongsToMany(Package::class, 'table_packages_detail', 'id_order', 'id_package');
    }

    public function congnos()
    {
        return $this->belongsToMany(CongNo::class, 'table_congno_detail', 'id_order', 'id_congno');
    }

    public function congnosDaily()
    {
        return $this->belongsToMany(CongNoDaily::class, 'table_congno_daily_detail', 'id_order', 'id_congno');
    }

    public function kiemhang()
    {
        return $this->hasOne(KiemHang::class, 'id_package');
    }

    // Status helpers
    public function isDaHuy(): bool { return $this->bill_status == 99; }
    public function isDaGiao(): bool { return $this->bill_status == 7; }
    public function isChoPickup(): bool { return $this->bill_status == 1; }

    // Generate order code
    public static function generateOrderCode(): string
    {
        $prefix = 'AVN' . Carbon::now()->format('ymd');
        $lastOrder = self::where('id_bill', 'like', $prefix . '%')
            ->orderByDesc('id_bill')
            ->first();

        $nextNumber = $lastOrder
            ? ((int) substr($lastOrder->id_bill, strlen($prefix)) + 1)
            : 1;

        return $prefix . str_pad((string) $nextNumber, 3, '0', STR_PAD_LEFT);
    }
}
