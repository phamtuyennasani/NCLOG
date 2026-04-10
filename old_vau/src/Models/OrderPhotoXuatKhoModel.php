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

class OrderPhotoXuatKhoModel extends Model
{
    use HasFactory;
    protected $guarded = [];
    protected $table = 'order_photo_xuatkho';
    
    public function order(){
        return $this->belongsTo(OrderModel::class, 'id_order','id');
    }
}