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
use NINACORE\DatabaseCore\Eloquent\Authenticate;
use NINAPermission\Traits\HasPermission;
use NINACORE\DatabaseCore\Eloquent\Casts\Attribute;
class UserModel extends Authenticate
{
    use HasFactory, HasPermission;
    public $timestamps = true;
    protected $guard = "admin";
    protected $table = 'user';
    protected $guarded = [];
    protected $hidden = ['password','remember_token','role','secret_key','remember_token','confirm_code','status','created_at','updated_at','id_permission','lastlogin','user_token','login_session'];
    protected $casts = [
        'options' => 'json',
    ];
    protected string $username = 'email';
    protected string $password = 'password';

    protected function active(): Attribute
    {
        return Attribute::get(function () {
            if (empty($this->status)) {
                return false;
            }
            return in_array('hienthi', explode(',', $this->status))?true:false;
        });
    }
    public function congTacVien()
    {
        return $this->hasMany(CongTacVienModel::class, 'id_sale');
    }
    public function orderactions(){
        return $this->hasOne(OrderActionModel::class, 'id_user')->latest('updated_at');
    }
    public function orders(){
        return $this->hasMany(OrdersModel::class, 'id_sale');
    }
    public function city(){
        return $this->belongsTo(ProvinceModel::class,'id_province');
    }
    public function ward(){
        return $this->belongsTo(WardModel::class,'id_ward');
    }
}
