<div class="detail-box detail-box-payment !p-0">
    <div class="title-box-detail flex items-center justify-between">
        <h3>Sửa Giá bán </h3>
        <button type="button" data-bs-dismiss="modal"
            class="xxl:!w-vw-[14] xxl:!h-vw-[14] flex !h-[14px] !w-[14px] items-center justify-center !p-0">
            <svg width="100%" height="100%" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path fill-rule="evenodd" clip-rule="evenodd"
                    d="M0.29289 0.29289C0.68342 -0.09763 1.31658 -0.09763 1.70711 0.29289L7 5.5858L12.2929 0.29289C12.6834 -0.09763 13.3166 -0.09763 13.7071 0.29289C14.0976 0.68342 14.0976 1.31658 13.7071 1.70711L8.4142 7L13.7071 12.2929C14.0976 12.6834 14.0976 13.3166 13.7071 13.7071C13.3166 14.0976 12.6834 14.0976 12.2929 13.7071L7 8.4142L1.70711 13.7071C1.31658 14.0976 0.68342 14.0976 0.29289 13.7071C-0.09763 13.3166 -0.09763 12.6834 0.29289 12.2929L5.5858 7L0.29289 1.70711C-0.09763 1.31658 -0.09763 0.68342 0.29289 0.29289Z"
                    fill="black" />
            </svg>

        </button>
    </div>
    <div class="body-payment">
        <div class="box-top-payment">
            <div class="grid">
                <div class="col-span-4">
                    <div class="col-input-payment">
                        <p>Cước bán</p>
                        <div class="group-input-payment">
                            <input type="text" x-model="cuocban.cuoc_ban"
                                @input="cuocban.cuoc_ban=formatVND($event.target.value)">
                            <span>VND</span>
                        </div>
                    </div>
                </div>
                <div class="col-span-6">
                    <div class="col-input-payment">
                        <p>VAT</p>
                        <div class="grid !grid-cols-7 gap-x-[.3125rem]">
                            <div class="group-input-payment col-span-3">
                                <input type="text" min="0" max="100" step="1"
                                    x-model="cuocban.vat_cuoc_ban"
                                    @input.debounce.50ms="cuocban.vat_cuoc_ban=$store.globalFunc.sanitizeNumber($event.target.value)">
                                <span>%</span>
                            </div>
                            <div class="group-input-payment col-span-4 !bg-[#D5D5D5]">
                                <input type="text" class="!bg-transparent" readonly
                                    x-model="formatVND(cuocban.vat_cuoc_ban_calc.toString())">
                                <span>VND</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-span-11">
                    <div class="col-input-payment">
                        <p>Tổng cước</p>
                        <div class="grid !grid-cols-12 !gap-x-[.625rem]">
                            <div class="col-span-4">
                                <div class="group-input-payment !bg-[#D5D5D5]">
                                    <input type="text" class="!bg-transparent" readonly
                                        x-model="formatVND(cuocban.tong_cuoc_ban.toString())">
                                    <span>VND</span>
                                </div>
                            </div>
                            <div class="col-span-8 flex items-center">
                                <button type="button" @click="addPhiKhacCuocBan()">
                                    <span>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="100%" height="100%"
                                            viewBox="0 0 21 20" fill="none">
                                            <path fill-rule="evenodd" clip-rule="evenodd"
                                                d="M9.30859 15.25C9.30859 15.4489 9.38761 15.6397 9.52826 15.7803C9.66892 15.921 9.85968 16 10.0586 16C10.2575 16 10.4483 15.921 10.5889 15.7803C10.7296 15.6397 10.8086 15.4489 10.8086 15.25V10.75H15.3086C15.5075 10.75 15.6983 10.671 15.8389 10.5303C15.9796 10.3897 16.0586 10.1989 16.0586 10C16.0586 9.80109 15.9796 9.61032 15.8389 9.46967C15.6983 9.32902 15.5075 9.25 15.3086 9.25H10.8086V4.75C10.8086 4.55109 10.7296 4.36032 10.5889 4.21967C10.4483 4.07902 10.2575 4 10.0586 4C9.85968 4 9.66892 4.07902 9.52826 4.21967C9.38761 4.36032 9.30859 4.55109 9.30859 4.75V9.25H4.80859C4.60968 9.25 4.41892 9.32902 4.27826 9.46967C4.13761 9.61032 4.05859 9.80109 4.05859 10C4.05859 10.1989 4.13761 10.3897 4.27826 10.5303C4.41892 10.671 4.60968 10.75 4.80859 10.75H9.30859V15.25Z"
                                                fill="#C40C0C" />
                                        </svg>
                                    </span>
                                    Nhập Phụ phí phát sinh
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <template x-if="cuocban.chi_phi_khac.length > 0">
                <div class="box-phi-khac mt-[.9375rem] space-y-[.9375rem]">
                    <template x-for="(item, index) in cuocban.chi_phi_khac" :key="index">
                        <div class="] grid">
                            <div class="col-span-4">
                                <div class="col-input-payment">
                                    <p x-html="`Chi phí khác (${index+1}) <span class='text-[#F00]'>*</span>`"></p>
                                    <div class="group-input-payment">
                                        <input type="text" required x-model="item.so_tien"
                                            @input="item.so_tien=formatVND($event.target.value)">
                                        <span>VND</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-span-5">
                                <div class="col-input-payment">
                                    <p>VAT</p>
                                    <div class="grid !grid-cols-6 gap-x-[.3125rem]">
                                        <div class="group-input-payment col-span-2">
                                            <input type="number" x-model="item.vat" min="0" max="100"
                                                step="1">
                                            <span>%</span>
                                        </div>
                                        <div class="group-input-payment col-span-4 !bg-[#D5D5D5]">
                                            <input type="text" class="!bg-transparent" readonly
                                                x-model="formatVND(item.vat_so_tien.toString())">
                                            <span>VND</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-span-6">
                                <div class="col-input-payment">
                                    <p>Loại chi phí <span class='text-[#F00]'>*</span></p>
                                    <div class="group-input-payment group-input-payment-select">
                                        <select x-model="item.loai_chi_phi">
                                            @foreach ($phuphiban as $loai)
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
                                        <div class="group-input-payment flex-1">
                                            <input type="text" x-model="item.ghi_chu">
                                        </div>
                                        <button type="button" @click="cuocban.chi_phi_khac.splice(index, 1)">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="25" height="24"
                                                viewBox="0 0 25 24" fill="none">
                                                <path opacity="0.1"
                                                    d="M4.05859 12C4.05859 5.412 5.47059 4 12.0586 4C18.6466 4 20.0586 5.412 20.0586 12C20.0586 18.588 18.6466 20 12.0586 20C5.47059 20 4.05859 18.588 4.05859 12Z"
                                                    fill="#C40C0C" />
                                                <path d="M9.39209 12H14.7254" stroke="#EC1D25" stroke-width="2"
                                                    stroke-linecap="round" stroke-linejoin="round" />
                                                <path
                                                    d="M4.05859 12C4.05859 5.412 5.47059 4 12.0586 4C18.6466 4 20.0586 5.412 20.0586 12C20.0586 18.588 18.6466 20 12.0586 20C5.47059 20 4.05859 18.588 4.05859 12Z"
                                                    stroke="#EC1D25" stroke-width="1.5" stroke-dasharray="3 3" />
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
            </template>
        </div>
        <div class="bottom-cuocvon">
            <div class="grid">
                <div class="col-span-4">
                    <div class="col-input-payment">
                        <p>
                            @if (request()->userLogin()->hasRole(SALE))
                                Bonus KH
                            @else
                                Hoa hồng KH
                            @endif
                        </p>
                        <div class="group-input-payment">
                            <input type="text" required x-model="cuocban.bonus_kh"
                                @input="cuocban.bonus_kh=formatVND($event.target.value)">
                            <span>VND</span>
                        </div>
                    </div>
                </div>
                <div class="col-span-10">
                    <div class="col-input-payment">
                        <p>Ghi chú</p>
                        <div class="flex items-center justify-between gap-x-[.25rem]">
                            <div class="group-input-payment flex-1">
                                <input type="text" x-model="cuocban.ghi_chu_hhkh">
                            </div>
                        </div>
                    </div>
                </div>
                @if (request()->userLogin()->hasRole(SALE))
                    <div class="col-span-10">
                        <div class="col-input-payment">
                            <p>Mã DEBIT gửi khách</p>
                            <div class="flex items-center justify-between gap-x-[.25rem]">
                                <div class="group-input-payment flex-1">
                                    <input type="text" x-model="cuocban.ma_debit">
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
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
                        <li class="flex items-center justify-between text-[#C40C0C]">
                            <p>Cân nặng tính phí:</p>
                            <p class="!font-semibold !text-[#C40C0C]">{{ $item->cannangc }}</p>
                        </li>
                    </ul>
                </div>
                <div>
                    <ul class="m-0 space-y-[.9375rem] p-0">
                        <li class="flex items-center justify-between">
                            <p>Cước vận chuyển:</p>
                            <p class="!font-normal text-[#8C8C8C]"
                                x-text="format_currency(formatNumber(cuocban.cuoc_ban.toString()))"></p>
                        </li>
                        <template x-if="cuocban.chi_phi_khac.length > 0">
                            <template x-for="(item, index) in cuocban.chi_phi_khac" :key="index">
                                <li class="flex items-center justify-between">
                                    <p x-text="`${phu_phi_ban(item.loai_chi_phi)}:`"></p>
                                    <p class="!font-normal text-[#8C8C8C]"
                                        x-text="format_currency(formatNumber(item.so_tien.toString()))"></p>
                                </li>
                            </template>
                        </template>
                        <li class="flex items-center justify-between">
                            <p
                                x-html="`HHKD <span class='text-[#C40C0C]'>(${payment.phantram_hhkd.toString()}%):</span>`">
                            </p>
                            <p class="!font-normal text-[#C40C0C]"
                                x-text="format_currency(formatNumber(payment.tien_hhkd.toString()))"></p>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
