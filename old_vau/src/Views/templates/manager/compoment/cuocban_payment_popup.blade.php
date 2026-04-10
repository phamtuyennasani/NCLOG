<div class="title-payment flex items-center justify-between">
    <h6>Chi phí đơn hàng</h6>
    <button type="button" data-bs-toggle="modal" data-bs-target="#PaymentModal">
        <svg xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none" width="100%" height="100%" viewBox="0 0 24 24"
            fill="none">
            <path
                d="M20.7457 3.32854C20.3552 2.93801 19.722 2.93801 19.3315 3.32854L12.0371 10.6229L4.74275 3.32854C4.35223 2.93801 3.71906 2.93801 3.32854 3.32854C2.93801 3.71906 2.93801 4.35223 3.32854 4.74275L10.6229 12.0371L3.32856 19.3314C2.93803 19.722 2.93803 20.3551 3.32856 20.7457C3.71908 21.1362 4.35225 21.1362 4.74277 20.7457L12.0371 13.4513L19.3315 20.7457C19.722 21.1362 20.3552 21.1362 20.7457 20.7457C21.1362 20.3551 21.1362 19.722 20.7457 19.3315L13.4513 12.0371L20.7457 4.74275C21.1362 4.35223 21.1362 3.71906 20.7457 3.32854Z"
                fill="black" />
        </svg>
    </button>
</div>
<div class="block-payment-modal">
    <ul class="m-0 space-y-[1.1rem] p-0">
        <li class="flex items-center justify-between">
            <p>Trạng thái công nợ</p>
            <p class="popup_trangthai">
                <span
                    class="xxl:px-vw-[6] xxl:py-vw-[2] xxl:text-vw-[12] inline-flex px-[6px] py-[2px] text-[12px] font-medium leading-[1.125rem]"
                    style="--color:#{{ $item->payment_khachhang?->options2['color'] }};--bg:{{ \Func::hexToRgba($item->payment_khachhang?->options2['color'], 0.2) }}">
                    {{ $item->payment_khachhang?->name ?? '' }}
                </span>
            </p>
        </li>
        <li class="flex items-center justify-between">
            <p>Ngày tạo công nợ</p>
            <p class="!font-bold">
                {{ !empty($item->cuocbanall['ngaytaocongno']) ? $item->cuocbanall['ngaytaocongno'] : '-' }}
            </p>
        </li>
        <li class="flex items-center justify-between">
            <p>Mã công nợ</p>
            <p class="text-[#C40C0C]">
                {{ !empty($item->cuocbanall['ma_debit']) ? $item->cuocbanall['ma_debit'] : '-' }}
            </p>
        </li>
        <li class="flex items-center justify-between">
            <p>Hạn thanh toán</p>
            <p>{{ !empty($item->cuocbanall['hanthanhtoan']) ? $item->cuocbanall['hanthanhtoan'] : '-' }}</p>
        </li>
        <li class="flex items-center justify-between">
            <p>Ảnh thanh toán</p>
            <p>
                @if (!empty($item->hoadon_khachhang))
                    <a class="inline-block w-[1.125rem]" href="{{ assets_photo('order', '', $item->hoadon_khachhang) }}"
                        class="" data-fancybox="gallery">
                        <svg width="100%" height="100%" preserveAspectRatio="none" viewBox="0 0 16 16" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M1.5 14C1.36739 14 1.24021 13.9473 1.14645 13.8536C1.05268 13.7598 1 13.6326 1 13.5V2.5C1 2.36739 1.05268 2.24021 1.14645 2.14645C1.24021 2.05268 1.36739 2 1.5 2H14.5C14.6326 2 14.7598 2.05268 14.8536 2.14645C14.9473 2.24021 15 2.36739 15 2.5V13.5C15 13.6326 14.9473 13.7598 14.8536 13.8536C14.7598 13.9473 14.6326 14 14.5 14H1.5ZM6.43 10.43L5.353 9.353C5.25924 9.25926 5.13208 9.20661 4.9995 9.20661C4.86692 9.20661 4.73976 9.25926 4.646 9.353L2 12.001H14.167L10.384 7.461C10.3371 7.40455 10.2783 7.35913 10.2119 7.32796C10.1454 7.29679 10.0729 7.28062 9.9995 7.28062C9.9261 7.28062 9.8536 7.29679 9.78715 7.32796C9.72069 7.35913 9.66192 7.40455 9.615 7.461L7.168 10.397C7.12349 10.4504 7.06833 10.4939 7.00605 10.5248C6.94377 10.5557 6.87573 10.5732 6.80628 10.5763C6.73683 10.5794 6.6675 10.568 6.60271 10.5428C6.53792 10.5176 6.4791 10.4792 6.43 10.43ZM4 6C4.00007 6.19705 4.03894 6.39215 4.11441 6.57418C4.18988 6.7562 4.30046 6.92158 4.43984 7.06087C4.57922 7.20016 4.74467 7.31063 4.92675 7.38597C5.10882 7.46132 5.30395 7.50007 5.501 7.5C5.69805 7.49993 5.89315 7.46106 6.07518 7.38559C6.2572 7.31012 6.42258 7.19954 6.56187 7.06016C6.70116 6.92078 6.81163 6.75533 6.88697 6.57325C6.96232 6.39118 7.00107 6.19605 7.001 5.999C7.00087 5.60104 6.84265 5.21944 6.56116 4.93813C6.27967 4.65683 5.89796 4.49887 5.5 4.499C5.10204 4.49913 4.72044 4.65735 4.43913 4.93884C4.15783 5.22033 3.99987 5.60204 4 6Z"
                                fill="#C40C0C" />
                        </svg>
                    </a>
                @else
                    -
                @endif
            </p>
        </li>
    </ul>
