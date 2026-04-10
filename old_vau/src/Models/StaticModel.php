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
use NINACORE\DatabaseCore\Eloquent\Casts\Attribute;

class StaticModel extends Model
{
    use HasFactory, TraitAttr;
    protected $guarded = [];
    protected $table = 'static';
    protected $casts = [
        'options2' => 'json',
    ];
    protected function width(): Attribute
    {
        return Attribute::get(function () {
            return config('type.static.' . $this->type . '.images.photo.width');
        });
    }
    protected function height(): Attribute
    {
        return Attribute::get(function () {
            return config('type.static.' . $this->type . '.images.photo.height');
        });
    }
    public static function getContent($type){
        return StaticModel::where('type', $type)->first()->contentvi ?? '';
    }
}
