<div>
    <p class="xxl:text-vw-[14] mb-0 text-center text-[14px] font-bold text-[#CE0000]">
        {{ $item->getorderDTT == 0 || $item->getorderDTT == $item->orders->count() ? '-' : number_format($item->tongcuocchuathanhtoan ?? 0) }}
    </p>
</div>
