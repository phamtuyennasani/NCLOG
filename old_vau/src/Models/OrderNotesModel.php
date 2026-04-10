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

class OrderNotesModel extends Model
{
    use HasFactory;
    protected $guarded = [];
    protected $table = 'order_notes';
    
    public function order(){
        return $this->belongsTo(OrdersModel::class, 'id_order');
    }
    public function user(){
        return $this->belongsTo(UserModel::class, 'id_user');
    }
}
