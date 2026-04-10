@extends('layout')
@section('content')
    @php
        #Lock Sale cập nhật
        $lockUpdate = false;
        if (
            request()
                ->userLogin()
                ->hasRole(SALE) &&
            ($item->lock_order == 1 || !in_array($item->bill_status, [MOI_TAO, DA_XAC_NHAN, DA_NHAN_HANG, DUYET_XUAT_HANG]))
        ) {
            $lockUpdate = true;
        }
        if (
            request()
                ->userLogin()
                ->hasRole(CTV) &&
            ($item->lock_order == 1 || !in_array($item->bill_status, [MOI_TAO, DA_XAC_NHAN]))
        ) {
            $lockUpdate = true;
        }
        if (
            request()
                ->userLogin()
                ->hasRole(OPS) &&
            ($item->lock_order == 1 || !in_array($item->bill_status, [MOI_TAO, DA_XAC_NHAN]))
        ) {
            $lockUpdate = true;
        }
    @endphp
    <div class="wraper-create-order w-full" x-data="{ openDetail: false }">
        @include('vieworder.component.header', ['item' => $item])
        <div class="body-detail grid grid-cols-3">
            <div class="detail-box" :class="{ 'flex items-center': openDetail }">
                @include('vieworder.component.thongtinnguoigui', [
                    'item' => $item,
                    'lockUpdate' => $lockUpdate,
                ])
            </div>
            <div class="detail-box" :class="{ 'flex items-center': openDetail }">
                @include('vieworder.component.dichvu', [
                    'item' => $item,
                    'lockUpdate' => $lockUpdate,
                    'dichvudikem' => $dichvudikem,
                    'listCS' => $listCS,
                ])
            </div>
            <div class="detail-box">
                @if (request()->userLogin()->hasAnyRole([ADMIN, CS, KETOAN, MANAGER, SALE]))
                    @include('vieworder.component.thongtindoitac', ['item' => $item])
                @else
                    @include('vieworder.component.ghichu', [
                        'item' => $item,
                        'lockUpdate' => $lockUpdate,
                    ])
                @endif
            </div>
            <div class="col-span-2 space-y-[0.625rem]">
                @include('vieworder.component.cannang', [
                    'item' => $item,
                    'lockUpdate' => $lockUpdate,
                    'loaichiho' => $loaichiho,
                ])
                @if (request()->userLogin()->hasAnyRole([ADMIN, CS, MANAGER]))
                    @include('vieworder.component.cannangnhacungung', [
                        'item' => $item,
                        'lockUpdate' => $lockUpdate,
                    ])
                @endif
                @if (request()->userLogin()->hasAnyRole([ADMIN, KETOAN, MANAGER]) && $item->tongcuocvon > 0)
                    @include('vieworder.component.loinhuan', [
                        'item' => $item,
                        'lockUpdate' => $lockUpdate,
                    ])
                @endif
            </div>
            <div class="space-y-[0.625rem]">
                <div class="detail-box">
                    <div class="title-box-detail flex items-center justify-between">
                        <h3>Trạng thái đơn hàng</h3>
                        @if (request()->userLogin()->hasAnyRole([ADMIN, CS, MANAGER]))
                            <a href="{{ url('order.tracking', ['id' => $item->id]) }}">
                                <button type="button">
                                    <svg width="100%" height="100%" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path opacity="0.1" d="M1 11C1 2.765 2.765 1 11 1C19.235 1 21 2.765 21 11C21 19.235 19.235 21 11 21C2.765 21 1 19.235 1 11Z" class="fill-main-1" />
                                        <path d="M1 11C1 2.765 2.765 1 11 1C19.235 1 21 2.765 21 11C21 19.235 19.235 21 11 21C2.765 21 1 19.235 1 11Z" class="stroke-main-1" stroke-width="2" />
                                        <path
                                            d="M14.6436 8.18345L9.35497 13.4728C8.8827 13.9495 7.47033 14.1678 7.14954 13.8515C6.82875 13.5351 7.05598 12.1226 7.52825 11.6458L12.8168 6.35649C13.061 6.12389 13.3865 5.99599 13.7237 6.0001C14.0609 6.00421 14.3831 6.14001 14.6216 6.3785C14.86 6.61698 14.9958 6.93926 14.9999 7.2765C15.004 7.61374 14.8761 7.93922 14.6436 8.18345Z"
                                            class="stroke-main-1" stroke-linecap="round" stroke-linejoin="round" />
                                        <path d="M7 16H13.6667" class="stroke-main-1" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </button>
                            </a>
                        @endif
                    </div>
                    <div class="body-trangthai">
                        @if (!request()->userLogin()->hasAnyRole([OPS]))
                            <div class="header-body-trangthai flex items-end justify-between">
                                <div class="xxl:gap-x-vw-[14] flex items-center gap-x-[14px]">
                                    <span class="xxl:w-vw-[50] xxl:h-vw-[50] xxl:rounded-vw-[10] inline-flex h-[50px] w-[50px] rounded-[10px]">
                                        <svg width="100%" height="100%" viewBox="0 0 50 50" fill="none" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                                            <rect width="50" height="50" rx="10" fill="#A2F0DD" />
                                            <rect x="9" y="9" width="32" height="32" fill="url(#pattern0_3130_37605)" />
                                            <defs>
                                                <pattern id="pattern0_3130_37605" patternContentUnits="objectBoundingBox" width="1" height="1">
                                                    <use xlink:href="#image0_3130_37605" transform="scale(0.00195312)" />
                                                </pattern>
                                                <image id="image0_3130_37605" width="512" height="512" preserveAspectRatio="none"
                                                    xlink:href="data:image/png;base64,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" />
                                            </defs>
                                        </svg>
                                    </span>
                                    <div>
                                        <p class="xxl:text-vw-[14] !mb-[0.2rem] text-[14px] font-bold uppercase leading-[1.25rem]">
                                            {{ $item->history->first()->trangthai }}</p>
                                        <p class="xxl:text-vw-[14] mb-0 text-[14px] font-normal leading-[1.25rem]">
                                            {{ $item->history->first()->diadiem }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        @endif
                        @if (!request()->userLogin()->hasAnyRole([CTV, OPS]))
                            <div class="body-phanquyen body-cannang mt-[1.25rem]">
                                @include('vieworder.component.orderaction', ['item' => $item])
                            </div>
                        @endif
                        @if (!request()->userLogin()->hasAnyRole([OPS]))
                            <div class="body-phanquyen body-cannang mt-[1.25rem]">
                                @include('vieworder.component.paymentstatus', ['item' => $item])
                            </div>
                        @endif
                    </div>
                </div>
                <div class="detail-box">
                    <div class="body-phanquyen body-cannang">
                        @include('vieworder.component.kiemhang', ['item' => $item])
                    </div>
                </div>
                <div class="detail-box detail-box-action-btn">
                    @if (request()->userLogin()->hasRole(KETOAN) && empty($item->tongcuocvon))
                        <p class="text-note-order !mb-[0.313rem] text-right text-[1rem] font-bold text-[var(--color)]" style="--color:#7C7C7C">
                            Đơn hàng này chưa nhập giá vốn</p>
                    @else
                        @include('vieworder.component.notyf', ['item' => $item])
                    @endif
                    <div class="flex items-center justify-end gap-x-[0.313rem]">
                        <a class="cus-btn btn-out" href="{{ url('manager') }}">Thoát</a>
                        @if (request()->userLogin()->hasRole(SALE) && $item->packages_thucte->isNotEmpty())
                            <a class="cus-btn btn-out flex items-center gap-x-[.625rem] !border-[#FFF100] !bg-[#FFF100] !text-black" href="{{ url('order.payment', ['id' => $item->id]) }}">
                                <span class="inline-flex w-[1.5rem] items-center justify-center">
                                    <svg width="100%" height="100%" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M10 19H6.2C5.0799 19 4.51984 19 4.09202 18.782C3.71569 18.5903 3.40973 18.2843 3.21799 17.908C3 17.4802 3 16.9201 3 15.8V8.2C3 7.07989 3 6.51984 3.21799 6.09202C3.40973 5.71569 3.71569 5.40973 4.09202 5.21799C4.51984 5 5.0799 5 6.2 5H17.8C18.9201 5 19.4802 5 19.908 5.21799C20.2843 5.40973 20.5903 5.71569 20.782 6.09202C21 6.51984 21 7.0799 21 8.2V8.5M9 9.5V8.5M9 9.5H11.0001M9 9.5C7.88279 9.49998 7.00244 9.62616 7.0001 10.8325C6.99834 11.7328 7.00009 12 9.00009 12C11.0001 12 11.0001 12.2055 11.0001 13.1667C11.0001 13.889 11 14.5 9 14.5M9 14.5V15.5M9 14.5H7.0001M14 10H17M14 20L16.025 19.595C16.2015 19.5597 16.2898 19.542 16.3721 19.5097C16.4452 19.4811 16.5147 19.4439 16.579 19.399C16.6516 19.3484 16.7152 19.2848 16.8426 19.1574L21 15C21.5523 14.4477 21.5523 13.5523 21 13C20.4477 12.4477 19.5523 12.4477 19 13L14.8426 17.1574C14.7152 17.2848 14.6516 17.3484 14.601 17.421C14.5561 17.4853 14.5189 17.5548 14.4903 17.6279C14.458 17.7102 14.4403 17.7985 14.405 17.975L14 20Z"
                                            stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </span>
                                Nhập trị giá đơn
                            </a>
                        @endif
                        @if (request()->userLogin()->hasAnyRole([CS, ADMIN]) &&
                                $item->packages_thucte->isNotEmpty() &&
                                in_array($item->bill_status, [DA_NHAN_HANG]))
                            <button type="button" x-data @click="$store.globalFunc.ChangeStatusBill({{ $item->id }},{{ DANG_PHAT_HANG }})"
                                class="cus-btn btn-out flex items-center gap-x-[.625rem] !border-[#FCAC00] !bg-[#FCAC00] !text-white">
                                <span class="inline-flex w-[1.5rem] items-center justify-center">
                                    <svg width="100%" height="100%" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M5.8335 8.35733C6.22635 8.33333 6.71065 8.33333 7.3335 8.33333H12.6668C13.2897 8.33333 13.774 8.33333 14.1668 8.35733M5.8335 8.35733C5.34323 8.38725 4.9954 8.45458 4.69852 8.60583C4.22811 8.8455 3.84566 9.22792 3.60598 9.69833C3.3335 10.2332 3.3335 10.9332 3.3335 12.3333V13.5C3.3335 14.9002 3.3335 15.6002 3.60598 16.135C3.84566 16.6054 4.22811 16.9878 4.69852 17.2275C5.2333 17.5 5.93336 17.5 7.3335 17.5H12.6668C14.067 17.5 14.767 17.5 15.3018 17.2275C15.7722 16.9878 16.1547 16.6054 16.3943 16.135C16.6668 15.6002 16.6668 14.9002 16.6668 13.5V12.3333C16.6668 10.9332 16.6668 10.2332 16.3943 9.69833C16.1547 9.22792 15.7722 8.8455 15.3018 8.60583C15.0049 8.45458 14.6571 8.38725 14.1668 8.35733M5.8335 8.35733V6.66667C5.8335 4.36548 7.69898 2.5 10.0002 2.5C12.3013 2.5 14.1668 4.36548 14.1668 6.66667V8.35733"
                                            stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>

                                </span>
                                Xuất hàng
                            </button>
                        @endif
                        @if (request()->userLogin()->hasAnyRole([OPS, ADMIN]) && in_array($item->bill_status, [MOI_TAO, DA_XAC_NHAN]) && $item->packages_thucte->isNotEmpty())
                            <button type="button" x-data @click="$store.globalFunc.ChangeStatusBill({{ $item->id }},{{ DA_NHAN_HANG }})"
                                class="cus-btn btn-out flex items-center gap-x-[.625rem] !border-[#008C25] !bg-[#008C25] !text-white">
                                <span class="inline-flex w-[1.5rem] items-center justify-center">
                                    <svg width="100%" height="100%" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M5.83325 8.35733C6.2261 8.33333 6.71041 8.33333 7.33325 8.33333H12.6666C13.2894 8.33333 13.7738 8.33333 14.1666 8.35733M5.83325 8.35733C5.34299 8.38725 4.99516 8.45458 4.69828 8.60583C4.22787 8.8455 3.84542 9.22792 3.60574 9.69833C3.33325 10.2332 3.33325 10.9332 3.33325 12.3333V13.5C3.33325 14.9002 3.33325 15.6002 3.60574 16.135C3.84542 16.6054 4.22787 16.9878 4.69828 17.2275C5.23305 17.5 5.93312 17.5 7.33325 17.5H12.6666C14.0668 17.5 14.7668 17.5 15.3016 17.2275C15.772 16.9878 16.1544 16.6054 16.3941 16.135C16.6666 15.6002 16.6666 14.9002 16.6666 13.5V12.3333C16.6666 10.9332 16.6666 10.2332 16.3941 9.69833C16.1544 9.22792 15.772 8.8455 15.3016 8.60583C15.0047 8.45458 14.6568 8.38725 14.1666 8.35733M5.83325 8.35733V6.66667C5.83325 4.36548 7.69874 2.5 9.99992 2.5C12.3011 2.5 14.1666 4.36548 14.1666 6.66667V8.35733"
                                            stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </span>
                                Nhận hàng
                            </button>
                        @endif
                        @if (request()->userLogin()->hasRole(CTV) && in_array($item->bill_status, [MOI_TAO]))
                            <button type="button" x-data @click="$store.globalFunc.ChangeStatusBill({{ $item->id }},{{ HUY }})"
                                class="cus-btn btn-out !border-main-3 !bg-main-3 flex items-center gap-x-[.625rem] !text-white">
                                <span class="inline-flex w-[1.5rem] items-center justify-center">
                                    <svg width="100%" height="100%" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M5.83325 8.35733C6.2261 8.33333 6.71041 8.33333 7.33325 8.33333H12.6666C13.2894 8.33333 13.7738 8.33333 14.1666 8.35733M5.83325 8.35733C5.34299 8.38725 4.99516 8.45458 4.69828 8.60583C4.22787 8.8455 3.84542 9.22792 3.60574 9.69833C3.33325 10.2332 3.33325 10.9332 3.33325 12.3333V13.5C3.33325 14.9002 3.33325 15.6002 3.60574 16.135C3.84542 16.6054 4.22787 16.9878 4.69828 17.2275C5.23305 17.5 5.93312 17.5 7.33325 17.5H12.6666C14.0668 17.5 14.7668 17.5 15.3016 17.2275C15.772 16.9878 16.1544 16.6054 16.3941 16.135C16.6666 15.6002 16.6666 14.9002 16.6666 13.5V12.3333C16.6666 10.9332 16.6666 10.2332 16.3941 9.69833C16.1544 9.22792 15.772 8.8455 15.3016 8.60583C15.0047 8.45458 14.6568 8.38725 14.1666 8.35733M5.83325 8.35733V6.66667C5.83325 4.36548 7.69874 2.5 9.99992 2.5C12.3011 2.5 14.1666 4.36548 14.1666 6.66667V8.35733"
                                            stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </span>
                                Hủy đơn hàng
                            </button>
                        @endif
                        @if (request()->userLogin()->hasAnyRole([ADMIN, MANAGER, KETOAN]) && !in_array($item->bill_status, [MOI_TAO, DA_XAC_NHAN]))
                            <a class="cus-btn btn-out !border-main-1 !bg-main-1 hover:!border-update hover:!bg-update" href="{{ url('order.payment', ['id' => $item->id]) }}">Cập nhật giá đơn hàng</a>
                        @endif
                        @if (request()->userLogin()->hasAnyRole([CS, SALE]))
                            <a class="cus-btn btn-out !border-[#39A9D5] !bg-[#39A9D5]" href="{{ url('order.create') }}">Tạo đơn mới</a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
