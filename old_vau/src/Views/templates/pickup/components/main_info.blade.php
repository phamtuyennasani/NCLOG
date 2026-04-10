@php
    $color = '#' . ($item?->status?->options2['color'] ?? '7C7C7C');
@endphp
<div class="box-item-shipper mb-[15px] border-b-[1px] border-dashed pb-[15px]" x-data="{ open: false }">
    <div class="header-box flex items-start justify-between">
        <div class="stt flex h-[50px] w-[50px] flex-[0_0_50px] items-center justify-center rounded-full border-[2px] border-solid border-[var(--color)] text-[16px] font-bold text-[var(--color)]" style="--color:{{ $color }}">
            <span>{{ $stt }}</span>
        </div>
        <div class="info-box flex-1 px-[15px]">
            <p class="title-company !mb-[8px] line-clamp-1 text-[14px] font-bold">{{ $item->info_khachhang['company'] }}</p>
            <p class="mb-0 flex items-start gap-x-[5px]">
                <span class="mt-[2px] inline-block">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                        <g clip-path="url(#clip0_3560_30625)">
                            <path fill-rule="evenodd" clip-rule="evenodd"
                                d="M12 5H4C3.7235 5 3.5 4.7765 3.5 4.5C3.5 4.224 3.7235 4 4 4H12C12.2765 4 12.5 4.224 12.5 4.5C12.5 4.7765 12.2765 5 12 5ZM12 8H4C3.7235 8 3.5 7.7765 3.5 7.5C3.5 7.224 3.7235 7 4 7H12C12.2765 7 12.5 7.224 12.5 7.5C12.5 7.7765 12.2765 8 12 8ZM12 11H4C3.7235 11 3.5 10.7765 3.5 10.5C3.5 10.224 3.7235 10 4 10H12C12.2765 10 12.5 10.224 12.5 10.5C12.5 10.7765 12.2765 11 12 11ZM14 0H2C0.903 0 0 0.9845 0 2.0825V14.0115C0 15.11 0.8895 16 1.987 16H13.9085C15.006 16 16 15.098 16 14V2C16 0.902 15.097 0 14 0Z"
                                fill="#00B389" />
                        </g>
                        <defs>
                            <clipPath id="clip0_3560_30625">
                                <rect width="16" height="16" fill="white" />
                            </clipPath>
                        </defs>
                    </svg>
                </span>
                <span class="block whitespace-normal text-[14px] font-medium text-[#00B389]">{{ $item->info_khachhang['fullname'] }} - {{ $item->info_khachhang['phone'] }} - {{$item?->chinhanhnhanhang?->namevi}},{{ $item->city->namevi }} - {{ $item->phuongtien->namevi }}</span>
            </p>
        </div>
        <div class="w-[24px]">
            <button @click="open = !open" class="flex h-[24px] w-[24px] items-center justify-center !rounded-full bg-[var(--color)]" style="--color:{{ $color }}">
                <svg x-cloak x-show="!open" xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14" class="fill-[var(--color)]">
                    <path d="M1 7H13M7 1V13" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
                <svg x-cloak x-show="open" xmlns="http://www.w3.org/2000/svg" width="14" height="2" viewBox="0 0 14 2" class="fill-[var(--color)]">
                    <path d="M1 1H13" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </button>
        </div>
    </div>
    <div x-cloak x-show="open">
        <hr class="!my-[15px] !border-b-[1px] !border-dashed !bg-transparent !opacity-100">
        <div class="show-detail-box rounded-[5px] bg-[#F7F8FA] p-[5px]">
            <div class="detail_box space-y-[10px]">
                
                <div class="diachi flex items-start justify-start gap-x-[3px]">
                    <p class="mb-0 flex items-center gap-x-[6px] font-semibold leading-[20px]">
                        <span class="w-[16px]">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                                <g clip-path="url(#clip0_3560_30175)">
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                        d="M8 4.5C7.1715 4.5 6.5 5.1715 6.5 6C6.5 6.8285 7.1715 7.5 8 7.5C8.8285 7.5 9.5 6.8285 9.5 6C9.5 5.1715 8.8285 4.5 8 4.5ZM8 8.5C6.6195 8.5 5.5 7.381 5.5 6C5.5 4.619 6.6195 3.5 8 3.5C9.3805 3.5 10.5 4.619 10.5 6C10.5 7.381 9.3805 8.5 8 8.5ZM8 0C4.6865 0 2 2.6865 2 6C2 8.509 7.0025 16.0055 8 16C8.982 16.0055 14 8.475 14 6C14 2.6865 11.3135 0 8 0Z"
                                        fill="black" />
                                </g>
                                <defs>
                                    <clipPath id="clip0_3560_30175">
                                        <rect width="16" height="16" fill="white" />
                                    </clipPath>
                                </defs>
                            </svg>
                        </span>
                        Địa chỉ:
                    </p>
                    <p class="mb-0 whitespace-normal leading-[20px]">
                        {{ $item->info_khachhang['address'] }}
                    </p>
                </div>
                <div class="diachi flex items-center justify-between gap-x-[10px]">
                    <div class="flex items-center gap-x-[6px]">
                        <span>
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                                <path
                                    d="M7.35247 1.69319C7.75513 1.46946 8.2448 1.46946 8.64753 1.69318L13.6571 4.47628C13.8687 4.59386 14 4.81694 14 5.05905V10.5489C14 11.0331 13.7375 11.4793 13.3142 11.7144L8.64753 14.307C8.2448 14.5308 7.75513 14.5308 7.35247 14.307L2.68581 11.7144C2.26252 11.4793 2 11.0331 2 10.5489V5.05905C2 4.81694 2.13126 4.59386 2.34291 4.47628L7.35247 1.69319Z"
                                    stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M2 4.66699L8 8.00033M8 8.00033L14 4.66699M8 8.00033V14.3337" stroke="black" stroke-width="1.5" stroke-linejoin="round" />
                                <path d="M5 6.33333L11 3" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M4 8.21875L6 9.33335" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </span>
                        <p class="mb-0"><span class="inline-block font-medium">Kiện hàng:
                            </span>{{ $item->info_pickup['soluong_kien'] }}</p>
                    </div>
                    <div class="flex items-center gap-x-[6px]">
                        <span>
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                                <g clip-path="url(#clip0_4298_32826)">
                                    <path
                                        d="M15.1045 13.6196L14.1294 6.23116C13.9687 5.23659 13.1103 4.50562 12.1027 4.50562H10.316C9.39048 4.50562 9.25873 4.06072 9.25873 3.54053C9.25873 3.00784 9.4106 2.8165 9.77929 2.76541C10.4324 2.68512 10.9387 2.12913 10.9387 1.45422V1.32203C10.9387 0.591844 10.3469 0 9.61673 0H6.3837C5.65354 0 5.0617 0.591844 5.0617 1.322V1.45419C5.0617 2.12909 5.56798 2.68506 6.22107 2.76537C6.58948 2.81647 6.7417 3.00781 6.7417 3.5405C6.7417 4.06069 6.60992 4.50559 5.68438 4.50559H3.89776C2.89013 4.50559 2.0317 5.23656 1.87101 6.23112L0.895916 13.6196C0.799947 14.2136 0.969509 14.8199 1.35945 15.2779C1.74935 15.7362 2.32104 16 2.92248 16H13.0779C13.6793 16 14.2508 15.7362 14.641 15.2779C15.0309 14.8199 15.2004 14.2137 15.1045 13.6196Z"
                                        fill="black" />
                                </g>
                                <defs>
                                    <clipPath id="clip0_4298_32826">
                                        <rect width="16" height="16" fill="white" />
                                    </clipPath>
                                </defs>
                            </svg>
                        </span>
                        <p class="mb-0"><span class="inline-block font-medium">Cân nặng:
                            </span>{{ $item->info_pickup['can_nang'] }}</p>
                    </div>
                    <div>
                        <p class="p_status_bill p_status_bill_bg mb-0 text-center">
                            <span class="xxl:px-vw-[6] xxl:py-vw-[2] xxl:text-vw-[12] flex justify-center px-[6px] py-[2px] text-[12px] font-medium leading-[1.125rem]"
                                style="--color:#{{ $item->status?->options2['color'] }};--bg:{{ \Func::hexToRgba($item->status?->options2['color'], 0.1) }}">
                                {{ $item->status?->namevi ?? '' }}
                            </span>
                        </p>
                    </div>
                </div>
                <div class="diachi flex items-center justify-between gap-x-[10px]">

                    <div class="flex items-center gap-x-[6px]">
                        <span>
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="17" viewBox="0 0 16 17" fill="none">
                                <path d="M8 7.5C9.65685 7.5 11 6.15685 11 4.5C11 2.84315 9.65685 1.5 8 1.5C6.34315 1.5 5 2.84315 5 4.5C5 6.15685 6.34315 7.5 8 7.5Z" fill="black" />
                                <path d="M14 12.5C14 10.8431 12.6569 9.5 11 9.5H5C3.34315 9.5 2 10.8431 2 12.5V15.5H14V12.5Z" fill="black" />
                            </svg>
                        </span>
                        <p class="mb-0"><span> {{ $item->user->fullname }}</span> <span class="uppercase">({{ $item->user->roles->pluck('name')->join(', ') }})</span></p>
                    </div>
                    <div class="flex items-center gap-x-[6px]">
                        <span>
                            @if (empty($item->ngaynhanhang))
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="21" viewBox="0 0 20 21" fill="none">
                                    <path
                                        d="M10 0.625C4.61425 0.625 0.25 4.99 0.25 10.375C0.25 15.76 4.61425 20.125 10 20.125C15.3842 20.125 19.75 15.76 19.75 10.375C19.75 4.99 15.385 0.625 10 0.625ZM9.92125 18.2703C5.572 18.2703 2.04625 14.7445 2.04625 10.3953C2.04625 6.046 5.572 2.52025 9.92125 2.52025C14.2698 2.52025 17.7962 6.046 17.7962 10.3953C17.7962 14.7445 14.2698 18.2703 9.92125 18.2703ZM12.1975 10.8483H9.9625V7.07425C9.9625 6.66475 9.63025 6.33175 9.22075 6.33175C8.81125 6.33175 8.47825 6.664 8.47825 7.07425V11.59C8.47825 12.0003 8.8105 12.3317 9.22075 12.3317H12.1975C12.6077 12.3317 12.94 12.0003 12.94 11.59C12.94 11.1805 12.6077 10.8483 12.1975 10.8483Z"
                                        fill="black" />
                                </svg>
                            @else
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                    <g clip-path="url(#clip0_4309_33956)">
                                        <path
                                            d="M19.7558 13.6042C19.5996 13.4479 19.3876 13.3602 19.1667 13.3602C18.9457 13.3602 18.7338 13.4479 18.5775 13.6042L13.8883 18.2942L11.6483 16.0833C11.4936 15.9247 11.2823 15.8341 11.0607 15.8314C10.8392 15.8287 10.6257 15.914 10.4671 16.0687C10.3085 16.2234 10.2179 16.4348 10.2151 16.6563C10.2124 16.8779 10.2978 17.0914 10.4525 17.25L12.7392 19.5C12.8826 19.6546 13.0558 19.7786 13.2485 19.8646C13.4411 19.9505 13.6491 19.9966 13.86 20H13.8875C14.0942 20.0007 14.299 19.9603 14.49 19.8812C14.681 19.8021 14.8543 19.6858 15 19.5392L19.7558 14.7825C19.9121 14.6262 19.9998 14.4143 19.9998 14.1933C19.9998 13.9724 19.9121 13.7604 19.7558 13.6042ZM9.24167 18.2992C7.63253 18.1521 6.10086 17.5404 4.8331 16.5386C3.56535 15.5367 2.61621 14.1879 2.10123 12.6563C1.58625 11.1247 1.52764 9.47647 1.93255 7.91219C2.33745 6.3479 3.1884 4.93508 4.3818 3.8457C5.5752 2.75633 7.05956 2.03741 8.65419 1.77645C10.2488 1.5155 11.8849 1.72377 13.3633 2.37592C14.8417 3.02807 16.0986 4.09595 16.981 5.44957C17.8634 6.80319 18.3333 8.38415 18.3333 9.99999C18.3333 10.2558 18.3208 10.5092 18.2992 10.7592C18.289 10.8684 18.3004 10.9786 18.333 11.0834C18.3655 11.1882 18.4183 11.2856 18.4886 11.3699C18.5588 11.4542 18.645 11.5239 18.7422 11.5748C18.8394 11.6257 18.9457 11.6569 19.055 11.6667C19.1642 11.6776 19.2745 11.6667 19.3795 11.6345C19.4844 11.6022 19.5819 11.5494 19.6661 11.479C19.7503 11.4085 19.8196 11.322 19.87 11.2245C19.9203 11.1269 19.9506 11.0203 19.9592 10.9108C19.9858 10.6083 20 10.3058 20 9.99999C19.9999 8.06091 19.436 6.16369 18.3771 4.53931C17.3181 2.91494 15.8097 1.63347 14.0356 0.850948C12.2614 0.0684211 10.298 -0.181412 8.3844 0.131866C6.4708 0.445143 4.68955 1.30802 3.25753 2.61543C1.82552 3.92285 0.804499 5.6184 0.318792 7.49566C-0.166914 9.37292 -0.0963565 11.3509 0.521875 13.1888C1.14011 15.0267 2.27934 16.6451 3.80088 17.8472C5.32241 19.0493 7.16061 19.783 9.09167 19.9592C9.1175 19.9592 9.1425 19.9592 9.1675 19.9592C9.38851 19.969 9.60438 19.8906 9.76762 19.7413C9.93085 19.592 10.0281 19.3839 10.0379 19.1629C10.0478 18.9419 9.96939 18.726 9.82006 18.5628C9.67074 18.3996 9.46268 18.3023 9.24167 18.2925V18.2992ZM9.16667 5.83332V9.65499L6.91083 11.9108C6.83124 11.9877 6.76776 12.0796 6.72408 12.1813C6.68041 12.283 6.65742 12.3923 6.65646 12.503C6.6555 12.6136 6.67658 12.7234 6.71848 12.8258C6.76038 12.9282 6.82226 13.0212 6.90051 13.0995C6.97875 13.1777 7.07179 13.2396 7.17421 13.2815C7.27662 13.3234 7.38635 13.3445 7.497 13.3435C7.60765 13.3426 7.717 13.3196 7.81867 13.2759C7.92034 13.2322 8.01229 13.1687 8.08917 13.0892L10.5892 10.5892C10.7455 10.4329 10.8333 10.221 10.8333 9.99999V5.83332C10.8333 5.61231 10.7455 5.40035 10.5893 5.24407C10.433 5.08779 10.221 4.99999 10 4.99999C9.77899 4.99999 9.56703 5.08779 9.41074 5.24407C9.25447 5.40035 9.16667 5.61231 9.16667 5.83332Z"
                                            fill="#008C25" />
                                    </g>
                                    <defs>
                                        <clipPath id="clip0_4309_33956">
                                            <rect width="20" height="20" fill="white" />
                                        </clipPath>
                                    </defs>
                                </svg>
                            @endif
                        </span>
                        <p class="mb-0 text-[#7C7C7C]">
                            @if (!empty($item->ngaynhanhang))
                                <span class="text-black">({{ \Carbon\Carbon::parse($item->ngaynhanhang)->format('d/m/Y') }})</span>
                                {{ \Carbon\Carbon::parse($item->ngaynhanhang)->format('H:i A') }}
                            @else
                                <span class="text-black">({{ \Carbon\Carbon::parse($item->ngayhen)->timezone('Asia/Ho_Chi_Minh')->format('d/m/Y ') }})</span>
                                {{ \Carbon\Carbon::parse($item->ngayhen)->timezone('Asia/Ho_Chi_Minh')->format('H:i A') }}
                            @endif
                        </p>
                    </div>
                </div>
                @if(!empty($item->photo))
                <div class="diachi flex items-center justify-start gap-x-[3px]">
                    <p class="mb-0 flex items-center gap-x-[6px] font-medium leading-[20px]">
                        <span class="w-[20px] h-[20px]">
                            <svg fill="none" class="w-full h-full" height="512" viewBox="0 0 24 24" width="512" xmlns="http://www.w3.org/2000/svg"><g fill="rgb(0,0,0)"><path d="m9 10.75c-1.52 0-2.75-1.23-2.75-2.75s1.23-2.75 2.75-2.75 2.75 1.23 2.75 2.75-1.23 2.75-2.75 2.75zm0-4c-.69 0-1.25.56-1.25 1.25s.56 1.25 1.25 1.25 1.25-.56 1.25-1.25-.56-1.25-1.25-1.25z"/><path d="m15 22.75h-6c-5.43 0-7.75-2.32-7.75-7.75v-6c0-5.43 2.32-7.75 7.75-7.75h4c.41 0 .75.34.75.75s-.34.75-.75.75h-4c-4.61 0-6.25 1.64-6.25 6.25v6c0 4.61 1.64 6.25 6.25 6.25h6c4.61 0 6.25-1.64 6.25-6.25v-5c0-.41.34-.75.75-.75s.75.34.75.75v5c0 5.43-2.32 7.75-7.75 7.75z"/><path d="m18 8.74994c-.41 0-.75-.34-.75-.75v-6c0-.3.18-.58.46-.69s.6-.05.82.16l2 2c.29.29.29.77 0 1.06s-.77.29-1.06 0l-.72-.72v4.19c0 .41-.34.75-.75.75z"/><path d="m15.9999 4.74994c-.19 0-.38-.07-.53-.22-.29-.29-.29-.77 0-1.06l2-2c.29-.29.77-.29 1.06 0s.29.77 0 1.06l-2 2c-.15.15-.34.22-.53.22z"/><path d="m2.6698 19.7001c-.24 0-.48-.12-.62-.33-.23-.34-.14-.81.2-1.04l4.93-3.31c1.08-.72 2.57-.64 3.55.19l.33.29c.5.43 1.35.43 1.84 0l4.16-3.57c1.06-.91 2.73-.91 3.8 0l1.63 1.4c.31.27.35.74.08 1.06-.27.31-.75.35-1.06.08l-1.63-1.4c-.5-.43-1.34-.43-1.84 0l-4.16 3.57c-1.06.91-2.73.91-3.8 0l-.33-.29c-.46-.39-1.21999-.43-1.72999-.08l-4.92001 3.31c-.14.08-.29.12-.43.12z"/></g></svg>
                        </span>
                        Hình ảnh nhận hàng:
                    </p>
                    <p class="mb-0 whitespace-normal leading-[20px]">
                        <a data-fancybox href="{{assets_photo('pickup','',$item->photo,'')}}">
                            <img src="{{assets_photo('pickup','30x30x1',$item->photo,'thumbs')}}" alt="">
                        </a>
                    </p>
                </div>
                @endif
                <div class="diachi flex items-start justify-start gap-x-[3px]">
                    <p class="mb-0 flex items-center gap-x-[6px] font-medium leading-[20px]">
                        <span>
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                                <path fill-rule="evenodd" clip-rule="evenodd"
                                    d="M12 5H4C3.7235 5 3.5 4.7765 3.5 4.5C3.5 4.224 3.7235 4 4 4H12C12.2765 4 12.5 4.224 12.5 4.5C12.5 4.7765 12.2765 5 12 5ZM12 8H4C3.7235 8 3.5 7.7765 3.5 7.5C3.5 7.224 3.7235 7 4 7H12C12.2765 7 12.5 7.224 12.5 7.5C12.5 7.7765 12.2765 8 12 8ZM12 11H4C3.7235 11 3.5 10.7765 3.5 10.5C3.5 10.224 3.7235 10 4 10H12C12.2765 10 12.5 10.224 12.5 10.5C12.5 10.7765 12.2765 11 12 11ZM14 0H2C0.903 0 0 0.9845 0 2.0825V14.0115C0 15.11 0.8895 16 1.987 16H13.9085C15.006 16 16 15.098 16 14V2C16 0.902 15.097 0 14 0Z"
                                    fill="black" />
                            </svg>
                        </span>
                        Ghi chú:
                    </p>
                    <p class="mb-0 whitespace-normal leading-[20px]">
                        {{ $item->ghichu }}
                    </p>
                </div>
            </div>
        </div>
        <div x-data="{
            disableButton: true,
            fileChanged: false,
            ChangeFile(event) {
                this.fileChanged = true;
                this.disableButton = false;
                let file = event.target.files[0];
                if (file) {
                    let reader = new FileReader();
                    reader.onload = (e) => {
                        this.$refs.preview_photo.src = e.target.result;
                    };
                    reader.readAsDataURL(file);
                }
            },
            DeleteFile() {
                this.fileChanged = false;
                this.disableButton = true;
                this.$refs.files_photo.value = '';
                this.$refs.preview_photo.src = '';
            },
            async DaNhanPickUp(id){
                try{
                    holdonCustomOpen();
                    const formData = new FormData();
                    if(this.$refs.files_photo.files.length>0){
                        formData.append('file_photo', this.$refs.files_photo.files[0]);
                    }
                    formData.append('id_pickup', id);
                    const response = await fetch('{{ url('api.pickup', ['method' => 'da-nhan-pickup']) }}', {
                        method: 'POST',
                        body: formData,
                    });
                    const data = await response.json();
                    if(data.status=='success'){
                        this.table.ajax.reload();
                    } else{
                        ShowErrorMessage('Đã xảy ra lỗi trong quá trình nhận pickup.');
                    }
                } catch(err){

                } finally{
                    holdonClose();
                }
            },
        }">
            @if ($item->id_status == PICKUP_MOI_TAO)
                <button type="button" @click="XacNhanPickUp('{{ $item->id }}')" style="--color:{{ $color }}"
                    class="!mt-[10px] block !w-full !rounded-[5px] bg-[var(--color)] p-[10px] text-center text-[14px] font-semibold !uppercase text-white">
                    Tiếp nhận yêu cầu lấy hàng
                </button>
            @endif
            @if ($item->id_status == PICKUP_DANG_LAY_HANG)
                <button type="button" style="--color:#CE0000" @click="HuyNhanPickUp('{{ $item->id }}')" class="!mt-[10px] block !w-full !rounded-[5px] bg-[var(--color)] p-[10px] text-center text-[14px] font-semibold !uppercase text-white">
                    HỦY NHẬN HÀNG
                </button>
                <div class="flex items-center !mt-[10px] gap-x-[10px] justify-between">
                    <input type="file" @change="ChangeFile" accept="image/*" x-ref="files_photo" name="files_{{$item->id}}" id="files_{{$id}}" class="hidden">
                    <div class="photo-pickup flex items-center justify-center w-[40px] h-[40px] p-[5px]">
                        <span x-show="!fileChanged" class="block" @click="$refs.files_photo.click()">
                            <svg fill="none" class="w-full h-full" height="512" viewBox="0 0 24 24" width="512" xmlns="http://www.w3.org/2000/svg"><g fill="rgb(0,0,0)"><path d="m9 10.75c-1.52 0-2.75-1.23-2.75-2.75s1.23-2.75 2.75-2.75 2.75 1.23 2.75 2.75-1.23 2.75-2.75 2.75zm0-4c-.69 0-1.25.56-1.25 1.25s.56 1.25 1.25 1.25 1.25-.56 1.25-1.25-.56-1.25-1.25-1.25z"/><path d="m15 22.75h-6c-5.43 0-7.75-2.32-7.75-7.75v-6c0-5.43 2.32-7.75 7.75-7.75h4c.41 0 .75.34.75.75s-.34.75-.75.75h-4c-4.61 0-6.25 1.64-6.25 6.25v6c0 4.61 1.64 6.25 6.25 6.25h6c4.61 0 6.25-1.64 6.25-6.25v-5c0-.41.34-.75.75-.75s.75.34.75.75v5c0 5.43-2.32 7.75-7.75 7.75z"/><path d="m18 8.74994c-.41 0-.75-.34-.75-.75v-6c0-.3.18-.58.46-.69s.6-.05.82.16l2 2c.29.29.29.77 0 1.06s-.77.29-1.06 0l-.72-.72v4.19c0 .41-.34.75-.75.75z"/><path d="m15.9999 4.74994c-.19 0-.38-.07-.53-.22-.29-.29-.29-.77 0-1.06l2-2c.29-.29.77-.29 1.06 0s.29.77 0 1.06l-2 2c-.15.15-.34.22-.53.22z"/><path d="m2.6698 19.7001c-.24 0-.48-.12-.62-.33-.23-.34-.14-.81.2-1.04l4.93-3.31c1.08-.72 2.57-.64 3.55.19l.33.29c.5.43 1.35.43 1.84 0l4.16-3.57c1.06-.91 2.73-.91 3.8 0l1.63 1.4c.31.27.35.74.08 1.06-.27.31-.75.35-1.06.08l-1.63-1.4c-.5-.43-1.34-.43-1.84 0l-4.16 3.57c-1.06.91-2.73.91-3.8 0l-.33-.29c-.46-.39-1.21999-.43-1.72999-.08l-4.92001 3.31c-.14.08-.29.12-.43.12z"/></g></svg>
                        </span>
                        <span x-show="fileChanged" class="w-full h-full block relative">
                            <i @click="DeleteFile()" class="cursor-pointer w-[15px] h-[15px] not-italic rounded-full bg-red-500 text-white flex items-center justify-center absolute -top-[3px] -right-[3px]">×</i>
                            <img x-ref="preview_photo" class="w-full h-full object-cover rounded-[5px]" />
                        </span>
                    </div>
                    <button type="button" :disabled="disableButton" @click="DaNhanPickUp('{{ $item->id }}')" style="--color:{{ $color }}" :class="{ 'opacity-50 cursor-not-allowed': disableButton }"
                        class=" block !w-full !rounded-[5px] bg-[var(--color)] p-[10px] text-center text-[14px] font-semibold !uppercase text-white">
                        ĐÃ NHẬN HÀNG
                    </button>
                </div>
            @endif
        </div>
    </div>
</div>
