<div class="xxl:w-vw-[258] w-[258px]">
    <p class="xxl:text-vw-[14] wrap-normal mb-0 whitespace-normal text-[14px] text-black">
        {{ $item->info_receiver['address'] }}</p>
    <p class="xxl:text-vw-[14] mb-0 text-[14px]  {{($item->info_receiver['vsvx'])?'text-alert':'text-[#7C7C7C]'}}">{{ $item->info_receiver['postcode'] }} {{($item->info_receiver['vsvx'])?'(VSVX)':''}}</p>
</div>
