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

class PhotoModel extends Model
{
    use HasFactory,TraitAttr;
    public $timestamps = false;
    protected $guarded = [];
    protected $table = 'photo';
    protected $lang = [
        'name',
    ];
    protected function width(): Attribute
    {
        return Attribute::get(function () {
            return config('type.photo.' . $this->type . '.width');
        });
    }
    protected function height(): Attribute
    {
        return Attribute::get(function () {
            return config('type.photo.' . $this->type . '.height');
        });
    }
}
