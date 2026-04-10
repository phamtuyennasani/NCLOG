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
use NINACORE\Helpers\ImageOptions;
use NINACORE\DatabaseCore\Eloquent\SoftDeletes;
class NewsModel extends Model
{
    use HasFactory, TraitAttr,SoftDeletes;
    protected $guarded = [];
    protected $table = 'news';
    protected $casts = [
        'options2' => 'json',
        'id_country' => 'json',
        'id_dichvu' => 'json',
    ];
    protected $lang = [
        'name',
        'desc',
        'content',
    ];
    protected function img(): Attribute
    {
        return Attribute::get(fn() => new ImageOptions(config("type.news.{$this->type}.images") ?? []));
    }
    protected function config(): Attribute
    {
        return Attribute::get(function () {
            return config('type.news.' . $this->type);
        });
    }
    public function user(): \NINACORE\DatabaseCore\Eloquent\Relations\belongsTo
    {
        return $this->belongsTo(UserModel::class, 'id_user', 'id');
    }
    public function getCategoryList(): \NINACORE\DatabaseCore\Eloquent\Relations\belongsTo
    {
        return $this->belongsTo(NewsListModel::class, 'id_list', 'id');
    }
    public function getCategoryCat(): \NINACORE\DatabaseCore\Eloquent\Relations\belongsTo
    {
        return $this->belongsTo(NewsCatModel::class, 'id_cat', 'id');
    }
    public function getCategoryItem(): \NINACORE\DatabaseCore\Eloquent\Relations\belongsTo
    {
        return $this->belongsTo(NewsItemModel::class, 'id_item', 'id');
    }
    public function getCategorySub(): \NINACORE\DatabaseCore\Eloquent\Relations\belongsTo
    {
        return $this->belongsTo(NewsSubModel::class, 'id_sub', 'id');
    }
    public function tags(): \NINACORE\DatabaseCore\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(TagsModel::class, 'news_tags', 'id_parent', 'id_tags');
    }
    public function vsvx()
    {
        return $this->hasMany(VSVXModel::class, 'id_dichvu', 'id');
    }
    public function orders()
    {
        return $this->hasMany(OrdersModel::class, 'info_receiver->country_id', 'id');
    }
    public function orders_dich_vu()
    {
        return $this->hasMany(OrdersModel::class, 'dichvu->id_dichvu', 'id');
    }
}
