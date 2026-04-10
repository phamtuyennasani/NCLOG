<?php

/******************************************************************************
 * NINA VIỆT NAM
 * Email: nina@nina.vn
 * Website: nina.vn
 * Version: 2.0 
 * Date 08-02-2025
 * Đây là tài sản của CÔNG TY TNHH TM DV NINA. Vui lòng không sử dụng khi chưa được phép.
 */


namespace NINACORE\Models;

use NINACORE\DatabaseCore\Eloquent\Factories\HasFactory;
use NINACORE\DatabaseCore\Eloquent\Model;
use NINACORE\Models\CityModel;

class OrderPackageDaiLyModel extends Model
{
    use HasFactory;
    protected $guarded = [];
    protected $table = 'order_package_daily';
    protected $casts=[];
    public function order(){
        return $this->belongsTo(OrdersModel::class, 'id_order');
    }
    public function invoices(){
        return $this->hasMany(PackageInvoiceDaiLy::class, 'package_code','code');
    }
    public function invoices_khachhang(){
        return $this->hasMany(PackageInvoice::class, 'package_code','code');
    }
    public static function generateOrderCode($code = ''){
        $prefix = str_replace('AVN','',($code?:''));
        $lastOrder = self::where('code', 'like', $prefix . '%')
            ->orderByDesc('code')
            ->first();
        if (!$lastOrder) {
            $nextNumber = 1;
        } else {
            $lastCode = $lastOrder->code;
            $numberPart = (int) substr($lastCode, strlen($prefix));
            $nextNumber = $numberPart + 1;
        }
        $code = $prefix . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
        return $code;
    }
}
