<?php

/******************************************************************************
 * NINA VIỆT NAM
 * Email: nina@nina.vn
 * Website: nina.vn
 * Version: 2.0 
 * Date 08-02-2025
 * Đây là tài sản của CÔNG TY TNHH TM DV NINA. Vui lòng không sử dụng khi chưa được phép.
 */


namespace NINACORE\Traits;
use NINACORE\DatabaseCore\Eloquent\Casts\Attribute;
trait TraitPayment
{
    public function getPaymentOrderAttribute()
    {
        return $this->payment ?: [];
    }
    public function getCuocBanAllAttribute(){
        if (empty($this->payment_order)) {
            return [];
        }
        return $this->payment_order['cuocban']?:[];
    }
    public function getTongCuocBanAttribute(){
        return $this->cuocbanall['tong_cuoc'] ?? 0;
    }
    public function getTongLoiNhuanAttribute(){
        return $this->payment['loi_nhuan'] ?? 0;
    }
    
     public function cuocbannovat() : Attribute{
        return Attribute::make(
            get: fn () => ($this->cuocbanall['cuoc_ban'] ?? 0) + $this->phuphicuocban
        );
    }
    public function phuphicuocban() : Attribute{
        return Attribute::make(
            get: fn () => collect($this->cuocbanall['chi_phi_khac'] ?? [])
                ->sum(fn ($item) => $item['so_tien'] ?? 0)
        );
    }
   
    public function vatphuphicuocban() : Attribute{
        return Attribute::make(
            get: fn () => collect($this->cuocbanall['chi_phi_khac'] ?? [])
                ->sum(fn ($item) => $item['vat_calc'] ?? 0)
        );
    }
    public function tongphuphicuocban() : Attribute{
        return Attribute::make(
                get: fn () => $this->phuphicuocban + $this->vatphuphicuocban
        );
    }

    public function getCuocVonAllAttribute(){
        if (empty($this->payment_order)) {
            return [];
        }
        return $this->payment_order['cuocvon']?:[];
    }
    public function phuphicuocvon() : Attribute{
        return Attribute::make(
            get: fn () => collect($this->cuocvonall['chi_phi_khac'] ?? [])
                ->sum(fn ($item) => $item['so_tien'] ?? 0)
        );
    }
    public function vatphuphicuocvon() : Attribute{
        return Attribute::make(
            get: fn () => collect($this->cuocvonall['chi_phi_khac'] ?? [])
                ->sum(fn ($item) => $item['vat_so_tien'] ?? 0)
        );
    }
    public function cuocvonnovat() : Attribute{
        return Attribute::make(
            get: fn () => ($this->cuocvonall['cuoc_von'] ?? 0) + $this->phuphicuocvon
        );
    }
    public function tongphuphicuocvon() : Attribute{
        return Attribute::make(
                get: fn () => $this->phuphicuocvon + $this->vatphuphicuocvon
        );
    }
    public function tongcuocvon() : Attribute{
        return Attribute::make(
                get: fn () => ($this->cuocvonall['cuoc_von'] ?? 0) + $this->tongphuphicuocvon
        );
    }

    public function getCuocVonCongTyAllAttribute(){
        if (empty($this->payment_order)) {
            return [];
        }
        return $this->payment_order['cuocvoncongty']?:[];
    }
    public function phuphicuocvoncongty() : Attribute{
        return Attribute::make(
            get: fn () => collect($this->cuocvoncongtyall['chi_phi_khac'] ?? [])
                ->sum(fn ($item) => $item['so_tien'] ?? 0)
        );
    }
    public function vatphuphicuocvoncongty() : Attribute{
        return Attribute::make(
            get: fn () => collect($this->cuocvoncongtyall['chi_phi_khac'] ?? [])
                ->sum(fn ($item) => $item['vat_so_tien'] ?? 0)
        );
    }

    public function cuocvoncongtynovat() : Attribute{
        return Attribute::make(
            get: fn () => ($this->cuocvoncongtyall['cuoc_von'] ?? 0) + $this->phuphicuocvoncongty
        );
    }
    public function tongphuphicuocvoncongty() : Attribute{
        return Attribute::make(
                get: fn () => $this->phuphicuocvoncongty + $this->vatphuphicuocvoncongty
        );
    }
    public function tongcuocvoncongty() : Attribute{
        return Attribute::make(
                get: fn () => ($this->cuocvoncongtyall['cuoc_von'] ?? 0) + $this->tongphuphicuocvoncongty
        );
    }


    public function getActionSaleAttribute()
    {
        $action = $this?->sale?->orderactions()->where('id_order', $this->id)->orderBy('created_at', 'desc')->first()??null;
        return $action;
    }
    public function getActionCsAttribute()
    {
        $action = $this?->cs?->orderactions()->where('id_order', $this->id)->orderBy('created_at', 'desc')->first()??null;
        return $action;
    }
    public function getActionKeToanAttribute()
    {
        $action = $this?->ketoan?->orderactions()->where('id_order', $this->id)->orderBy('created_at', 'desc')->first()??null;
        return $action;
    }
    public function getActionManagerAttribute()
    {
        $action = $this?->manager?->orderactions()->where('id_order', $this->id)->orderBy('created_at', 'desc')->first()??null;
        return $action;
    }
    public function getActionOpsAttribute()
    {
        $action = $this?->ops?->orderactions()->where('id_order', $this->id)->orderBy('created_at', 'desc')->first()??null;
        return $action;
    }

    ///////
    protected function getTotalPriceGiaBanAttribute()
    {
        return $this->cuocbanall['tong_cuoc']??0;
    }
    protected function getDonGiaBanAttribute()
    {
        return $this->cuocbanall['don_gia']??0;
    }
    protected function getPhuPhiGiabanAttribute()
    {
        return $this->phuphicuocban;
    }
    protected function getPpxdGiabanAttribute()
    {
        return $this->cuocbanall['ppxd_calc']??0;
    }
    protected function getVatGiabanAttribute()
    {
        return $this->cuocbanall['tong_vat']??0;
    }
    protected function getAllHoaHongAttribute()
    {
        return $this->cuocvonall['bonus_sale']??0;
    }
    //
    protected function getTotalPriceGiaVonAttribute()
    {
        return $this->cuocvoncongtyall['tong_cuoc']??0;
    }
    protected function getDonGiaVonAttribute()
    {
        return $this->cuocvoncongtyall['don_gia']??0;
    }
    protected function getPhuPhiGiavonAttribute()
    {
        return $this->phuphicuocvoncongty;
    }
    protected function getVatGiavonAttribute()
    {
        return $this->cuocvoncongtyall['tong_vat']??0;
    }
}