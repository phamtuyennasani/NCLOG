<div>
    <p class="p_status_bill mb-0 cursor-pointer text-center">
        <span
            class="xxl:px-vw-[6] xxl:py-vw-[2] xxl:text-vw-[12] inline-flex px-[6px] py-[2px] text-[12px] font-medium leading-[1.125rem]"
            style="--color:#{{ $item->payment_khachhang?->options2['color'] }}">
            {{ $item->payment_khachhang?->name ?? '' }}
        </span>
    </p>
</div>
