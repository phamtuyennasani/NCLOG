<?php 
namespace NINACORE\Models;
use NINACORE\DatabaseCore\Eloquent\Model;
use NINACORE\DatabaseCore\Eloquent\Factories\HasFactory;
class CongNoDetail extends Model
{
    use HasFactory;
    protected $table = 'congno_detail';
    protected $fillable = [];
    protected $guarded = [];

    public function congno()
    {
        
        return $this->belongsTo(CongNoModel::class, 'id_congno');
    }
    public function order()
    {
        return $this->belongsTo(OrdersModel::class, 'id_order');
    }
}