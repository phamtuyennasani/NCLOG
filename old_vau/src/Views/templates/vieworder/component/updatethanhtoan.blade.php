<div class="box-cap-nhat-thanh-toan detail-box-payment !mb-0 space-y-[1.125rem] !p-0" x-data="ChosenFile()">
    <div class="box-update-khachhang body-payment grid grid-cols-12 gap-x-[.625rem]">
        <div class="bottom-cuocvon col-span-5 !mt-0">
            <div class="col-input-payment">
                <p>Khách hàng</p>
                <div class="grid !grid-cols-5 gap-x-[.625rem]">
                    <div class="col-span-4">
                        <div class="group-input-payment group-input-payment-select {{ $disabledCuocBan && !request()->userLogin()->hasAnyRole([ADMIN, MANAGER])? 'disabled-payment': '' }}">
                            <select name="data[payment_status]" id="id_khach_hang" class="" {{ $disabledCuocBan &&  !request()->userLogin()->hasAnyRole([ADMIN, MANAGER])? 'readonly': '' }}>
                                @foreach ($trangthaithanhtoan_khachhang as $v)
                                    <option {{ $item->payment_status == $v['id'] ? 'selected' : '' }} value="{{ $v['id'] }}">{{ $v['namevi'] }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="bottom-cuocvon-upload-photo flex items-center justify-center">
                        <button type="button" @click="$refs.fileKhachhang.click()" {{ $disabledCuocBan && !request()->userLogin()->hasAnyRole([ADMIN, MANAGER]) ? 'disabled' : '' }}>
                            <svg width="100%" height="100%" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M8.66699 2.6665H5.86699C4.74689 2.6665 4.18683 2.6665 3.75901 2.88449C3.38269 3.07624 3.07673 3.3822 2.88498 3.75852C2.66699 4.18634 2.66699 4.7464 2.66699 5.8665V10.1332C2.66699 11.2533 2.66699 11.8133 2.88498 12.2412C3.07673 12.6175 3.38269 12.9234 3.75901 13.1152C4.18683 13.3332 4.74689 13.3332 5.86699 13.3332H10.1337C11.2538 13.3332 11.8138 13.3332 12.2417 13.1152C12.618 12.9234 12.9239 12.6175 13.1157 12.2412C13.3337 11.8133 13.3337 11.2533 13.3337 10.1332V7.33317"
                                    stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                <path
                                    d="M2.66699 10.6666L5.52892 7.80462C5.78927 7.54429 6.21138 7.54429 6.47173 7.80462L8.66699 9.99989M8.66699 9.99989L10.5289 8.13796C10.7893 7.87762 11.2114 7.87762 11.4717 8.13796L13.3337 9.99989M8.66699 9.99989L10.167 11.4999"
                                    stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M12.0003 5.33333V2M12.0003 2L10.667 3.33333M12.0003 2L13.3337 3.33333" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </button>
                        <input type="file" name="file-khachhang" id="file-khachhang" x-ref="fileKhachhang" class="hidden">
                    </div>
                </div>
            </div>
        </div>
        <div class="bottom-cuocvon col-span-7 !mt-0">
            <div class="col-input-payment">
                <p>Số hóa đơn</p>
                <div class="flex items-center justify-between gap-x-[.25rem]">
                    <div class="group-input-payment flex-1 {{ $disabledCuocBan && !request()->userLogin()->hasAnyRole([ADMIN, MANAGER])? 'disabled-payment': '' }}">
                        <input type="text" name="data[hoadon_khachhang]" {{ $disabledCuocBan &&  !request()->userLogin()->hasAnyRole([ADMIN, MANAGER])? 'readonly': '' }} placeholder="Số hóa đơn" class="" value="{{ $item->hoadon_khachhang }}">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="box-update-khachhang body-payment grid grid-cols-12 gap-x-[.625rem]">
        <div class="bottom-cuocvon col-span-5 !mt-0">
            <div class="col-input-payment">
                <p>Thanh toán NCC</p>
                <div class="grid !grid-cols-5 gap-x-[.625rem]">
                    <div class="col-span-4">
                        <div class="group-input-payment group-input-payment-select {{ $disabledCuocVon && !request()->userLogin()->hasAnyRole([ADMIN, MANAGER])? 'disabled-payment': '' }}">
                            <select name="data[payment_status_ncc]" id="id_ncc" class="" {{ $disabledCuocVon &&  !request()->userLogin()->hasAnyRole([ADMIN, MANAGER])? 'readonly': '' }}>
                                @foreach ($trangthaithanhtoan_ncc as $v)
                                    <option {{ $item->payment_status_ncc == $v->id ? 'selected' : '' }} value="{{ $v->id }}">{{ $v->namevi }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="bottom-cuocvon-upload-photo flex items-center justify-center">
                        <button type="button" @click="$refs.fileNcc.click()" class="" {{ $disabledCuocVon && !request()->userLogin()->hasAnyRole([ADMIN, MANAGER]) ? 'disabled' : '' }}>
                            <svg width="100%" height="100%" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M8.66699 2.6665H5.86699C4.74689 2.6665 4.18683 2.6665 3.75901 2.88449C3.38269 3.07624 3.07673 3.3822 2.88498 3.75852C2.66699 4.18634 2.66699 4.7464 2.66699 5.8665V10.1332C2.66699 11.2533 2.66699 11.8133 2.88498 12.2412C3.07673 12.6175 3.38269 12.9234 3.75901 13.1152C4.18683 13.3332 4.74689 13.3332 5.86699 13.3332H10.1337C11.2538 13.3332 11.8138 13.3332 12.2417 13.1152C12.618 12.9234 12.9239 12.6175 13.1157 12.2412C13.3337 11.8133 13.3337 11.2533 13.3337 10.1332V7.33317"
                                    stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                <path
                                    d="M2.66699 10.6666L5.52892 7.80462C5.78927 7.54429 6.21138 7.54429 6.47173 7.80462L8.66699 9.99989M8.66699 9.99989L10.5289 8.13796C10.7893 7.87762 11.2114 7.87762 11.4717 8.13796L13.3337 9.99989M8.66699 9.99989L10.167 11.4999"
                                    stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M12.0003 5.33333V2M12.0003 2L10.667 3.33333M12.0003 2L13.3337 3.33333" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </button>
                        <input type="file" name="file-ncc" id="file-ncc" x-ref="fileNcc" class="hidden">
                    </div>
                </div>
            </div>
        </div>
        <div class="bottom-cuocvon col-span-7 !mt-0">
            <div class="col-input-payment">
                <p>Số hóa đơn</p>
                <div class="flex items-center justify-between gap-x-[.25rem]">
                    <div class="group-input-payment flex-1 {{ $disabledCuocVon && !request()->userLogin()->hasAnyRole([ADMIN, MANAGER])? 'disabled-payment': '' }}">
                        <input type="text" name="data[hoadon_ncc]" {{ $disabledCuocVon &&  !request()->userLogin()->hasAnyRole([ADMIN, MANAGER])? 'readonly': '' }} placeholder="Số hóa đơn" class="" value="{{ $item->hoadon_ncc }}">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    function ChosenFile() {
        return {

        }
    }
</script>
