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
use NINACORE\Traits\TraitPayment;

class OrdersModel extends Model
{
    use HasFactory,TraitPayment,\NINACORE\DatabaseCore\Relations\HasJsonRelationships;
    protected $guarded = [];
    protected $table = 'orders';
    protected $hidden = ['created_at', 'updated_at'];
    protected $casts = [
        'dichvu' => 'json',
        'info_receiver' => 'json',
        'info_sender' => 'json',
        'info_pickup' => 'json',
        'info_ctv' => 'json',
        'last_update' => 'json',
        'last_update_info' => 'json',
        'payment' => 'json',
        'last_update_dichvu' => 'json',
        'last_update_pickup' => 'json',
    ];
    public function congnos()
    {
        return $this->belongsToMany(
            CongNoModel::class,
            'congno_detail',
            'id_order',
            'id_congno'
        );
    }
    public function taihangs()
    {
        return $this->belongsToMany(
            PackagesModel::class,
            'packages_detail',
            'id_order',
            'id_package'
        );
    }
    
    public function packageDetails() {
        return $this->hasMany(PackagesDetailModel::class, 'id_order', 'id');
    }
    public function getTaiHangAttribute()
    {
        return $this->taihangs?->first()??collect([]);
    }
    public function getCongNoAttribute()
    {
        return $this->congnos?->first()??collect([]);
    }
    public function getIsCongNoAttribute()
    {
        return $this->congnos->isNotEmpty();
    }
    public function getIsTaiHangAttribute()
    {
        return $this->taihangs->isNotEmpty();
    }
    
    public function notes(){
        return $this->hasMany(OrderNotesModel::class, 'id_order');
    }
    public function photos(){
        return $this->hasMany(OrderPhotoModel::class, 'id_order');
    }
    public function photos_thucte(){
        return $this->hasMany(OrderPhotoThucTeModel::class, 'id_order');
    }
    public function photos_xuatkho(){
        return $this->hasMany(OrderPhotoXuatKhoModel::class, 'id_order');
    }

