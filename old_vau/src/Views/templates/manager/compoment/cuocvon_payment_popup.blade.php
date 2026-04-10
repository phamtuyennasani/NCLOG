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
            <p>Trạng thái thanh toán:</p>
            <p class="popup_trangthai">
                <span
                    class="xxl:px-vw-[6] xxl:py-vw-[2] xxl:text-vw-[12] inline-flex px-[6px] py-[2px] text-[12px] font-medium leading-[1.125rem]"
                    style="--color:{{ $item->payment_ncc?->options2['color'] }};--bg:{{ \Func::hexToRgba($item->payment_ncc?->options2['color'], 0.2) }}">
                    {{ $item->payment_ncc?->name ?? '' }}
                </span>
            </p>
        </li>
        <li class="flex items-center justify-between">
            <p>Ngày thanh toán:</p>
            <p class="!font-bold">
                @if ($item->payment_status_ncc == DA_THANH_TOAN_NCC && !empty($item->payment_ncc_ngaythanhtoan))
                    {{ \Carbon\Carbon::parse($item->payment_ncc_ngaythanhtoan)->format('d/m/Y') }}
                @else
                    -
                @endif
            </p>
        </li>
        <li class="flex items-center justify-between">
            <p>Ảnh thanh toán</p>
            <p>
                @if (!empty($item->photo_payment_ncc))
                    <a class="inline-block w-[1.125rem]" href="{{ assets_photo('file', '', $item->photo_payment_ncc) }}"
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
            <p>Re-weight nhà cung ứng:</p>
            <p class="text-[#8C8C8C]">{{ !empty($item->re_weight) ? $item->re_weight . ' KG' : '-' }} </p>
        </li>
        <li>
            <ul class="space-y-[1.25rem]">
                <li class="flex items-center justify-between">
                    <p>Cước vốn:</p>
                    <p class="text-[#8C8C8C]">
                        {{ !empty($item->cuocvonall['cuoc_von']) ? number_format($item->cuocvonall['cuoc_von'], 0, ',', '.') . ' VND' : '-' }}
                    </p>
                </li>
                <li class="flex items-center justify-between">
                    <p>Chi phí khác:</p>
                    <p class="text-[#8C8C8C]">
                        {{ !empty($item->phuphicuocvon) ? number_format($item->phuphicuocvon, 0, ',', '.') . ' VND' : '-' }}
                    </p>
                </li>
                <li class="flex items-center justify-between">
                    <p>Tổng VAT:</p>
                    <p class="text-[#8C8C8C]">
                        {{ !empty($item->cuocvonall['tong_vat']) ? number_format($item->cuocvonall['tong_vat'], 0, ',', '.') . ' VND' : '-' }}
                    </p>
                </li>
            </ul>
        </li>
        <li class="flex items-center justify-between">
            <p>Tổng cước vốn:</p>
            <p class="text-[#C40C0C]">
                {{ !empty($item->cuocvonall['tong_chi_phi']) ? number_format($item->cuocvonall['tong_chi_phi'], 0, ',', '.') . ' VND' : '-' }}
            </p>
        </li>
    </ul>
</div>
