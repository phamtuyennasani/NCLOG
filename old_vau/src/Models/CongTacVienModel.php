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
use NINACORE\Traits\TraitAttr;
use NINACORE\DatabaseCore\Eloquent\Authenticate;
use NINACORE\DatabaseCore\Eloquent\Casts\Attribute;
use NINAPermission\Traits\HasPermission;

class CongTacVienModel extends Authenticate
{
    use HasFactory,TraitAttr,HasPermission;
    protected $guarded = [];
    protected $table = 'user';
    protected $hidden = ['password','remember_token','role','secret_key','remember_token','confirm_code','status','created_at','updated_at','id_permission','lastlogin','user_token','login_session'];

    protected $casts = [
        'options' => 'json',
    ];

    public function sale()
    {
        return $this->belongsTo(UserModel::class, 'id_sale');
    }
    public function member()
    {
        return $this->hasMany(MemberModel::class, 'id_ctv');
    }
    protected function active(): Attribute
    {
        return Attribute::get(function () {
            if (empty($this->status)) {
                return false;
            }
            return in_array('hienthi', explode(',', $this->status))?true:false;
        });
    }
}
