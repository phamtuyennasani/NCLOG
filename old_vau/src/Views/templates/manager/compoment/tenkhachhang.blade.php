<div class="xxl:w-vw-[258] w-[258px]">
    <p class="xxl:text-vw-[14] mb-0 whitespace-normal text-[14px] text-black">{{ $item?->ctv?->fullname ?? $item->info_sender['fullname'] }}</p>
    <p class="xxl:text-vw-[14] mb-0 whitespace-normal text-[14px] text-[#7C7C7C]">{{ $item?->sale?->fullname ?? '' }} 
        {{ (!empty($item?->ctv?->code)) ? ' - '.$item?->ctv?->code : '' }}</p>
</div>
