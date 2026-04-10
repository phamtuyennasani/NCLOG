<div>
    <p
        class="xxl:text-vw-[14] !text-right {{ $item->payment_status == DA_THANH_TOAN ? 'text-update' : 'text-alert' }} mb-0 text-[14px] font-semibold">
        @if (!empty($item->cuocbanall['tong_cuoc']))
            {{ number_format(@$item->cuocbanall['tong_cuoc'] ?: 0, 0, ',', '.') }} đ
        @else
            -
        @endif
    </p>
</div>
