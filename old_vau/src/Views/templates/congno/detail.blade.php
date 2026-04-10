@extends('layout')
@section('content')
    <div class="page-congno w-full" x-data="CongNoDetail()">
        <form action="" id="detail-congno" @submit.prevent="submitForm" enctype="multipart/form-data" @editpricesuccess.window="editPriceSuccess()">
            <h1 class="xxl:!text-vw-[20] xxl:!mb-vw-[15] !mb-[.9375rem] !text-[1.25rem] !font-[600] !leading-[normal]">
                Mã công nợ: <span class="text-main-1">{{ $item->sohoadon }}</span>
            </h1>
            <div class="detail-congno grid grid-cols-12 gap-x-[.625rem]">
                <div class="cong-no-orders col-span-6">
                    <div class="box-list-orders">
                        <div class="mb-[1.25rem] flex items-center justify-between">
                            <p class="text-main-1 mb-0 text-[1.25rem] font-medium">Danh sách đơn hàng:</p>
                            @if ($item->status != CONG_NO_DA_THANH_TOAN)
                                <button @click="LamMoiCongNo({{ $item->id }})" class="cus-btn btn-out !bg-main-1 !border-main-1 hover:!bg-update hover:!border-update flex items-center justify-center gap-x-[0.4rem]">Làm mới công nợ</button>
                            @endif
                        </div>
                        <div class="table-data" x-init="initDataTable">
                            <table class="order-column table !border-[0] border-l-[0] border-solid border-[#F9FAFB] bg-[#ffffff]" id="DataTable" x-ref="DataTable">
                                <thead class="text-white">
                                    <th class="th-first saveinfosender min-w-[4rem] !bg-[#F9FAFB] !px-[0.3vw] text-center text-[0.875rem] font-normal !text-[#7C7C7C]">
                                        STT
                                    </th>
                                    <th class="!bg-[#F9FAFB] !px-[0.3vw] text-left text-[0.875rem] font-normal !text-[#7C7C7C]">
                                        Ngày tạo</th>
                                    <th class="!bg-[#F9FAFB] !px-[0.3vw] text-left text-[0.875rem] font-normal !text-[#7C7C7C]">
                                        Mã đơn hàng</th>
                                    <th class="!bg-[#F9FAFB] !px-[0.3vw] text-left text-[0.875rem] font-normal !text-[#7C7C7C]">
                                        Dịch vụ</th>
                                    <th class="!bg-[#F9FAFB] !px-[0.3vw] text-left text-[0.875rem] font-normal !text-[#7C7C7C]">
                                        Nước đến</th>
                                    <th class="!bg-[#F9FAFB] !px-[0.3vw] text-center text-[0.875rem] font-normal !text-[#7C7C7C]">
                                        Trạng thái</th>
                                    <th class="!bg-[#F9FAFB] !px-[0.3vw] text-center text-[0.875rem] font-normal !text-[#7C7C7C]">
                                        Tổng cước (VAT)</th>
                                </thead>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="col-span-6">
                    <div class="sticky top-3 grid grid-cols-7 gap-[.625rem]">
                        <div class="cong-no-form col-span-4">
                            <div class="box-item-detail">
                                <ul class="m-0 space-y-[1.25rem] p-0">
                                    <li class="flex items-center justify-between">
                                        <p class="mb-0 text-[1rem] font-medium">Trạng thái công nợ:</p>
                                        <p class="mb-0 text-[1rem] font-medium">
                                            <span class="status-detail inline-flex rounded-[.3125rem] px-[.625rem] py-[.3125rem] text-center"
                                                style="--color:#{{ $item->trangthai?->options2['color'] }};--bg:{{ \Func::hexToRgba($item->trangthai?->options2['color'], 0.1) }}">{{ $item->trangthai->name }}</span>
                                        </p>
                                    </li>
                                    <li class="flex items-center justify-between">
                                        <p class="mb-0 text-[1rem] font-medium">Ngày tạo công nợ:</p>
                                        <p class="mb-0 text-[1rem] font-medium">
                                            <span>{{ \Carbon\Carbon::parse($item->ngaytaohoadon)->format('d/m/Y') }}</span>
                                        </p>
                                    </li>
                                    <li class="flex items-center justify-between">
                                        <p class="mb-0 text-[1rem] font-medium">Mã công nợ:</p>
                                        <p class="mb-0 text-[1rem] font-semibold">
                                            <span class="text-main-1">{{ $item->sohoadon }}</span>
                                        </p>
                                    </li>
                                    <li class="flex items-center justify-between">
                                        <p class="mb-0 text-[1rem] font-medium">Hạn thanh toán:</p>
                                        <p class="mb-0 text-[1rem] font-medium">
                                            <span>{{ \Carbon\Carbon::parse($item->hanthanhtoan)->format('d/m/Y') }}</span>
                                        </p>
                                    </li>
                                    <li class="flex items-center justify-between">
                                        <p class="mb-0 text-[1rem] font-medium">Ảnh thanh toán:</p>
                                        <p class="mb-0 text-[1rem] font-medium">
                                            @if (!empty($item->photo))
                                                <span class="photo-detail" data-fancybox data-src="{{ assets_photo('congno', '', $item->photo, '') }}">
                                                    <svg width="100%" height="100%" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path
                                                            d="M2.25 21C2.05109 21 1.86032 20.921 1.71967 20.7803C1.57902 20.6397 1.5 20.4489 1.5 20.25V3.75C1.5 3.55109 1.57902 3.36032 1.71967 3.21967C1.86032 3.07902 2.05109 3 2.25 3H21.75C21.9489 3 22.1397 3.07902 22.2803 3.21967C22.421 3.36032 22.5 3.55109 22.5 3.75V20.25C22.5 20.4489 22.421 20.6397 22.2803 20.7803C22.1397 20.921 21.9489 21 21.75 21H2.25ZM9.645 15.645L8.0295 14.0295C7.88885 13.8889 7.69812 13.8099 7.49925 13.8099C7.30038 13.8099 7.10965 13.8889 6.969 14.0295L3 18.0015H21.2505L15.576 11.1915C15.5056 11.1068 15.4175 11.0387 15.3178 10.9919C15.2181 10.9452 15.1094 10.9209 14.9993 10.9209C14.8891 10.9209 14.7804 10.9452 14.6807 10.9919C14.581 11.0387 14.4929 11.1068 14.4225 11.1915L10.752 15.5955C10.6852 15.6756 10.6025 15.7409 10.5091 15.7872C10.4156 15.8335 10.3136 15.8599 10.2094 15.8645C10.1053 15.8692 10.0013 15.8521 9.90407 15.8143C9.80689 15.7765 9.71865 15.7188 9.645 15.645ZM6 9C6.0001 9.29557 6.05841 9.58823 6.17161 9.86127C6.28482 10.1343 6.45069 10.3824 6.65976 10.5913C6.86883 10.8002 7.11701 10.9659 7.39012 11.079C7.66323 11.192 7.95593 11.2501 8.2515 11.25C8.54707 11.2499 8.83973 11.1916 9.11277 11.0784C9.3858 10.9652 9.63387 10.7993 9.8428 10.5902C10.0517 10.3812 10.2174 10.133 10.3305 9.85988C10.4435 9.58677 10.5016 9.29407 10.5015 8.9985C10.5013 8.40156 10.264 7.82916 9.84174 7.4072C9.4195 6.98524 8.84694 6.7483 8.25 6.7485C7.65306 6.7487 7.08066 6.98602 6.6587 7.40826C6.23674 7.8305 5.9998 8.40306 6 9Z"
                                                            fill="#00B389" />
                                                    </svg>
                                                </span>
                                            @else
                                                -
                                            @endif
                                        </p>
                                    </li>
                                </ul>
                                <hr>
                                <p class="text-main-1 mb-[1.25rem] text-[1.25rem] font-medium">Chi tiết chi phí:</p>
                                <ul class="m-0 space-y-[1.25rem] p-0">
                                    <li class="flex items-center justify-between">
                                        <p class="mb-0 text-[1rem] font-medium">Tổng cân nặng tính phí:</p>
                                        <p class="mb-0 text-[1rem] font-medium">
                                            <span class="text-[#8C8C8C]">{{ $item->sumCanNangThucTe }} KG</span>
                                        </p>
                                    </li>
                                    <li class="li-sub flex items-center justify-between">
                                        <p class="mb-0 text-[1rem] font-medium">Cước bán:</p>
                                        <p class="mb-0 text-[1rem] font-medium">
                                            <span class="text-[#8C8C8C]" x-ref="dongia">{{ number_format($item->dongia, 0, ',', '.') }}</span>
                                        </p>
                                    </li>
                                    <li class="li-sub flex items-center justify-between">
                                        <p class="mb-0 text-[1rem] font-medium">PPXD:</p>
                                        <p class="mb-0 text-[1rem] font-medium">
                                            <span class="text-[#8C8C8C]" x-ref="ppxd">{{ number_format($item->ppxd, 0, ',', '.') }}</span>
                                        </p>
                                    </li>
                                    <li class="li-sub flex items-center justify-between">
                                        <p class="mb-0 text-[1rem] font-medium">Chi phí khác:</p>
                                        <p class="mb-0 text-[1rem] font-medium">
                                            <span class="text-[#8C8C8C]" x-ref="phuphi">{{ number_format($item->phuphi, 0, ',', '.') }}</span>
                                        </p>
                                    </li>
                                    <li class="li-sub flex items-center justify-between">
                                        <p class="mb-0 text-[1rem] font-medium">Tổng VAT:</p>
                                        <p class="mb-0 text-[1rem] font-medium">
                                            <span class="text-[#8C8C8C]" x-ref="tongvat">{{ number_format($item->tongvat, 0, ',', '.') }}</span>
                                        </p>
                                    </li>
                                    <li class="flex items-center justify-between">
                                        <p class="mb-0 text-[1rem] font-medium">Tổng cước (Bao gồm VAT):</p>
                                        <p class="mb-0 text-[1rem] font-medium">
                                            <span class="text-main-1" x-ref="tongcuoc">{{ number_format($item->tongcuoc, 0, ',', '.') }}
                                                VNĐ</span>
                                        </p>
                                    </li>
                                </ul>
                                @if (!request()->userLogin()->hasRole(CTV))
                                    <hr>
                                    <div class="group-button-congno-detail !space-y-[.9375rem]">
                                        <button type="button" class="group" @click="exportExcelDebit({{ $item->id }},'{{ $item->sohoadon }}')">
                                            <span>
                                                <svg xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none" width="100%" height="100%" viewBox="0 0 24 24" fill="none">
                                                    <path
                                                        d="M18 6.00001V6.75001H18.75V6.00001H18ZM5.07107 6.75001H18V5.25001H5.07107V6.75001ZM18.75 6.00001V4.30603H17.25V6.00001H18.75ZM15.6111 1.58367L4.81353 3.12618L5.02566 4.6111L15.8232 3.06859L15.6111 1.58367ZM4.81353 3.12618C3.91638 3.25434 3.25 4.02269 3.25 4.92894H4.75C4.75 4.76916 4.86749 4.6337 5.02566 4.6111L4.81353 3.12618ZM18.75 4.30603C18.75 2.63252 17.2678 1.347 15.6111 1.58367L15.8232 3.06859C16.5763 2.96102 17.25 3.54534 17.25 4.30603H18.75ZM5.07107 5.25001C4.89375 5.25001 4.75 5.10626 4.75 4.92894H3.25C3.25 5.93469 4.06532 6.75001 5.07107 6.75001V5.25001Z"
                                                        class="fill-main-1 group-active:fill-white" />
                                                    <path d="M8 12H16" class="stroke-main-1 group-active:stroke-white" stroke-width="1.5" stroke-linecap="round" />
                                                    <path d="M8 15.5H13.5" class="stroke-main-1 group-active:stroke-white" stroke-width="1.5" stroke-linecap="round" />
                                                    <path d="M4 6V19C4 20.6569 5.34315 22 7 22H17C18.6569 22 20 20.6569 20 19V14M4 6V5M4 6H17C18.6569 6 20 7.34315 20 9V10" class="stroke-main-1 group-active:stroke-white" />
                                                </svg>
                                            </span>
                                            Xuất file excel debit
                                        </button>
                                        @if (in_array($item->status, [CONG_NO_DA_CHOT, CONG_NO_QUA_HAN]))
                                            <button type="button" class="group" @click="guiEmailDebit({{ $item->id }})">
                                                <span>
                                                    <svg width="100%" height="100%" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M20 12V6H12H4V12V18H12" class="stroke-main-1 group-active:stroke-white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                                        <path d="M19.9994 16H14.3994" class="stroke-main-1 group-active:stroke-white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                                        <path d="M18 14L20 16L18 18" class="stroke-main-1 group-active:stroke-white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                                        <path d="M4 6L12 12L20 6" class="stroke-main-1 group-active:stroke-white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                                    </svg>

                                                </span>
                                                Gửi mail nhắc ghi nợ
                                            </button>
                                        @endif
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="cong-no-info col-span-3">
                            <div class="box-item-detail space-y-[1.25rem] !p-[.8125rem]">
                                @if (!request()->userLogin()->hasRole(CTV))
                                    <div class="wrap-input-form wrap-block-step">
                                        <input type="hidden" name="id_cong_no" value="{{ $item->id }}">
                                        <p>Tình trạng thanh toán:</p>
                                        <select name="data[status]" id="status" class="tom-select {{ empty($item->ngaychothoadon) ? 'pointer-events-none bg-[#f5f5f5] rounded-[0.625rem]' : '' }} w-full uppercase"
                                            {{ empty($item->ngaychothoadon) ? 'readonly disabled' : '' }}>
                                            @foreach ($listStatus as $status)
                                                <option value="{{ $status['id'] }}" {{ $item->status == $status['id'] ? 'selected' : '' }}>
                                                    {{ $status['name'] }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                @endif
                                <div class="wrap-input-form wrap-block-step">
                                    <p>Hóa đơn tham chiếu:</p>
                                    <div class="wrap-input-form wrap-block-step relative">
                                        <input type="text" {{ request()->userLogin()->hasRole(CTV)? 'readonly disabled': '' }} name="data[sohoadon_thamchieu]" class="{{ request()->userLogin()->hasRole(CTV)? '!bg-[#F7F8FA]': '' }} w-full"
                                            value="{{ @$item->sohoadon_thamchieu }}">
                                        @if (!request()->userLogin()->hasRole(CTV))
                                            <div class="upload-photo">
                                                <span x-show="!file" class="cursor-pointer" @click="$refs.filephoto.click()">
                                                    <svg width="100%" height="100%" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path
                                                            d="M8.66699 2.66663H5.86699C4.74689 2.66663 4.18683 2.66663 3.75901 2.88461C3.38269 3.07636 3.07673 3.38232 2.88498 3.75865C2.66699 4.18647 2.66699 4.74652 2.66699 5.86663V10.1333C2.66699 11.2534 2.66699 11.8134 2.88498 12.2413C3.07673 12.6176 3.38269 12.9236 3.75901 13.1153C4.18683 13.3333 4.74689 13.3333 5.86699 13.3333H10.1337C11.2538 13.3333 11.8138 13.3333 12.2417 13.1153C12.618 12.9236 12.9239 12.6176 13.1157 12.2413C13.3337 11.8134 13.3337 11.2534 13.3337 10.1333V7.33329"
                                                            stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                                        <path
                                                            d="M2.66699 10.6667L5.52892 7.80475C5.78927 7.54441 6.21138 7.54441 6.47173 7.80475L8.66699 10M8.66699 10L10.5289 8.13808C10.7893 7.87775 11.2114 7.87775 11.4717 8.13808L13.3337 10M8.66699 10L10.167 11.5"
                                                            stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                                        <path d="M12.0003 5.33333V2M12.0003 2L10.667 3.33333M12.0003 2L13.3337 3.33333" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                                    </svg>
                                                </span>
                                                <span @click="removeFile()" class="cursor-pointer" x-show="file" x-cloak>
                                                    <i>x</i>
                                                    <svg width="100%" height="100%" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path
                                                            d="M2.25 21C2.05109 21 1.86032 20.921 1.71967 20.7803C1.57902 20.6397 1.5 20.4489 1.5 20.25V3.75C1.5 3.55109 1.57902 3.36032 1.71967 3.21967C1.86032 3.07902 2.05109 3 2.25 3H21.75C21.9489 3 22.1397 3.07902 22.2803 3.21967C22.421 3.36032 22.5 3.55109 22.5 3.75V20.25C22.5 20.4489 22.421 20.6397 22.2803 20.7803C22.1397 20.921 21.9489 21 21.75 21H2.25ZM9.645 15.645L8.0295 14.0295C7.88885 13.8889 7.69812 13.8099 7.49925 13.8099C7.30038 13.8099 7.10965 13.8889 6.969 14.0295L3 18.0015H21.2505L15.576 11.1915C15.5056 11.1068 15.4175 11.0387 15.3178 10.9919C15.2181 10.9452 15.1094 10.9209 14.9993 10.9209C14.8891 10.9209 14.7804 10.9452 14.6807 10.9919C14.581 11.0387 14.4929 11.1068 14.4225 11.1915L10.752 15.5955C10.6852 15.6756 10.6025 15.7409 10.5091 15.7872C10.4156 15.8335 10.3136 15.8599 10.2094 15.8645C10.1053 15.8692 10.0013 15.8521 9.90407 15.8143C9.80689 15.7765 9.71865 15.7188 9.645 15.645ZM6 9C6.0001 9.29557 6.05841 9.58823 6.17161 9.86127C6.28482 10.1343 6.45069 10.3824 6.65976 10.5913C6.86883 10.8002 7.11701 10.9659 7.39012 11.079C7.66323 11.192 7.95593 11.2501 8.2515 11.25C8.54707 11.2499 8.83973 11.1916 9.11277 11.0784C9.3858 10.9652 9.63387 10.7993 9.8428 10.5902C10.0517 10.3812 10.2174 10.133 10.3305 9.85988C10.4435 9.58677 10.5016 9.29407 10.5015 8.9985C10.5013 8.40156 10.264 7.82916 9.84174 7.4072C9.4195 6.98524 8.84694 6.7483 8.25 6.7485C7.65306 6.7487 7.08066 6.98602 6.6587 7.40826C6.23674 7.8305 5.9998 8.40306 6 9Z"
                                                            fill="#00B389" />
                                                    </svg>
                                                </span>
                                                <input type="file" name="photo" accept="image/*" class="hidden" x-ref="filephoto" @change="ChangeFile()">
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                <div class="wrap-input-form wrap-block-step">
                                    <p>Ghi chú cho Sale:</p>
                                    </p>
                                    <textarea name="data[ghichu]" {{ request()->userLogin()->hasRole(CTV)? 'readonly disabled': '' }} id="" cols="30" rows="5" class="{{ request()->userLogin()->hasRole(CTV)? '!bg-[#F7F8FA]': '' }} resize-none">{{ @$item->ghichu }}</textarea>
                                </div>
                                @if (!empty($item->ngaychothoadon))
                                    <ul class="ul-info-cap-nhat m-0 p-0">
                                        @if (!empty($item->ngaythanhtoan))
                                            <li>
                                                Thanh toán lúc
                                                {{ \Carbon\Carbon::parse($item->ngaythanhtoan)->format('H:i:s') }}
                                            </li>
                                            <li>
                                                Ngày
                                                {{ \Carbon\Carbon::parse($item->ngaythanhtoan)->format('d/m/Y') }}
                                            </li>
                                        @endif
                                        <li>
                                            Cập nhật bởi {{ $item->success->fullname }} @if (!empty($item->success->code))
                                                - Mã nhân viên: {{ $item->success->code }}
                                            @endif

                                        </li>
                                        <li>
                                            Lúc
                                            {{ \Carbon\Carbon::parse($item->ngaychothoadon)->format('H:i A -  d/m/Y') }}
                                        </li>

                                    </ul>
                                @endif
                            </div>
                        </div>
                        <div class="cong-no-info col-span-full">
                            <div class="box-item-detail p-[.8125rem]">
                                <div class="detail-box detail-box-action-btn">
                                    <div class="flex items-center justify-end gap-x-[0.313rem]">
                                        <a class="cus-btn btn-out" href="{{ url('congno.index') }}">Thoát</a>
                                        @if (!request()->userLogin()->hasRole(CTV))
                                            @if (empty($item->ngaychothoadon))
                                                <button type="button" @click="ChotCongNo()" class="cus-btn btn-out !bg-main-1 !border-main-1 hover:!bg-update hover:!border-update flex items-center justify-center gap-x-[0.4rem]">
                                                    <span class="inline-flex h-[1.25rem] w-[1.25rem]">
                                                        <svg width="100%" height="100%" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                            <path
                                                                d="M5.83301 8.35733C6.22586 8.33333 6.71017 8.33333 7.33301 8.33333H12.6663C13.2892 8.33333 13.7735 8.33333 14.1663 8.35733M5.83301 8.35733C5.34274 8.38725 4.99492 8.45458 4.69803 8.60583C4.22762 8.8455 3.84517 9.22792 3.60549 9.69833C3.33301 10.2332 3.33301 10.9332 3.33301 12.3333V13.5C3.33301 14.9002 3.33301 15.6002 3.60549 16.135C3.84517 16.6054 4.22762 16.9878 4.69803 17.2275C5.23281 17.5 5.93287 17.5 7.33301 17.5H12.6663C14.0665 17.5 14.7665 17.5 15.3013 17.2275C15.7718 16.9878 16.1542 16.6054 16.3938 16.135C16.6663 15.6002 16.6663 14.9002 16.6663 13.5V12.3333C16.6663 10.9332 16.6663 10.2332 16.3938 9.69833C16.1542 9.22792 15.7718 8.8455 15.3013 8.60583C15.0044 8.45458 14.6566 8.38725 14.1663 8.35733M5.83301 8.35733V6.66667C5.83301 4.36548 7.69849 2.5 9.99967 2.5C12.3008 2.5 14.1663 4.36548 14.1663 6.66667V8.35733"
                                                                stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                                        </svg>
                                                    </span>
                                                    Hoàn tất cập nhật
                                                </button>
                                            @endif

                                            @if ($item->id_success == request()->userLogin()->id || empty($item->ngaychothoadon))
                                                <button type="submit" class="cus-btn btn-out !bg-update !border-update hover:!bg-main-1 hover:!border-main-1">
                                                    Cập nhật
                                                </button>
                                            @endif
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
        <template x-teleport="body">
            @include('congno.modal.editprice')
        </template>
        <template x-teleport="body">
            <div class="modal fade" id="XoaDonHangModal" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered !max-w-[23.073vw]">
                    <div class="modal-content !rounded-[1.042vw]">
                        <div class="modal-header bg-alert !rounded-tl-[1.042vw] !rounded-tr-[1.042vw]">
                            <h5 class="modal-title flex items-center text-[1vw] font-bold !text-white" id="XoaDonHangModalLabel">
                                <span class="mr-[0.365vw] flex w-[1.042vw] items-center"><img src="@asset('assets/images/icon_alert.png')" alt=""></span>
                                Xác nhận xóa đơn hàng
                            </h5>
                        </div>
                        <div class="modal-body !p-[0.729vw]">
                            <div class="flex items-center justify-between">
                                <p class="mb-0 flex-1 text-[0.833vw]">Bạn xác nhận xóa
                                    đơn hàng này ra khỏi công nợ?</p>
                                <p class="mb-0 ml-[0.2vw] w-[3.281vw]"><img src="@asset('assets/images/icon_xacnhan.png')" alt="">
                                </p>
                            </div>
                        </div>
                        <div class="modal-footer flex items-center !px-[1.406vw]">
                            <button @click="UpdateXoaOrder()" type="button" class="bg-alert mr-[0.3vw] rounded-[0.521vw] text-white">Có
                                tôi xác nhận</button>
                            <a href="javascript:void(0)" class="text-[0.8vw] !text-blue-500 no-underline" data-bs-dismiss="modal">Hủy</a>
                        </div>
                    </div>
                </div>
            </div>
        </template>
    </div>
@endsection
@push('scripts')
    <script>
        const columns_table = [{
                data: 'stt'
            },
            {
                data: 'ngaytao'
            },
            {
                data: 'madonhang'
            },
            {
                data: 'dichvu'
            },
            {
                data: 'nuocden'
            },
            {
                data: 'trangthai'
            },
            {
                data: 'tongcuoc'
            }
        ];
        var tableConfig = {
            processing: false,
            serverSide: false,
            "ordering": false,
            "lengthChange": false,
            paging: false,
            searching: false,
            fixedColumns: {
                left: 0,
                right: 0
            },
            scrollCollapse: true,
            scrollX: true
        };

        function CongNoDetail() {
            return {
                file: false,
                table: null,
                modal: null,
                idRemoveOrder: null,
                initDataTable() {
                    const root = this;
                    tableConfig.language = {
                        url: BASE + 'assets/datatables/vi.json',
                    };
                    this.$nextTick(() => {
                        tableConfig.ajax = {
                            'url': '{{ url('api.congno', ['method' => 'load-detail-cong-no']) }}',
                            'type': 'POST',
                            'dataType': 'json',
                            'data': function(d) {
                                d.id_congno = '{{ $item->id }}';
                            },
                            beforeSend: function() {
                                holdonCustomOpen();
                            },
                            "dataSrc": function(json) {
                                const detail = json.detail;
                                root.$refs.dongia.innerText = detail.dongia;
                                root.$refs.ppxd.innerText = detail.ppxd;
                                root.$refs.phuphi.innerText = detail.phuphi;
                                root.$refs.tongvat.innerText = detail.tongvat;
                                root.$refs.tongcuoc.innerText = detail.tongcuoc;
                                return json.data;
                            },
                            complete: function() {
                                holdonClose();
                            }
                        };
                        tableConfig.columns = columns_table;
                        this.table = new DataTable(this.$refs.DataTable, tableConfig);
                        var detailRowsx = [];
                        this.table.on('click', 'tbody button.details-control', function() {
                            let tr = event.target.closest('tr');
                            let row = root.table.row(tr);
                            let idx = detailRowsx.indexOf(tr.id);
                            let detailsControl = tr.querySelector('button.details-control');
                            if (tr.classList.contains('details')) {
                                tr.classList.remove('details');
                                detailsControl.classList.add('rotate-180');
                                row.child.hide();
                                if (idx !== -1) {
                                    detailRowsx.splice(idx, 1);
                                }
                            } else {
                                tr.classList.add('details');
                                detailsControl.classList.remove('rotate-180');
                                row.child(root.format(row.data().dataview)).show();
                                if (idx === -1) {
                                    detailRowsx.push(tr.id);
                                }
                            }
                        });
                    });
                },
                async LamMoiCongNo(id) {
                    holdonCustomOpen();
                    try {
                        const response = await fetch(
                            "{{ url('api.congno', ['method' => 'lam-moi-cong-no']) }}", {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json'
                                },
                                body: JSON.stringify({
                                    id_cong_no: id,
                                }),
                            });
                        const result = await response.json();
                        if (result.status == 'error') {
                            ShowErrorMessage(result.message);
                        } else {
                            window.location.reload();
                        }
                    } catch (e) {
                        console.warn(e.message);
                        ShowErrorMessage();
                    } finally {
                        holdonClose();
                    }
                },
                format(content) {
                    return (
                        '<div class="mb-0 bg-[#F7F8FA]/50 flex items-center justify-between p-[.8125rem]">' +
                        content + '</div>'
                    );
                },
                async submitForm() {
                    const form = document.getElementById('detail-congno');
                    const formData = new FormData(form);
                    try {
                        holdonCustomOpen();
                        const response = await fetch(
                            "{{ url('api.congno', ['method' => 'update-detail-cong-no']) }}", {
                                method: 'POST',
                                body: formData,
                            });
                        const result = await response.json();
                        if (result.status == 'error') {
                            ShowErrorMessage(result.message);
                        } else {
                            ShowSuccessMessage('Cập nhật thành công', result.message);
                        }
                    } catch (e) {
                        console.warn(e.message);
                        ShowErrorMessage();
                    } finally {
                        holdonClose();
                    }
                },
                async ChotCongNo() {
                    const id_cong_no = '{{ $item->id }}';
                    try {
                        holdonCustomOpen();
                        const response = await fetch(
                            "{{ url('api.congno', ['method' => 'chot-cong-no']) }}", {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json'
                                },
                                body: JSON.stringify({
                                    id_cong_no: id_cong_no,
                                }),
                            });
                        const result = await response.json();
                        if (result.status == 'error') {
                            ShowErrorMessage(result.message);
                        } else {
                            ShowSuccessMessage('Chốt công nợ thành công', result.message);
                        }
                    } catch (e) {
                        ShowErrorMessage();
                    } finally {
                        holdonClose();
                    }
                },
                ChangeFile() {
                    const fileInput = this.$refs.filephoto;
                    const filePath = fileInput.value;
                    const allowedExtensions = /(\.jpg|\.jpeg|\.png|\.gif)$/i;
                    if (!allowedExtensions.exec(filePath)) {
                        fileInput.value = '';
                        this.file = false;
                        ShowErrorMessage("Vui lòng chọn file hình ảnh (jpg - jpeg - png)");
                        return false;
                    } else {
                        this.file = true;
                    }
                },
                removeFile() {
                    this.file = null;
                    this.$refs.filephoto.value = '';
                },
                async exportExcelDebit(id, madebit) {
                    holdonCustomOpen();
                    const name_file = 'DEBT_' + madebit;
                    try {
                        const blob = await this.$store.globalFunc.ExportExcel({
                            id: id,
                        }, 'xuat-cong-no-debit');
                        const url = window.URL.createObjectURL(blob);
                        const a = document.createElement('a');
                        a.href = url;
                        a.download = `${name_file}.xlsx`;
                        document.body.appendChild(a);
                        a.click();
                        a.remove();
                        window.URL.revokeObjectURL(url);
                    } catch (error) {
                        console.error('Error exporting debit:', error);
                        ShowErrorMessage();
                    } finally {
                        holdonClose();
                    }
                },
                async guiEmailDebit(id_cong_no) {
                    holdonCustomOpen();
                    try {
                        const data = await fetch('{{ url('api', ['method' => 'gui-email-debit']) }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json'
                            },
                            body: JSON.stringify({
                                id_cong_no: id_cong_no,
                            })
                        });
                        const response = await data.json();
                        if (response.status == 'error') {
                            ShowErrorMessage(response.message);
                        } else {
                            ToastifySuccess('Gửi email nhắc nợ thành công');
                        }
                    } catch (error) {
                        console.error('Error exporting debit:', error);
                        ShowErrorMessage();
                    } finally {
                        holdonClose();
                    }
                },
                async EditPriceOrder($id) {
                    holdonCustomOpen();
                    try {
                        const data = await fetch('{{ url('api.congno', ['method' => 'edit-price-cong-no']) }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json'
                            },
                            body: JSON.stringify({
                                id_order: $id,
                            })
                        });
                        const response = await data.json();
                        if (response.status == 'success') {
                            $('#ModalEditPriceContent').html(response.html);
                            this.$nextTick(() => {
                                this.modal = new bootstrap.Modal(document.getElementById('ModalEditPrice'), {
                                    keyboard: false
                                });
                                this.modal.show();
                            });
                        } else {
                            ShowErrorMessage(response.message);
                        }
                    } catch (error) {
                        console.error('Error exporting debit:', error);
                        ShowErrorMessage();
                    } finally {
                        holdonClose();
                    }
                },
                editPriceSuccess() {
                    this.modal.hide();
                    this.table.ajax.reload();
                },
                removeOrder(id) {
                    this.idRemoveOrder = id;
                    this.modal = new bootstrap.Modal(document.getElementById('XoaDonHangModal'), {
                        keyboard: false
                    });
                    this.modal.show();
                },
                async UpdateXoaOrder() {
                    const ref = this;
                    holdonCustomOpen();
                    try {
                        const data = await fetch('{{ url('api.congno', ['method' => 'remove-order']) }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json'
                            },
                            body: JSON.stringify({
                                id_order: ref.idRemoveOrder,
                                id: '{{ $item->id }}',
                            })
                        });
                        const response = await data.json();
                        if (response.status == 'success') {
                            this.modal.hide();
                            this.table.ajax.reload();
                        } else {
                            ShowErrorMessage(response.message);
                        }
                    } catch (error) {
                        console.error('Error exporting debit:', error);
                        ShowErrorMessage();
                    } finally {
                        holdonClose();
                        this.modal.hide();
                        this.table.ajax.reload();
                    }
                }
            }
        }
    </script>
@endpush
