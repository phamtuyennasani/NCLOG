<div class="saveinfosender flex items-center gap-x-[0.6rem]">
    <label for="order-check-bill-{{ $id }}" class="inline-flex cursor-pointer text-[0.875rem]"
        :class="statusActive != {{ DA_NHAN_HANG }} ? 'pointer-events-none opacity-50' : ''">
        <input x-model="xListSelect" type="checkbox" class="check_all_input_order" value="{{ $id }}"
            id="order-check-bill-{{ $id }}">
        <i class="!border-main-1 bg-white">
            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="10" viewBox="0 0 12 10" fill="none"
                preserveAspectRatio="none">
                <path d="M1.75 4.9999L4.58 7.8299L10.25 2.16992" class="stroke-main-1" stroke-width="3"
                    stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
        </i>
    </label>
</div>
