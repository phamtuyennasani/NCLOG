<?php

/******************************************************************************
 * NINA VIỆT NAM
 * Email: nina@nina.vn
 * Website: nina.vn
 * Version: 1.0
 * Đây là tài sản của CÔNG TY TNHH TM DV NINA. Vui lòng không sử dụng khi chưa được phép.
 */


namespace NINACORE\Models;

use NINACORE\DatabaseCore\Eloquent\Factories\HasFactory;
use NINACORE\DatabaseCore\Eloquent\Model;
use NINACORE\Traits\TraitAttr;
use NINACORE\DatabaseCore\Eloquent\Casts\Attribute;

class MemberModel extends Model
{
    use HasFactory;
    protected $table = 'member';
    protected $guarded = [];
    protected $casts = [
        'options' => 'json',
    ];

    public function sale()
    {
        return $this->belongsTo(UserModel::class, 'id_sale');
    }
    public function ctv()
    {
        return $this->belongsTo(CongTacVienModel::class, 'id_ctv');
    }
    public function receivers()
    {
        return $this->hasMany(MemberModel::class, 'id_khachhang');
    }
    public function sender()
    {
        return $this->belongsTo(MemberModel::class, 'id_khachhang');
    }
    protected function getInfoSaleAttribute()
    {
        return $this->sale ? ($this->sale->fullname.' - '.$this->sale->code) : '';
    }
    protected function getInfoCtvAttribute()
    {
        return $this->ctv ? ($this->ctv->fullname.' - '.$this->ctv->code) : '';
    }
}
