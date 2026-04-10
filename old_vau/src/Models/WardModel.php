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

class WardModel extends Model
{
    use HasFactory;

    protected $guarded = [];
    protected $table = 'wards';

    public function province()
    {
        return $this->belongsTo(ProvinceModel::class, 'parent_code', 'id');
    }
    public function user(): \NINACORE\DatabaseCore\Eloquent\Relations\belongsTo
    {
        return $this->belongsTo(UserModel::class, 'id_user', 'id');
    }
}
