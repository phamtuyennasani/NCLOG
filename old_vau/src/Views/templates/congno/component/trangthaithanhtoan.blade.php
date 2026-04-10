<div>
    <p class="p_status_bill p_status_bill_bg mb-0 text-center">
        <span
            class="xxl:px-vw-[6] xxl:py-vw-[2] xxl:text-vw-[12] flex justify-center px-[6px] py-[2px] text-[12px] font-medium leading-[1.125rem]"
            style="--color:#{{ $item->trangthai?->options2['color'] }};--bg:{{ \Func::hexToRgba($item->trangthai?->options2['color'], 0.1) }}">
            {{ $item->trangthai?->name ?? '' }}
        </span>
    </p>
</div>
