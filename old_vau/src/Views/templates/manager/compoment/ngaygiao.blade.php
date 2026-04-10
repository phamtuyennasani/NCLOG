<div>
    @if (!empty($item->ngaygiaohang))
        <p class="xxl:text-vw-[14] mb-0 text-[14px] text-black">
            {{ \Carbon\Carbon::parse($item->ngaygiaohang)->format('d/m/Y') }}
            <span class="">({{ \Carbon\Carbon::parse($item->ngaygiaohang)->format('H:i') }})</span>
        </p>
    @else
        <p class="xxl:text-vw-[14] mb-0 text-[14px] text-black">Chưa có</p>
    @endif
</div>
