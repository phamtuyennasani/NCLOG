<div class="detail-box detail-box-payment" x-data="{ open: true }">
    <div class="title-box-detail flex items-center justify-between">
        <h3>Trị giá vốn đơn hàng</h3>
        <button type="button" class="xxl:w-vw-[30] xxl:h-vw-[30] flex h-[30px] w-[30px] items-center justify-center !p-0"
            @click="open=!open">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-full" width="100%" height="100%" viewBox="0 0 30 30"
                fill="none">
                <path opacity="0.1"
                    d="M5 15C5 6.765 6.765 5 15 5C23.235 5 25 6.765 25 15C25 23.235 23.235 25 15 25C6.765 25 5 23.235 5 15Z"
                    class="fill-main-1" />
                <path d="M11.6667 15H18.3334" class="stroke-main-1" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round" />
                <path d="M15 11.6667V18.3334" class="stroke-main-1" stroke-width="2" stroke-linecap="round"
                    :class="{ 'hidden': open }" stroke-linejoin="round" />
                <path
                    d="M5 15C5 6.765 6.765 5 15 5C23.235 5 25 6.765 25 15C25 23.235 23.235 25 15 25C6.765 25 5 23.235 5 15Z"
                    class="stroke-main-1" stroke-width="2" />
            </svg>
        </button>
    </div>
    <div class="body-payment">
        <div class="box-top-payment" x-show="open" x-cloak>
            <div class="grid gap-y-[0.625rem]">
                <div class="col-span-4">
                    <div class="col-input-payment">
                        <p>Đơn giá vốn</p>
                        <div class="group-input-payment {{ $disabledCuocVon ? '!bg-gray-100' : '' }}">
                            <input type="text" x-model="cuocvon.don_gia" {{ $disabledCuocVon ? 'readonly' : '' }}
                                class="{{ $disabledCuocVon ? 'pointer-events-none' : '' }}"
                                @input="cuocvon.don_gia=formatVND($event.target.value)">
                            <span>VND</span>
                        </div>
                    </div>
                </div>
                <div class="col-span-5">
                    <div class="col-input-payment">
                        <p>PPXD</p>
                        <div class="grid !grid-cols-6 gap-x-[.3125rem]">
                            <div class="group-input-payment {{ $disabledCuocVon ? '!bg-gray-100' : '' }} col-span-2">
                                <input type="number" min="0" max="100" step="1"
                                    {{ $disabledCuocVon ? 'readonly' : '' }}
                                    class="{{ $disabledCuocVon ? 'pointer-events-none' : '' }}" x-model="cuocvon.ppxd"
                                    @input="cuocvon.ppxd=sanitizeNumber($event.target.value)">
                                <span>%</span>
                            </div>
                            <div class="group-input-payment col-span-4 !bg-[#D5D5D5]/50">
                                <input type="text" class="!bg-transparent" readonly
                                    x-model="formatVND(cuocvon.ppxd_calc.toString())">
                                <span>VND</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-span-5">
                    <div class="col-input-payment">
                        <p>VAT</p>
                        <div class="grid !grid-cols-6 gap-x-[.3125rem]">
                            <div class="group-input-payment {{ $disabledCuocVon ? '!bg-gray-100' : '' }} col-span-2">
                                <input type="number" min="0" max="100" step="1"
                                    {{ $disabledCuocVon ? 'readonly' : '' }}
                                    class="{{ $disabledCuocVon ? 'pointer-events-none' : '' }}" x-model="cuocvon.vat"
                                    @input="cuocvon.vat=sanitizeNumber($event.target.value)">
                                <span>%</span>
                            </div>
                            <div class="group-input-payment col-span-4 !bg-[#D5D5D5]/50">
                                <input type="text" class="!bg-transparent" readonly
                                    x-model="formatVND(cuocvon.vat_calc.toString())">
                                <span>VND</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-span-5">
                    <div class="col-input-payment">
                        <p>Tổng cước</p>
                        <div class="grid !grid-cols-12 !gap-x-[.625rem]">
                            <div class="col-span-full">
                                <div class="group-input-payment !bg-[#D5D5D5]/50">
                                    <input type="text" class="!bg-transparent" readonly
                                        x-model="formatVND(cuocvon.tong_cuoc_von.toString())">
                                    <span>VND</span>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
                <div class="col-span-5">
                    <div class="col-input-payment">
                        <p>Bonus SALE</p>
                        <div class="grid !grid-cols-6 gap-x-[.3125rem]">
                            <div class="group-input-payment {{ $disabledCuocVon ? '!bg-gray-100' : '' }} col-span-2">
                                <input type="number" min="0" max="100" step="1"
                                    {{ $disabledCuocVon ? 'readonly' : '' }}
                                    class="{{ $disabledCuocVon ? 'pointer-events-none' : '' }}"
                                    x-model="cuocvon.phantram_bonus_sale"
                                    @input="cuocvon.phantram_bonus_sale=sanitizeNumber($event.target.value)">
                                <span>%</span>
                            </div>
                            <div class="group-input-payment col-span-4 !bg-[#D5D5D5]/50">
                                <input type="text" class="!bg-transparent" readonly
                                    x-model="formatVND(cuocvon.bonus_sale.toString())">
                                <span>VND</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-span-full">
                    <div class="col-input-payment">
                        <p>Ghi chú</p>
                        <div class="grid !grid-cols-12 !gap-x-[.625rem]">
                            <div class="col-span-full">
                                <div class="group-input-payment {{ $disabledCuocVon ? '!bg-[#D5D5D5]/50' : '' }}">
                                    <input type="text" {{ $disabledCuocVon ? 'readonly' : '' }}
                                        class="{{ $disabledCuocVon ? 'pointer-events-none' : '' }}"
                                        x-model="cuocvon.ghichu_cuocvon">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @if (!$disabledCuocVon)
                <div class="bottom-cuocvon">
                    <button type="button" @click="addPhiKhacCuocVon()" class="!text-main-1">
                        <span>
                            <svg xmlns="http://www.w3.org/2000/svg" width="100%" height="100%"
                                viewBox="0 0 21 20" fill="none">
                                <path fill-rule="evenodd" clip-rule="evenodd"
                                    d="M9.30859 15.25C9.30859 15.4489 9.38761 15.6397 9.52826 15.7803C9.66892 15.921 9.85968 16 10.0586 16C10.2575 16 10.4483 15.921 10.5889 15.7803C10.7296 15.6397 10.8086 15.4489 10.8086 15.25V10.75H15.3086C15.5075 10.75 15.6983 10.671 15.8389 10.5303C15.9796 10.3897 16.0586 10.1989 16.0586 10C16.0586 9.80109 15.9796 9.61032 15.8389 9.46967C15.6983 9.32902 15.5075 9.25 15.3086 9.25H10.8086V4.75C10.8086 4.55109 10.7296 4.36032 10.5889 4.21967C10.4483 4.07902 10.2575 4 10.0586 4C9.85968 4 9.66892 4.07902 9.52826 4.21967C9.38761 4.36032 9.30859 4.55109 9.30859 4.75V9.25H4.80859C4.60968 9.25 4.41892 9.32902 4.27826 9.46967C4.13761 9.61032 4.05859 9.80109 4.05859 10C4.05859 10.1989 4.13761 10.3897 4.27826 10.5303C4.41892 10.671 4.60968 10.75 4.80859 10.75H9.30859V15.25Z"
                                    class="fill-main-1" />
                            </svg>
                        </span>
                        Nhập Phụ phí phát sinh
                    </button>
                </div>
            @endif
            <template x-if="cuocvon.chi_phi_khac.length > 0">
                <div class="box-phi-khac mt-[.9375rem] space-y-[.9375rem]">
                    <template x-for="(item, index) in cuocvon.chi_phi_khac" :key="index">
                        <div class="] grid">
                            <div class="col-span-4">
                                <div class="col-input-payment">
                                    <p x-html="`Chi phí khác (${index+1}) <span class='text-[#F00]'>*</span>`"></p>
                                    <div class="group-input-payment {{ $disabledCuocVon ? '!bg-gray-100' : '' }}">
                                        <input type="text" required x-model="item.so_tien"
                                            {{ $disabledCuocVon ? 'readonly' : '' }}
                                            class="{{ $disabledCuocVon ? 'pointer-events-none' : '' }}"
                                            @input="item.so_tien=formatVND($event.target.value)">
                                        <span>VND</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-span-5">
                                <div class="col-input-payment">
                                    <p>VAT</p>
                                    <div class="grid !grid-cols-6 gap-x-[.3125rem]">
                                        <div class="group-input-payment col-span-2 !bg-[#D5D5D5]/50">
                                            <input type="number" class="!bg-transparent" x-model="item.vat"
                                                min="0" max="100" readonly step="1">
                                            <span>%</span>
                                        </div>
                                        <div class="group-input-payment col-span-4 !bg-[#D5D5D5]/50">
                                            <input type="text" class="!bg-transparent" readonly
                                                x-model="formatVND(item.vat_calc.toString())">
                                            <span>VND</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-span-6">
                                <div class="col-input-payment">
                                    <p>Loại chi phí <span class='text-[#F00]'>*</span></p>
                                    <div
                                        class="group-input-payment group-input-payment-select {{ $disabledCuocVon ? '!bg-gray-100' : '' }}">
                                        <select x-model="item.loai_chi_phi" {{ $disabledCuocVon ? 'readonly' : '' }}
                                            class="{{ $disabledCuocVon ? 'pointer-events-none' : '' }}">
                                            @foreach ($phuphimua as $loai)
                                                <option value="{{ $loai->id }}">{{ $loai->namevi }}</option>
                                            @endforeach
                                        </select>
                                        <span></span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-span-9">
                                <div class="col-input-payment">
                                    <p>Ghi chú</p>
                                    <div class="flex items-center justify-between gap-x-[.25rem]">
                                        <div
                                            class="group-input-payment {{ $disabledCuocVon ? '!bg-gray-100' : '' }} flex-1">
                                            <input type="text" x-model="item.ghi_chu"
                                                {{ $disabledCuocVon ? 'readonly' : '' }}
                                                class="{{ $disabledCuocVon ? 'pointer-events-none' : '' }}">
                                        </div>
                                        @if (!$disabledCuocVon)
                                            <button type="button" @click="cuocvon.chi_phi_khac.splice(index, 1)">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="25" height="24"
                                                    viewBox="0 0 25 24" fill="none">
                                                    <path opacity="0.1"
                                                        d="M4.05859 12C4.05859 5.412 5.47059 4 12.0586 4C18.6466 4 20.0586 5.412 20.0586 12C20.0586 18.588 18.6466 20 12.0586 20C5.47059 20 4.05859 18.588 4.05859 12Z"
                                                        class="fill-main-1" />
                                                    <path d="M9.39209 12H14.7254" class="stroke-main-1"
                                                        stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round" />
                                                    <path
                                                        d="M4.05859 12C4.05859 5.412 5.47059 4 12.0586 4C18.6466 4 20.0586 5.412 20.0586 12C20.0586 18.588 18.6466 20 12.0586 20C5.47059 20 4.05859 18.588 4.05859 12Z"
                                                        class="stroke-main-1" stroke-width="1.5"
                                                        stroke-dasharray="3 3" />
                                                </svg>
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
            </template>
        </div>
        <div class="bottom-cuocvon" x-show="open" x-cloak>
            @if (!$disabledCuocVon)
                <button type="button" @click="addPhiChiHo()" class="!text-main-1">
                    <span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="100%" height="100%" viewBox="0 0 21 20"
                            fill="none">
                            <path fill-rule="evenodd" clip-rule="evenodd"
                                d="M9.30859 15.25C9.30859 15.4489 9.38761 15.6397 9.52826 15.7803C9.66892 15.921 9.85968 16 10.0586 16C10.2575 16 10.4483 15.921 10.5889 15.7803C10.7296 15.6397 10.8086 15.4489 10.8086 15.25V10.75H15.3086C15.5075 10.75 15.6983 10.671 15.8389 10.5303C15.9796 10.3897 16.0586 10.1989 16.0586 10C16.0586 9.80109 15.9796 9.61032 15.8389 9.46967C15.6983 9.32902 15.5075 9.25 15.3086 9.25H10.8086V4.75C10.8086 4.55109 10.7296 4.36032 10.5889 4.21967C10.4483 4.07902 10.2575 4 10.0586 4C9.85968 4 9.66892 4.07902 9.52826 4.21967C9.38761 4.36032 9.30859 4.55109 9.30859 4.75V9.25H4.80859C4.60968 9.25 4.41892 9.32902 4.27826 9.46967C4.13761 9.61032 4.05859 9.80109 4.05859 10C4.05859 10.1989 4.13761 10.3897 4.27826 10.5303C4.41892 10.671 4.60968 10.75 4.80859 10.75H9.30859V15.25Z"
                                class="fill-main-1" />
                        </svg>
                    </span>
                    Nhập Phí chi hộ
                </button>
            @endif
            <template x-if="cuocvon.phi_chi_ho.length > 0">
                <div class="box-phi-khac mt-[.9375rem] space-y-[.9375rem]">
                    <template x-for="(item, index) in cuocvon.phi_chi_ho" :key="index">
                        <div class="grid">
                            <div class="col-span-4">
                                <div class="col-input-payment">
                                    <p x-html="`Phí chi hộ (${index+1}) <span class='text-[#F00]'>*</span>`"></p>
                                    <div class="group-input-payment {{ $disabledCuocVon ? '!bg-gray-100' : '' }}">
                                        <input type="text" required x-model="item.so_tien"
                                            {{ $disabledCuocVon ? 'readonly' : '' }}
                                            class="{{ $disabledCuocVon ? 'pointer-events-none' : '' }}"
                                            @input="item.so_tien=formatVND($event.target.value)">
                                        <span>VND</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-span-5">
                                <div class="col-input-payment">
                                    <p>Loại chi hộ <span class='text-[#F00]'>*</span></p>
                                    <div
                                        class="group-input-payment group-input-payment-select {{ $disabledCuocVon ? '!bg-gray-100' : '' }}">
                                        <select x-model="item.loai_chi_phi" {{ $disabledCuocVon ? 'readonly' : '' }}
                                            class="{{ $disabledCuocVon ? 'pointer-events-none' : '' }}">
                                            @foreach ($loaichiho as $loai)
                                                <option value="{{ $loai->id }}">{{ $loai->namevi }}</option>
                                            @endforeach
                                        </select>
                                        <span></span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-span-5">
                                <div class="col-input-payment">
                                    <p>Trạng thái <span class='text-[#F00]'>*</span></p>
                                    <div
                                        class="group-input-payment group-input-payment-select {{ $disabledCuocVon ? '!bg-gray-100' : '' }}">
                                        <select x-model="item.trang_thai_chi_phi"
                                            {{ $disabledCuocVon ? 'readonly' : '' }}
                                            class="{{ $disabledCuocVon ? 'pointer-events-none' : '' }}">
                                            @foreach ($trangthaichiho as $loai)
                                                <option value="{{ $loai->id }}">{{ $loai->namevi }}</option>
                                            @endforeach
                                        </select>
                                        <span></span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-span-10">
                                <div class="col-input-payment">
                                    <p>Ghi chú</p>
                                    <div class="flex items-center justify-between gap-x-[.25rem]">
                                        <div
                                            class="group-input-payment {{ $disabledCuocVon ? '!bg-gray-100' : '' }} flex-1">
                                            <input type="text" x-model="item.ghi_chu"
                                                {{ $disabledCuocVon ? 'readonly' : '' }}
                                                class="{{ $disabledCuocVon ? 'pointer-events-none' : '' }}">
                                        </div>
                                        @if (!$disabledCuocVon)
                                            <button type="button" @click="cuocvon.phi_chi_ho.splice(index, 1)">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="25" height="24"
                                                    viewBox="0 0 25 24" fill="none">
                                                    <path opacity="0.1"
                                                        d="M4.05859 12C4.05859 5.412 5.47059 4 12.0586 4C18.6466 4 20.0586 5.412 20.0586 12C20.0586 18.588 18.6466 20 12.0586 20C5.47059 20 4.05859 18.588 4.05859 12Z"
                                                        class="fill-main-1" />
                                                    <path d="M9.39209 12H14.7254" class="stroke-main-1"
                                                        stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round" />
                                                    <path
                                                        d="M4.05859 12C4.05859 5.412 5.47059 4 12.0586 4C18.6466 4 20.0586 5.412 20.0586 12C20.0586 18.588 18.6466 20 12.0586 20C5.47059 20 4.05859 18.588 4.05859 12Z"
                                                        class="stroke-main-1" stroke-width="1.5"
                                                        stroke-dasharray="3 3" />
                                                </svg>
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
            </template>
        </div>
        <div class="total-cuocvon">
            <div class="grid grid-cols-2 gap-x-[1.5625rem]">
                <div>
                    <ul class="m-0 space-y-[.9375rem] p-0">
                        <li class="flex items-center justify-between">
                            <p>Cân nặng ban đầu:</p>
                            <p>{{ $item->cannangg }}</p>
                        </li>
                        <li class="flex items-center justify-between">
                            <p>Cân nặng quy đổi:</p>
                            <p>{{ $item->cannangv }}</p>
                        </li>
                        <li class="text-main-1 flex items-center justify-between">
                            <p>Cân nặng tính phí:</p>
                            <p class="!text-main-1 !font-semibold">{{ $item->cannangc }}</p>
                        </li>
                    </ul>
                </div>
                <div>
                    <ul class="m-0 space-y-[.9375rem] p-0">
                        <li class="flex items-center justify-between">
                            <p>Cước vốn:</p>
                            <p class="!font-normal text-[#8C8C8C]"
                                x-text="$store.globalFunc.format_currency(formatNumber(cuocvon.don_gia.toString()))">
                            </p>
                        </li>
                        <template x-if="cuocvon.ppxd_calc > 0">
                            <li class="flex items-center justify-between">
                                <p x-html="`PPXD <span class='text-main-1'>(${cuocvon.ppxd}%)</span>:`">
                                </p>
                                <p class="!font-normal text-[#8C8C8C]"
                                    x-text="$store.globalFunc.format_currency(formatNumber(cuocvon.ppxd_calc.toString()))">
                                </p>
                            </li>
                        </template>
                        <li class="flex items-center justify-between">
                            <p>Lợi nhuận SALE:</p>
                            <p class="!font-normal text-[#8C8C8C]"
                                x-text="$store.globalFunc.format_currency(formatNumber(cuocvon.net_sale.toString()))">
                            </p>
                        </li>
                        <template x-if="cuocvon.bonus_sale > 0">
                            <li class="flex items-center justify-between">
                                <p
                                    x-html="`Bonus SALE <span class='text-main-1'>(${cuocvon.phantram_bonus_sale}%)</span>:`">
                                </p>
                                <p class="!font-normal text-[#8C8C8C]"
                                    x-text="$store.globalFunc.format_currency(formatNumber(cuocvon.bonus_sale.toString()))">
                                </p>
                            </li>
                        </template>
                        <template x-if="cuocvon.chi_phi_khac.length > 0">
                            <template x-for="(item, index) in cuocvon.chi_phi_khac" :key="index">
                                <li class="flex items-center justify-between">
                                    <p x-text="`${phu_phi_mua(item.loai_chi_phi)}:`"></p>
                                    <p class="!font-normal text-[#8C8C8C]"
                                        x-text="$store.globalFunc.format_currency(formatNumber(item.so_tien.toString()))">
                                    </p>
                                </li>
                            </template>
                        </template>
                        <template x-if="cuocvon.phi_chi_ho.length > 0">
                            <template x-for="(item, index) in cuocvon.phi_chi_ho" :key="index">
                                <li class="flex items-center justify-between">
                                    <p x-text="`Phí chi hộ (${loai_chi_ho(item.loai_chi_phi)}):`"
                                        class="text-[#A60000]"></p>
                                    <p class="!font-normal text-[#A60000]"
                                        x-text="$store.globalFunc.format_currency(formatNumber(item.so_tien.toString()))">
                                    </p>
                                </li>
                            </template>
                        </template>
                        <template x-if="cuocvon.vat_calc > 0">
                            <li class="flex items-center justify-between">
                                <p x-html="`Tổng VAT <span class='text-main-1'>(${cuocvon.vat}%)</span>`">:</p>
                                <p class="!font-normal text-[#8C8C8C]"
                                    x-text="$store.globalFunc.format_currency(formatNumber(cuocvon.tong_vat.toString()))">
                                </p>
                            </li>
                        </template>
                        <li class="text-main-1 flex items-center justify-between">
                            <p>Tổng chi phí lô hàng:</p>
                            <p class="text-main-1 !font-normal"
                                x-text="$store.globalFunc.format_currency(formatNumber(cuocvon.tong_cuoc.toString()))">
                            </p>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
