<div>
    <p class="p_status_bill p_status_bill_bg mb-0 text-center">
        @if (!empty($item->photo))
            <a data-fancybox href="{{ assets_photo('pickup', '', $item->photo, '') }}">
        @endif
        <span class="xxl:px-vw-[6] xxl:py-vw-[2] xxl:text-vw-[12] flex justify-center px-[6px] py-[2px] text-[12px] font-medium leading-[1.125rem]"
            style="--color:#{{ $item->status?->options2['color'] }};--bg:{{ \Func::hexToRgba($item->status?->options2['color'], 0.1) }}">
            {{ $item->status?->namevi ?? '' }}
        </span>
        @if (!empty($item->photo))
            </a>
        @endif
    </p>
</div>
