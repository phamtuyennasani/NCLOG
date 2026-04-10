<?php 
namespace NINACORE\Models;
use NINACORE\DatabaseCore\Eloquent\Factories\HasFactory;
use NINACORE\DatabaseCore\Eloquent\Model;
use NINACORE\DatabaseCore\Eloquent\Casts\Attribute;
use NINACORE\Models\UserModel;
use NINACORE\Models\NewsModel;
use NINACORE\Models\OrdersModel;
class CongNoDaiLy extends Model
{
    use HasFactory;
    protected $table = 'congno_daily';
    protected $fillable = [];
    protected $guarded = [];
    
    public function daily()
    {
        return $this->belongsTo(NewsModel::class, 'id_daily');
    }
    public function user()
    {
        return $this->belongsTo(UserModel::class, 'id_user');
    }
    public function ketoan()
    {
        return $this->belongsTo(UserModel::class, 'id_ketoan');
    }
    public function success()
    {
        return $this->belongsTo(UserModel::class, 'id_success');
    }
    public function sale()
    {
        return $this->belongsTo(UserModel::class, 'id_sale');
    }
    public function getorderDTT() : Attribute
    {
        return Attribute::get(function () {
            return $this->orders()->where('payment_status_ncc', DA_THANH_TOAN_NCC)->count();
        });
    }
    public function tongcuocchuathanhtoan() : Attribute
    {
        return Attribute::get(function () {
            return $this->orders()->where('payment_status_ncc', CHUA_THANH_TOAN_NCC)->get()->sum('totalpricegiavon');
        });
    }
    public function tongcuocdathanhtoan() : Attribute
    {
        return Attribute::get(function () {
            return ($this->tongcuoc??0) - ($this->tongcuocchuathanhtoan??0);
        });
    }
    public function trangthai(){
        return $this->belongsTo(NewsModel::class,'status');
    }
    public function details()
    {
        return $this->hasMany(CongNoDaiLyDetail::class, 'id_congno', 'id');
    }
    protected function sumCanNang(): Attribute{
        return Attribute::get(function () {
            return round($this->orders->sum('re_weight'),1);
        });
    }
    protected function sumCanNangCBanDau(): Attribute{
        return Attribute::get(function () {
            return round($this->orders->sum('sumCanNang'),1);
        });
    }
    protected function tongcuoc(): Attribute{
        return Attribute::get(function () {
            return round($this->orders->sum('totalpricegiavon'),0);
        });
    }
    protected function dongia(): Attribute{
        return Attribute::get(function () {
            return round($this->orders->sum('dongiavon'),0);
        });
    }
    protected function hoahongsale(): Attribute{
        return Attribute::get(function () {
            return round($this->orders->sum('allhoahong'),0);
        });
    }
    protected function ppxd(): Attribute{
        return Attribute::get(function () {
            return round($this->orders->sum('ppxdgiaban'),0);
        });
    }
    protected function phuphi(): Attribute{
        return Attribute::get(function () {
            return round($this->orders->sum('phuphigiaban'),0);
        });
    }
    protected function tongvat(): Attribute{
        return Attribute::get(function () {
            return round($this->orders->sum('vatgiaban'),0);
        });
    }
    
    public function getStatus()
    {
        return $this->belongsTo(NewsModel::class, 'status','id');
    }
    public function orders()
    {
        return $this->belongsToMany(
            OrdersModel::class,
            'congno_daily_detail',
            'id_congno',
            'id_order'
        );
    }
    protected function tongcuocban(): Attribute{
        return Attribute::get(function () {
            return round($this->orders->sum('tongcuocban'),0);
        });
    }
    protected static function generateRandomCode($numb=2): string
    {
        $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
        $randomCode = '';
        for ($i = 0; $i < $numb; $i++) {
            $index = rand(0, strlen($characters) - 1);
            $randomCode .= $characters[$index];
        }
        return $randomCode;
    }
    public static function generateSoHoaDon($tungay,$denngay): string
    {
        $prefix = 'DEB'.$tungay.$denngay.self::generateRandomCode();
        do {
            $existingRecord = self::where('sohoadon', $prefix)->first();
            if ($existingRecord) {
                $prefix = 'DEB'.$tungay.$denngay.self::generateRandomCode();
            }
        } while ($existingRecord);
      
        return $prefix;
    }
}