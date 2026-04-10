<div class="saveinfosender flex items-center gap-x-[0.6rem]">
    <label for="order-check-bill-{{ $item->id }}" class="inline-flex cursor-pointer text-[0.875rem]">
        <input x-model="xListSelect" type="checkbox" class="check_all_input" value="{{ $item->id }}"
            id="order-check-bill-{{ $item->id }}">
        <i class="!border-main-1 bg-white">
            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="10" viewBox="0 0 12 10" fill="none"
                preserveAspectRatio="none">
                <path d="M1.75 4.9999L4.58 7.8299L10.25 2.16992" class="stroke-main-1" stroke-width="3"
                    stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
        </i>
    </label>
    <span class="text-main-1">{{ $stt < 10 ? '0' . $stt : $stt }}</span>
    @if ($item->status != TAIHANG_HUY)
        <button type="button" class="details-control w-[1rem] rotate-180">
            <svg width="100%" height="100%" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path
                    d="M3.99805 10.0098C3.86754 9.88624 3.8676 9.68508 3.99805 9.56152L7.77148 5.98926C7.89696 5.87049 8.10064 5.87083 8.22656 5.99121L8.22754 5.99023L12.002 9.5625L12.001 9.56348C12.0671 9.62444 12.0996 9.70595 12.0996 9.78613C12.0996 9.86857 12.0647 9.95034 12.002 10.0098C11.8746 10.1303 11.6714 10.1303 11.5439 10.0098L7.99902 6.65527L4.45605 10.0098C4.3287 10.1303 4.12548 10.1302 3.99805 10.0098Z"
                    class="fill-main-1 stroke-main-1" stroke-width="0.2" />
            </svg>
        </button>
    @endif
</div>
