<div>
    <p
        class="xxl:text-vw-[14] !text-right {{ $item->payment_status_ncc == DA_THANH_TOAN_NCC ? 'text-update' : 'text-alert' }} mb-0 text-[14px] font-semibold">
        @if (!empty($item->cuocvoncongtyall['tong_cuoc']))
            {{ number_format(@$item->cuocvoncongtyall['tong_cuoc'] ?: 0, 0, ',', '.') }} đ
        @else
            -
        @endif
    </p>
</div>