    public function actions(){
        return $this->hasMany(OrderActionModel::class, 'id_order');
    }
    public function invoices(){
        return $this->hasMany(PackageInvoice::class, 'id_order');
    }
    public function invoices_daily(){
        return $this->hasMany(PackageInvoiceDaiLy::class, 'id_order');
    }
    public function history(){
        return $this->hasMany(OrderHistoryModel::class, 'id_order')->orderBy('thoigian','desc');
    }
    public function packages_daily(){
        return $this->hasMany(OrderPackageDaiLyModel::class, 'id_order');
    }
    public function packages(){
        return $this->hasMany(OrderPackageModel::class, 'id_order');
    }
    public function packages_thucte(){
        return $this->hasMany(OrderPackageThucTeModel::class, 'id_order');
    }
    public function getPackageOrderAttribute()
    {
        if ($this->relationLoaded('packages_thucte') && $this->packages_thucte->isNotEmpty()) {
            return $this->packages_thucte;
        }
        return $this->packages_thucte->isNotEmpty()
            ? $this->packages_thucte
            : $this->packages;
    }
    public function sale(){
        return $this->belongsTo(UserModel::class,'id_sale');
    }
    public function ctv(){
        return $this->belongsTo(UserModel::class,'id_ctv');
    }
    public function ketoan(){
        return $this->belongsTo(UserModel::class,'id_ketoan');
    }
    public function manager(){
        return $this->belongsTo(UserModel::class,'id_manager');
    }
    public function cs(){
        return $this->belongsTo(UserModel::class,'id_cs');
    }
    public function ops(){
        return $this->belongsTo(UserModel::class,'id_ops');
    }
    public function status(){
        return $this->belongsTo(NewsModel::class,'bill_status');
    }
    public function pickup(){
        return $this->belongsTo(NewsModel::class,'pickup_status');
    }
    public function payment_khachhang(){
        return $this->belongsTo(NewsModel::class,'payment_status');
    }
    public function payment_ncc(){
        return $this->belongsTo(NewsModel::class,'payment_status_ncc');
    }
    public function country(){
        return $this->belongsTo(NewsModel::class,'info_receiver->country_id');
    }
    public function city(){
        return $this->belongsTo(ProvinceModel::class,'info_sender->province_id');
    }
    public function ward(){
        return $this->belongsTo(WardModel::class,'info_sender->ward_id');
    }
    public function getSoKienBanDauAttribute(){
        return $this->packages->count().' kiện';
    }
    public function getSoKienThucTeAttribute(){
        return $this->packages_thucte->count().' kiện';
    }
    public function getSoKienDaiLyAttribute(){
        return $this->packages_daily->count().' kiện';
    }
    public function getCanNangBanDauAttribute(){
        return $this->packages->sum('c_weight').' kg';
    }
    public function getCanNangThucTeAttribute(){
        return ($this->packages_thucte->isNotEmpty()) ? $this->packages_thucte->sum('c_weight').' kg' : 'Chưa nhập';
    }
    public function getCanNangDaiLyAttribute(){
        return ($this->packages_daily->isNotEmpty()) ? $this->packages_daily->sum('c_weight').' kg' : 'Chưa nhập';
    }
    public function getdichvu(){
        return $this->belongsTo(NewsModel::class,'dichvu->id_dichvu');
    }
    public function chitietdichvu(){
        return $this->belongsTo(NewsModel::class,'dichvu->id_chitiet_dichvu');
    }
    public function chinhanhnhanhang(){
        return $this->belongsTo(NewsModel::class,'dichvu->id_chinhanh_nhanhang');
    }
    public function loaibuugui(){
        return $this->belongsTo(NewsModel::class,'dichvu->loaibuugui');
    }
    public function hinhthucguihang(){
        return $this->belongsTo(NewsModel::class,'dichvu->hinhthucguihang');
    }
    public function lydoguihang(){
        return $this->belongsTo(NewsModel::class,'dichvu->lydoguihang');
    }
    public function deliveryterm(){
        return $this->belongsTo(NewsModel::class,'dichvu->deliveryterm');
    }
    public function daily()
    {
        return $this->belongsTo(NewsModel::class, 'dichvu->id_daily');
    }
    public function hangbay()
    {
        return $this->belongsTo(NewsModel::class, 'dichvu->id_hangbay');
    }
    public function doitacchungchuyen()
    {
        return $this->belongsTo(NewsModel::class, 'dichvu->id_doitacchungchuyen');
    }
    public function phuongtien()
    {
        return $this->belongsTo(NewsModel::class, 'info_pickup->phuongtien');
    }
    public function getPackageThucTeAttribute()
    {
       return $this->packages_thucte->isNotEmpty() ?  $this->packages_thucte : $this->packages;
    }
    public function getPackageBanDauAttribute()
    {
        return $this->packages->isNotEmpty() ?  $this->packages : collect([]);
    }
    public function getDichVuDiKemAttribute()
    {
        return NewsModel::selectRaw('namevi as name')
            ->whereIn('id', $this->dichvu['dichvudikem'] ?? [])
            ->pluck('name')
            ->implode(' / ');
    }
    public function getTinhTrangDonAttribute()
    {
        return NewsModel::selectRaw('namevi as name')
            ->whereIn('id', $this->dichvu['tinhtrangdon'] ?? [])
            ->pluck('name')
            ->implode(' / ');
    }
    public function getCanNangGAttribute(){
        return round($this->packageorder->map(function ($packages) {
                return $packages->g_weight;
            })->sum(),2);
    }
    public function getCanNangVAttribute(){
        return round($this->packageorder->map(function ($packages) {
                return $packages->v_weight;
            })->sum(),2);
    }
    public function getCanNangCAttribute(){
        return round($this->packageorder->map(function ($packages) {
                return $packages->c_weight;
            })->sum(),2);
    }
    public function getCanNangGDaiLyAttribute(){
        return round($this->packages_daily->map(function ($packages) {
                return $packages->g_weight;
            })->sum(),2);
    }
    public function getCanNangVDaiLyAttribute(){
        return round($this->packages_daily->map(function ($packages) {
                return $packages->v_weight;
            })->sum(),2);
    }
    public function getCanNangCDaiLyAttribute(){
        return round($this->packages_daily->map(function ($packages) {
                return $packages->c_weight;
            })->sum(),2);
    }
    public function getCanNangTTGAttribute(){
          return round($this->packages_thucte->map(function ($packages) {
                return $packages->g_weight;
            })->sum(),2);
    }
    public function getCanNangTTVAttribute(){
          return round($this->packages_thucte->map(function ($packages) {
                return $packages->v_weight;
            })->sum(),2);
    }
    public function getCanNangTTCAttribute(){
          return round($this->packages_thucte->map(function ($packages) {
                return $packages->c_weight;
            })->sum(),2);
    }
    public function lastupdateUser() : Attribute{
        $id_user = $this->last_update_info['id_user'] ?? 0;
        $time = $this->last_update_info['time'] ?? null;
        $getUser = UserModel::find($id_user);
        return new Attribute(
            get: fn () => ['user' => $getUser, 'time' => $time]
        );
    }
    public function lastupdateOps() : Attribute{
        $id_user = $this->last_update_pickup['id_user'] ?? 0;
        $time = $this->last_update_pickup['time'] ?? null;
        $getUser = UserModel::find($id_user);
        return new Attribute(
            get: fn () => ['user' => $getUser, 'time' => $time]
        );
    }
    public function lastupdateinfoDichvu() : Attribute{
        $id_user = $this->last_update_dichvu['id_user'] ?? 0;
        $time = $this->last_update_dichvu['time'] ?? null;
        $getUser = UserModel::find($id_user);
        return new Attribute(
            get: fn () => ['user' => $getUser, 'time' => $time]
        );
    }
    public function customer() : Attribute{
        $id_customer = $this->id_customer ?? 0;
        $getSender = MemberModel::where('uuid',$id_customer)->first();
        if(empty($getSender)){
            return new Attribute(
                get: fn () => collect([]),
            );
        }
        return new Attribute(
            get: fn () => $getSender,
        );
    }
    
    public static function generateOrderCode(){
        $prefix = 'AVN'.\Carbon\Carbon::now()->format('ymd');
        $lastOrder = self::where('id_bill', 'like', $prefix . '%')
            ->orderByDesc('id_bill')
            ->first();
        if (!$lastOrder) {
            $nextNumber = 1;
        } else {
            $lastCode = $lastOrder->id_bill;
            $numberPart = (int) substr($lastCode, strlen($prefix));
            $nextNumber = $numberPart + 1;
        }
        $code = $prefix . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
        return $code;
    }    
}
