<div>
    <p class="xxl:text-vw-[14] mb-0 text-[14px] text-black">
        {{ \Carbon\Carbon::parse($item->created_at)->format('d/m/Y') }}
        <span class="text-main-1">({{ \Carbon\Carbon::parse($item->created_at)->format('H:i') }})</span>
    </p>
    @if (!empty($item->ngayxuathang))
        <p class="xxl:text-vw-[14] mb-0 text-[14px] text-[#7C7C7C]">
            {{ \Carbon\Carbon::parse($item->ngayxuathang)->format('d/m/Y') }}
            <span class="">({{ \Carbon\Carbon::parse($item->ngayxuathang)->format('H:i') }})</span>
        </p>
    @endif
</div>
