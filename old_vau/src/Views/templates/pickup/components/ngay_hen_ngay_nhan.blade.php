<div>
    <p class="xxl:text-vw-[14] mb-0 text-[14px] text-black">
        {{ \Carbon\Carbon::parse($item->ngayhen)->format('d/m/Y') }}
        <span class="text-main-1">({{ \Carbon\Carbon::parse($item->ngayhen)->format('H:i') }})</span>
    </p>
    <p class="xxl:text-vw-[14] mb-0 text-[14px] text-[#7C7C7C]">
        {{ \Carbon\Carbon::parse($item->ngaynhanhang)->format('d/m/Y') }}
        <span class="">({{ \Carbon\Carbon::parse($item->ngaynhanhang)->format('H:i') }})</span>
    </p>
</div>
