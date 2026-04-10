<div class="flex w-full items-center justify-between gap-x-[0.5rem]">
    <p class="mb-0">
        <span class="text-main-1 inline-block text-[0.9rem] font-semibold">Tổng cân nặng tính phí:</span> {{ $item->cannangg }} KG
    </p>
    <p class="mb-0">
        <span class="text-main-1 inline-block text-[0.9rem] font-semibold">Tổng cước:</span> {{ number_format((@$item->cuocbanall['don_gia'] ?? 0) + (@$item->cuocbanall['ppxd_calc'] ?? 0), 0, ',', '.') }} đ
    </p>
    <p class="mb-0">
        <span class="text-main-1 inline-block text-[0.9rem] font-semibold">Chi phí khác:</span> {{ number_format(@$item->phuphicuocban ?: 0, 0, ',', '.') }} đ
    </p>
    <p class="mb-0">
        <span class="text-main-1 inline-block text-[0.9rem] font-semibold">VAT:</span> {{ number_format(@$item->cuocbanall['tong_vat'] ?: 0, 0, ',', '.') }} đ
    </p>
    @if (!request()->userLogin()->hasRole(CTV))
        <p class="mb-0 flex justify-end gap-x-1 items-center">
            @if($item->payment_status !=DA_THANH_TOAN)
            <button @click="EditPriceOrder({{ $item->id }})" type="button" class="inline-flex h-[1.5rem] w-[1.5rem]">
                <svg width="100%" height="100%" preserveAspectRatio="none" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M18.9445 9.1875L14.9445 5.1875M18.9445 9.1875L13.946 14.1859C13.2873 14.8446 12.4878 15.3646 11.5699 15.5229C10.6431 15.6828 9.49294 15.736 8.94444 15.1875C8.39595 14.639 8.44915 13.4888 8.609 12.562C8.76731 11.6441 9.28735 10.8446 9.946 10.1859L14.9445 5.1875M18.9445 9.1875C18.9445 9.1875 21.9444 6.1875 19.9444 4.1875C17.9444 2.1875 14.9445 5.1875 14.9445 5.1875M20.5 12C20.5 18.5 18.5 20.5 12 20.5C5.5 20.5 3.5 18.5 3.5 12C3.5 5.5 5.5 3.5 12 3.5"
                        stroke="#00B389" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </button>
            <button @click="removeOrder({{ $item->id }})" type="button" class="inline-flex h-[1.5rem] w-[1.5rem]">
                <svg xmlns="http://www.w3.org/2000/svg" width="100%" height="100%" viewBox="0 0 24 24" fill="none">
                    <path d="M10 12V17" class="group-hover:stroke-main-1 stroke-red-700" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                    <path d="M14 12V17" class="group-hover:stroke-main-1 stroke-red-700" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                    <path d="M4 7H20" class="group-hover:stroke-main-1 stroke-red-700" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                    <path d="M6 10V18C6 19.6569 7.34315 21 9 21H15C16.6569 21 18 19.6569 18 18V10" class="group-hover:stroke-main-1 stroke-red-700" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                    <path d="M9 5C9 3.89543 9.89543 3 11 3H13C14.1046 3 15 3.89543 15 5V7H9V5Z" class="group-hover:stroke-main-1 stroke-red-700" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
            </button>
            @endif
        </p>
    @endif
</div>
