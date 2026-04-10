<?php

/******************************************************************************
 * NINA VIỆT NAM
 * Email: nina@nina.vn
 * Website: nina.vn
 * Version: 2.0 
 * Date 08-02-2025
 * Đây là tài sản của CÔNG TY TNHH TM DV NINA. Vui lòng không sử dụng khi chưa được phép.
 */


namespace NINACORE\Models;

use NINACORE\DatabaseCore\Eloquent\Factories\HasFactory;
use NINACORE\DatabaseCore\Eloquent\Model;
use NINACORE\Models\CityModel;

class OrderHistoryModel extends Model
{
    use HasFactory;
    use \NINACORE\DatabaseCore\Relations\HasJsonRelationships;
    protected $guarded = [];
    protected $table = 'order_history';
    public function order(){
        return $this->belongsTo(OrdersModel::class, 'id_order');
    }
}
