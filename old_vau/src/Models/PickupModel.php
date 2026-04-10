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

class PickupModel extends Model
{
    use HasFactory,\NINACORE\DatabaseCore\Relations\HasJsonRelationships;
    protected $guarded = [];
    protected $table = 'pickup';
    protected $casts = [
        'info_pickup' => 'json',
        'info_khachhang' => 'json',
    ];
    public function user(){
        return $this->belongsTo(UserModel::class, 'id_user');
    }
    public function ctv(){
        return $this->belongsTo(UserModel::class, 'id_ctv');
    }
    public function shipper(){
        return $this->belongsTo(UserModel::class, 'id_shipper');
    }
    public function phuongtien(){
        return $this->belongsTo(NewsModel::class,'info_pickup->id_phuongtien');
    }
    public function status(){
        return $this->belongsTo(NewsModel::class,'id_status');
    }
    public function city(){
        return $this->belongsTo(ProvinceModel::class,'info_khachhang->province_id');
    }
    public function ward(){
        return $this->belongsTo(WardModel::class,'info_khachhang->ward_id');
    }
    public function chinhanhnhanhang(){
        return $this->belongsTo(NewsModel::class,'info_khachhang->chinhanhnhanhang');
    }
    protected static function generateRandomCode($numb=2): string
    {
        $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
        $randomCode = '';
        for ($i = 0; $i < $numb; $i++) {
            $index = rand(0, strlen($characters) - 1);
            $randomCode .= $characters[$index];
        }
        return $randomCode;
    }
    public static function generateCode(): string
    {
        $prefix = 'PICK'.self::generateRandomCode(8);
        do {
            $existingRecord = self::where('code', $prefix)->first();
            if ($existingRecord) {
                $prefix = 'PICK'.self::generateRandomCode(8);
            }
        } while ($existingRecord);
      
        return $prefix;
    }
}
