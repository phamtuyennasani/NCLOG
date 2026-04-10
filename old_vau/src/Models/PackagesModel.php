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
use NINACORE\DatabaseCore\Eloquent\Casts\Attribute;
use NINACORE\Traits\TraitAttr;

class PackagesModel extends Model
{
    use HasFactory,TraitAttr;
    protected $guarded = [];
    protected $table = 'packages';
    
    public function details()
    {
        return $this->hasMany(PackagesDetailModel::class, 'id_package', 'id');
    }
    public function ops()
    {
        return $this->belongsTo(UserModel::class, 'id_ops', 'id');
    }
    public function trangthai()
    {
        return $this->belongsTo(NewsModel::class, 'status', 'id');
    }
    public function getTongCanNangAttribute()
    {
        return $this->orders->sum('cannangc');
    }
    public function getTongCanNangBanDauAttribute()
    {
        return $this->orders->sum('cannangg');
    }
    public function getTongCanNangQuyDoiAttribute()
    {
        return $this->orders->sum('cannangv');
    }
    public function getTongCanNangXuatKhoAttribute()
    {
        return $this->orders->sum('cannangcdaily');
    }
    public function getTongCanNangRWAttribute()
    {
        return $this->orders->sum('re_weight');
    }
    public function getTongKienHangAttribute()
    {
        return $this->orders->map(function ($order) {
            return $order->packageorder->count();
        })->sum();
    }
    public function getTongDonHangAttribute()
    {
        return $this->orders->count();
    }
    public function orders()
    {
        return $this->belongsToMany(
            OrdersModel::class,
            'packages_detail',
            'id_package',
            'id_order'
        );
    }
}