</div>
<hr>
<div class="block-payment-modal space-y-[1.1rem]">
    <h6 class="!mb-[1.1rem]">Chi tiết chi phí:</h6>
    <ul class="m-0 space-y-[1.25rem] p-0">
        <li class="flex items-center justify-between">
            <p>Tổng cân nặng tính phí:</p>
            <p class="text-[#8C8C8C]">{{ $item->cannangc }} KG</p>
        </li>
        <li>
            <ul class="space-y-[1.25rem]">
                <li class="flex items-center justify-between">
                    <p>Cước bán:</p>
                    <p class="text-[#8C8C8C]">
                        {{ !empty($item->cuocbanall['cuoc_ban']) ? number_format($item->cuocbanall['cuoc_ban'], 0, ',', '.') . ' VND' : '-' }}
                    </p>
                </li>
                <li class="flex items-center justify-between">
                    <p>Chi phí phát sinh:</p>
                    <p class="text-[#8C8C8C]">
                        {{ !empty($item->phuphicuocban) ? number_format($item->phuphicuocban, 0, ',', '.') . ' VND' : '-' }}
                    </p>
                </li>
                <li class="flex items-center justify-between">
                    <p>Tổng VAT:</p>
                    <p class="text-[#8C8C8C]">
                        {{ !empty($item->cuocbanall['tong_vat']) ? number_format($item->cuocbanall['tong_vat'], 0, ',', '.') . ' VND' : '-' }}
                    </p>
                </li>
            </ul>
        </li>
        <li class="flex items-center justify-between">
            <p>Tổng cước (Bao gồm VAT):</p>
            <p class="text-[#C40C0C]">
                {{ !empty($item->cuocbanall['tong_chi_phi']) ? number_format($item->cuocbanall['tong_chi_phi'], 0, ',', '.') . ' VND' : '-' }}
            </p>
        </li>
    </ul>
</div>
@if (
    !request()->userLogin()->hasRole(CTV) &&
        !empty($item->cuocbanall['ma_debit']) &&
        $item->sale_success == 1)
    <hr>
    <div class="group-modals-button !space-y-[.9375rem]">
        <button type="button" class="group mb-[.9375rem] text-[#c40c0c] active:bg-[#c40c0c] active:text-white"
            @click="exportDebitCaNhan({{ $item->id }}, {{ $item->id_ctv }},'{{ !empty(@$item->ctv->fullname) ? $item->ctv->fullname : $item->info_sender['company'] }}')">
            <span>
                <svg xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none" width="100%" height="100%"
                    viewBox="0 0 24 24" fill="none">
                    <path
                        d="M18 6.00004V6.75004H18.75V6.00004H18ZM5.07107 6.75004H18V5.25004H5.07107V6.75004ZM18.75 6.00004V4.30606H17.25V6.00004H18.75ZM15.6111 1.5837L4.81353 3.12621L5.02566 4.61113L15.8232 3.06862L15.6111 1.5837ZM4.81353 3.12621C3.91638 3.25437 3.25 4.02272 3.25 4.92897H4.75C4.75 4.76919 4.86749 4.63373 5.02566 4.61113L4.81353 3.12621ZM18.75 4.30606C18.75 2.63255 17.2678 1.34703 15.6111 1.5837L15.8232 3.06862C16.5763 2.96105 17.25 3.54537 17.25 4.30606H18.75ZM5.07107 5.25004C4.89375 5.25004 4.75 5.10629 4.75 4.92897H3.25C3.25 5.93472 4.06532 6.75004 5.07107 6.75004V5.25004Z"
                        fill="#C40C0C" />
                    <path d="M8 12H16" class="stroke-[#C40C0C] group-active:stroke-white" stroke-width="1.5"
                        stroke-linecap="round" />
                    <path d="M8 15.5H13.5" class="stroke-[#C40C0C] group-active:stroke-white" stroke-width="1.5"
                        stroke-linecap="round" />
                    <path
                        d="M4 6V19C4 20.6569 5.34315 22 7 22H17C18.6569 22 20 20.6569 20 19V14M4 6V5M4 6H17C18.6569 6 20 7.34315 20 9V10"
                        class="stroke-[#C40C0C] group-active:stroke-white" stroke-width="1.5" stroke-linecap="round" />
                </svg>
            </span>
            Xuất file excel debit
        </button>
        @if ($item->payment_status != DA_THANH_TOAN)
            <button type="button" class="group text-[#c40c0c] active:bg-[#c40c0c] active:text-white"
                @click="guiEmailDebit({{ $item->id }})">
                <span>
                    <svg xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none" width="100%" height="100%"
                        viewBox="0 0 24 24" fill="none">
                        <path d="M20 12V6H12H4V12V18H12" class="stroke-[#C40C0C] group-active:stroke-white"
                            stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                        <path d="M19.9997 16H14.3997" class="stroke-[#C40C0C] group-active:stroke-white"
                            stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                        <path d="M18 14L20 16L18 18" class="stroke-[#C40C0C] group-active:stroke-white"
                            stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                        <path d="M4 6L12 12L20 6" class="stroke-[#C40C0C] group-active:stroke-white" stroke-width="1.5"
                            stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </span>
                Gửi mail nhắc ghi nợ
            </button>
        @endif
    </div>
@endif
