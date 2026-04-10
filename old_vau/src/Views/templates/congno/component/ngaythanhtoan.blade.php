<div class="text-center">
    @if (!empty($item->ngaythanhtoan))
        <p class="xxl:text-vw-[14] text-main-1 mb-0 text-[14px]">
            {{ \Carbon\Carbon::parse($item->ngaythanhtoan)->format('d/m/Y') }}
            <span class="">({{ \Carbon\Carbon::parse($item->ngaythanhtoan)->format('H:i') }})</span>
        </p>
    @else
        <p class="xxl:text-vw-[14] mb-0 text-[14px] text-[#7C7C7C]">Chưa có</p>
    @endif
</div>
