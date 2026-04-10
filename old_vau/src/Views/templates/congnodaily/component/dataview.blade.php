<div class="info-data-view">
    <p>Tổng đơn hàng:</p>
    <div>
        <p>{{ $item->orders->count() }}</p>
    </div>
</div>
<div class="info-data-view">
    <p>Tổng cân nặng:</p>
    <div>
        <p>{{ $item->sumCanNang }} KG</p>
    </div>
</div>
<div class="info-data-view w-[24.5rem]">
    <p>Mã Debit:</p>
    <div>
        <p class="whitespace-normal">{{ $item->sohoadon_thamchieu?:'Chưa có' }}</p>
    </div>
</div>

