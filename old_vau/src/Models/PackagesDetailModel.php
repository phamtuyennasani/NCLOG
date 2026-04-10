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

class PackagesDetailModel extends Model
{
    use HasFactory,TraitAttr;
    protected $guarded = [];
    protected $table = 'packages_detail';
    
    public function package()
    {
        return $this->belongsTo(PackagesModel::class, 'id_package', 'id');
    }
}
