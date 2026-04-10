@extends('layout')
@section('content')
    <div class="wrap-manager space-y-[1.25rem]" x-data="DataTableManager()">
        <div class="header-manager flex items-center justify-between">
            <div class="header-left-manager flex items-center">
                <h1>Danh sách đơn hàng</h1>
                <div class="group-button-manager xxl:gap-x-vw-[15] flex items-center gap-x-[15px]">
                    @if (request()->userLogin()->hasAnyRole([ADMIN, CS, SALE, CTV]))
                        <a href="{{ url('order.create') }}" class="xxl:gap-x-vw-[6] flex items-center gap-x-[6px] !text-black no-underline">
                            <button type="button" class="xxl:w-vw-[30] xxl:!rounded-vw-[8] xxl:p-vw-[7.5] xxl:h-vw-[30] bg-main-2 flex h-[30px] w-[30px] items-center justify-center !rounded-[8px] p-[7.5px]">
                                <svg xmlns="http://www.w3.org/2000/svg" width="100%" height="100%" viewBox="0 0 17 17" fill="none">
                                    <path d="M1 8.5H16M8.5 1V16" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </button>
                            <span class="xxl:text-vw-[16] inline-block text-[16px]">Tạo Order</span>
                        </a>
                    @endif
                    @if (request()->userLogin()->hasAnyRole([KETOAN]))
                        <a href="javascript:void(0);" @click="AddOrderToDebit()" class="xxl:gap-x-vw-[6] flex items-center gap-x-[6px] !text-black no-underline"
                            :class="!(disabledCongNo == false) ? 'cursor-not-allowed pointer-events-none opacity-50' :
                            ''">
                            <button type="button" class="xxl:w-vw-[30] xxl:!rounded-vw-[8] xxl:p-vw-[5] xxl:h-vw-[30] bg-main-2 flex h-[30px] w-[30px] items-center justify-center !rounded-[8px] p-[5px]">
                                <svg xmlns="http://www.w3.org/2000/svg" width="100%" height="100%" viewBox="0 0 17 17" fill="none">
                                    <path d="M1 8.5H16M8.5 1V16" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </button>
                            <span class="xxl:text-vw-[16] inline-block text-[16px]">Thêm vào công nợ</span>
                        </a>
                    @endif
                    @if (request()->userLogin()->hasAnyRole([ADMIN, SALE, CS, CTV, MANAGER]))
                        <button type="button" x-tooltip="Hủy đơn hàng" @click="openModal('HuyDonHangModal')" :disabled="!(disbleHuy == false && xListSelect.length > 0)"
                            :class="!(disbleHuy == false && xListSelect.length > 0) ? 'cursor-not-allowed opacity-75' : ''"
                            class="xxl:w-vw-[30] xxl:!rounded-vw-[8] xxl:p-vw-[7.5] xxl:h-vw-[30] bg-main-2 flex h-[30px] w-[30px] items-center justify-center !rounded-[8px] p-[7.5px]">
                            <svg xmlns="http://www.w3.org/2000/svg" width="100%" height="100%" viewBox="0 0 15 15" fill="none">
                                <g clip-path="url(#clip0_1_12604)">
                                    <path
                                        d="M2.14164 0.366053L7.5 5.72454L12.8583 0.366053C13.3052 -0.0808416 14.0134 -0.122462 14.5424 0.290827L14.6339 0.3742C15.122 0.86227 15.122 1.65359 14.6339 2.14167L9.27547 7.5L14.6339 12.8583C15.0808 13.3052 15.1225 14.0134 14.7092 14.5424L14.6258 14.6339C14.1377 15.122 13.3464 15.122 12.8583 14.6339L7.5 9.27546L2.14164 14.6339C1.69475 15.0808 0.986616 15.1225 0.457608 14.7092L0.366055 14.6258C-0.122016 14.1377 -0.122021 13.3464 0.366055 12.8583L5.72452 7.5L0.366055 2.14166C-0.0808399 1.69477 -0.12246 0.986611 0.290829 0.457603L0.37418 0.366053C0.862251 -0.122018 1.65357 -0.122018 2.14164 0.366053ZM1.26793 14.3749C1.2646 14.375 1.26126 14.375 1.25793 14.375L1.26793 14.3749ZM1.3509 14.3681L1.32351 14.3716C1.33258 14.3706 1.34176 14.3695 1.3509 14.3681ZM1.16581 14.3682L1.17695 14.3698C1.17317 14.3693 1.16958 14.3688 1.16581 14.3682ZM1.08726 14.3514L1.09703 14.354C1.09366 14.3531 1.09062 14.3523 1.08726 14.3514ZM1.43024 14.3509L1.39656 14.3595C1.40781 14.357 1.41906 14.3541 1.43024 14.3509ZM1.50097 14.326L1.47499 14.3363C1.48365 14.3331 1.49232 14.3296 1.50097 14.326ZM1.01478 14.3259C1.01627 14.3266 1.01786 14.3272 1.01478 14.3259V14.3259ZM0.941464 14.2891L0.875012 14.244C0.902766 14.2656 0.931891 14.2845 0.962102 14.3007L0.941464 14.2891ZM1.57409 14.2893L1.55399 14.3006C1.56059 14.297 1.56736 14.2932 1.57409 14.2893ZM14.3007 14.0379L14.2891 14.0585L14.244 14.125C14.2655 14.0972 14.2845 14.0681 14.3007 14.0379ZM14.3353 13.9616L14.3259 13.9852C14.3293 13.9773 14.3324 13.9695 14.3353 13.9616ZM14.3592 13.8819L14.3513 13.9127C14.3542 13.9027 14.3569 13.8923 14.3592 13.8819ZM14.3715 13.808L14.3682 13.8342C14.3695 13.8256 14.3706 13.8168 14.3715 13.808ZM13.7421 1.24978L7.5 7.49202L1.25793 1.24978L1.24977 1.25793L7.49202 7.5L1.24977 13.7421L1.25793 13.7502L7.5 7.50798L13.7421 13.7502L13.7502 13.7421L7.50797 7.5L13.7502 1.25793L13.7421 1.24978ZM14.3749 13.7321L14.375 13.7502C14.375 13.7442 14.375 13.7381 14.3749 13.7321ZM14.3681 13.6491L14.3716 13.6765C14.3706 13.6674 14.3695 13.6583 14.3681 13.6491ZM14.3509 13.5697L14.3595 13.6034C14.357 13.5922 14.3541 13.5809 14.3509 13.5697ZM14.326 13.499L14.3362 13.525C14.333 13.5164 14.3296 13.5077 14.326 13.499ZM14.2893 13.4259L14.3006 13.446C14.297 13.4394 14.2932 13.4326 14.2893 13.4259ZM0.699421 1.55399L0.708844 1.57089C0.705556 1.56521 0.702516 1.55974 0.699421 1.55399ZM0.663754 1.47497L0.672146 1.49651C0.669188 1.48933 0.666434 1.48223 0.663754 1.47497ZM0.640484 1.39657L0.645978 1.41882C0.644013 1.41141 0.642173 1.40403 0.640484 1.39657ZM0.628163 1.32101L0.630223 1.33892C0.629443 1.33293 0.628769 1.32702 0.628163 1.32101ZM0.625264 1.2398L0.624997 1.25793C0.624997 1.25185 0.625087 1.24588 0.625264 1.2398ZM0.631787 1.16579L0.630223 1.17694C0.630714 1.17316 0.631227 1.16957 0.631787 1.16579ZM0.648648 1.08728L0.645978 1.09704C0.646872 1.09367 0.647696 1.09064 0.648648 1.08728ZM0.674054 1.01478C0.672762 1.01786 0.673425 1.01627 0.674054 1.01478V1.01478ZM0.710904 0.941474L0.756032 0.875C0.734452 0.902754 0.715517 0.931911 0.699269 0.962121L0.710904 0.941474ZM1.55372 0.699276L1.5744 0.710894L1.64085 0.75602C1.6131 0.73444 1.58393 0.715525 1.55372 0.699276ZM13.446 0.69941L13.4291 0.708851C13.4348 0.705563 13.4402 0.702505 13.446 0.69941ZM0.961873 0.69941L0.944974 0.708851C0.950649 0.705563 0.956118 0.702505 0.961873 0.69941ZM14.0379 0.699276L14.0585 0.710894L14.125 0.75602C14.0972 0.73444 14.0681 0.715525 14.0379 0.699276ZM1.0384 0.664679L1.01936 0.672166C1.02566 0.669566 1.03203 0.667064 1.0384 0.664679ZM1.47487 0.663709L1.50108 0.674073C1.49234 0.670388 1.48364 0.666948 1.47487 0.663709ZM13.525 0.66375L13.5035 0.672166C13.5107 0.669207 13.5178 0.66643 13.525 0.66375ZM13.9616 0.664691L13.9852 0.674073C13.9773 0.670754 13.9695 0.667641 13.9616 0.664691ZM1.11828 0.640721L1.09703 0.645964C1.10402 0.644107 1.11123 0.64233 1.11828 0.640721ZM1.39652 0.640482L1.43036 0.649139C1.41909 0.645919 1.40783 0.643043 1.39652 0.640482ZM13.6034 0.640492L13.5812 0.645964C13.5886 0.643998 13.596 0.642181 13.6034 0.640492ZM13.8819 0.640764L13.9127 0.648639C13.9027 0.645805 13.8923 0.643149 13.8819 0.640764ZM1.19461 0.628194L1.17695 0.63024C1.18278 0.629481 1.18876 0.628788 1.19461 0.628194ZM1.32091 0.628163L1.35082 0.631906C1.3409 0.630422 1.33092 0.629172 1.32091 0.628163ZM13.679 0.628173L13.6611 0.63024C13.6671 0.62946 13.673 0.628778 13.679 0.628173ZM13.8055 0.628211L13.8342 0.63179C13.8248 0.630392 13.8152 0.629189 13.8055 0.628211ZM13.7239 0.625259L13.7603 0.625264C13.7482 0.624912 13.7361 0.62491 13.7239 0.625259ZM1.2397 0.625264L1.27605 0.625259C1.26394 0.62491 1.25181 0.624912 1.2397 0.625264Z"
                                        fill="black" />
                                </g>
                                <defs>
                                    <clipPath id="clip0_1_12604">
                                        <rect width="15" height="15" fill="black" />
                                    </clipPath>
                                </defs>
                            </svg>
                        </button>
                    @endif
                    @if (request()->userLogin()->hasAnyRole([ADMIN, MANAGER]))
                        <button type="button" x-tooltip="Xoá đơn hàng" @click="openModal('XoaDonHangModal')" :disabled="!(disbleXoa == false && xListSelect.length > 0)"
                            :class="!(disbleXoa == false && xListSelect.length > 0) ? 'cursor-not-allowed opacity-75' : ''"
                            class="xxl:w-vw-[30] xxl:!rounded-vw-[8] xxl:p-vw-[5] xxl:h-vw-[30] bg-main-2 flex h-[30px] w-[30px] items-center justify-center !rounded-[8px] p-[5px]">
                            <svg width="100%" height="100%" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M10 12V17" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M14 12V17" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M4 7H20" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M6 10V18C6 19.6569 7.34315 21 9 21H15C16.6569 21 18 19.6569 18 18V10" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M9 5C9 3.89543 9.89543 3 11 3H13C14.1046 3 15 3.89543 15 5V7H9V5Z" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </button>
                    @endif
                    @if (request()->userLogin()->hasAnyRole([ADMIN, SALE, MANAGER, KETOAN, OPS]))
                        <button type="button" x-tooltip="Xuất Excel Debit" :disabled="disbleDebit" @click="exportDebit()" :class="(disbleDebit) ? 'cursor-not-allowed opacity-75' : ''"
                            class="xxl:w-vw-[30] xxl:!rounded-vw-[8] xxl:p-vw-[5] xxl:h-vw-[30] bg-main-2 flex h-[30px] w-[30px] items-center justify-center !rounded-[8px] p-[5px]">
                            <svg xmlns="http://www.w3.org/2000/svg" width="100%" height="100%" viewBox="0 0 24 24" fill="none">
                                <path d="M19 16V22M19 22L22 19M19 22L16 19" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M4 6V12C4 12 4 15 11 15C18 15 18 12 18 12V6" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M11 3C18 3 18 6 18 6C18 6 18 9 11 9C4 9 4 6 4 6C4 6 4 3 11 3Z" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M11 21C4 21 4 18 4 18V12" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </button>
                    @endif

                    @if (request()->userLogin()->hasAnyRole([ADMIN, CS]))
                        <button type="button" x-tooltip="Nhập Departed" @click="openModal('Modal_departed')" :class="!(xListSelect.length > 0) ? 'cursor-not-allowed opacity-75' : ''" :disabled="!(xListSelect.length > 0)"
                            class="xxl:w-vw-[30] xxl:!rounded-vw-[8] xxl:p-vw-[5] xxl:h-vw-[30] bg-main-2 flex h-[30px] w-[30px] items-center justify-center !rounded-[8px] p-[5px]">
                            <svg xmlns="http://www.w3.org/2000/svg" width="100%" height="100%" viewBox="0 0 25 25" fill="none">
                                <path
                                    d="M4.19792 9.08333L4.4375 8.5C4.74453 7.82293 5.24181 7.24975 5.86879 6.85026C6.49576 6.45078 7.22537 6.24222 7.96875 6.25C8.77882 6.24914 9.57157 6.48443 10.25 6.92708L18.3958 12.0208L19.75 11.0833C19.9334 10.9606 20.1491 10.8951 20.3698 10.8951C20.5905 10.8951 20.8062 10.9606 20.9896 11.0833L22.875 12.2292L19.1563 16.3229C18.9907 16.4927 18.7765 16.6069 18.5433 16.6498C18.3101 16.6927 18.0693 16.6622 17.8542 16.5625L14.0729 14.7604L14.5417 18.75L11.6875 16.8542C11.5121 16.7341 11.3776 16.5633 11.3021 16.3646L10.0521 13.1562C9.95379 12.9075 9.76357 12.7061 9.52084 12.5937L4.69792 10.2917C4.47361 10.1951 4.29584 10.0147 4.20246 9.78907C4.10908 9.56339 4.10745 9.31019 4.19792 9.08333Z"
                                    stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </button>
                    @endif
                    @if (request()->userLogin()->hasAnyRole([ADMIN, CS, MANAGER]))
                        <button type="button" x-tooltip="Xuất hàng" @click="openModal('UpdateXuatHangModal')" :disabled="!(disbleXuatHang == false && xListSelect.length > 0)"
                            :class="!(disbleXuatHang == false && xListSelect.length > 0) ? 'cursor-not-allowed opacity-75' :
                            ''"
                            class="xxl:w-vw-[30] xxl:!rounded-vw-[8] xxl:p-vw-[5] xxl:h-vw-[30] bg-main-2 flex h-[30px] w-[30px] items-center justify-center !rounded-[8px] p-[5px]">
                            <span class="xxl:w-vw-[24] xxl:h-vw-[15] inline-flex h-[15px] w-[24px]">
                                <svg xmlns="http://www.w3.org/2000/svg" width="100%" height="100%" viewBox="0 0 24 18" fill="none">
                                    <path
                                        d="M3.27586e-09 2.25C3.27586e-09 1.65326 0.237053 1.08097 0.65901 0.65901C1.08097 0.237053 1.65326 0 2.25 0H15.75C16.3467 0 16.919 0.237053 17.341 0.65901C17.7629 1.08097 18 1.65326 18 2.25V4.5H19.53C19.8671 4.5003 20.1998 4.57635 20.5036 4.72252C20.8074 4.86869 21.0744 5.08125 21.285 5.3445L23.5065 8.1195C23.8261 8.51878 24.0002 9.01504 24 9.5265V12.75C24 13.3467 23.7629 13.919 23.341 14.341C22.919 14.7629 22.3467 15 21.75 15H21C21 15.7956 20.6839 16.5587 20.1213 17.1213C19.5587 17.6839 18.7956 18 18 18C17.2044 18 16.4413 17.6839 15.8787 17.1213C15.3161 16.5587 15 15.7956 15 15H7.5C7.50086 15.3999 7.42177 15.7959 7.26738 16.1648C7.11299 16.5336 6.88642 16.8679 6.60097 17.148C6.31553 17.428 5.97698 17.6481 5.60523 17.7955C5.23348 17.9428 4.83603 18.0143 4.43624 18.0058C4.03645 17.9973 3.6424 17.909 3.27725 17.746C2.91209 17.583 2.5832 17.3486 2.30992 17.0567C2.03664 16.7648 1.82447 16.4212 1.6859 16.0461C1.54733 15.671 1.48514 15.272 1.503 14.8725C1.06357 14.7178 0.682984 14.4306 0.413766 14.0504C0.144548 13.6702 -2.51279e-05 13.2158 3.27586e-09 12.75L3.27586e-09 2.25ZM1.941 13.434C2.2122 12.99 2.59427 12.6242 3.04965 12.3725C3.50503 12.1209 4.01805 11.9921 4.53829 11.9987C5.05853 12.0054 5.56809 12.1473 6.01688 12.4105C6.46567 12.6737 6.83825 13.0492 7.098 13.5H15.402C15.6659 13.0444 16.0444 12.6659 16.5 12.402V2.25C16.5 2.05109 16.421 1.86032 16.2803 1.71967C16.1397 1.57902 15.9489 1.5 15.75 1.5H2.25C2.05109 1.5 1.86032 1.57902 1.71967 1.71967C1.57902 1.86032 1.5 2.05109 1.5 2.25V12.75C1.49988 12.8944 1.54143 13.0357 1.61966 13.157C1.69788 13.2783 1.80946 13.3745 1.941 13.434ZM18 12C18.5266 12 19.0439 12.1386 19.5 12.4019C19.956 12.6652 20.3347 13.044 20.598 13.5H21.75C21.9489 13.5 22.1397 13.421 22.2803 13.2803C22.421 13.1397 22.5 12.9489 22.5 12.75V9.525C22.4997 9.3548 22.4415 9.18976 22.335 9.057L20.115 6.282C20.0449 6.19416 19.9559 6.12321 19.8546 6.0744C19.7533 6.02559 19.6424 6.00016 19.53 6H18V12ZM4.5 13.5C4.10218 13.5 3.72064 13.658 3.43934 13.9393C3.15804 14.2206 3 14.6022 3 15C3 15.3978 3.15804 15.7794 3.43934 16.0607C3.72064 16.342 4.10218 16.5 4.5 16.5C4.89782 16.5 5.27936 16.342 5.56066 16.0607C5.84196 15.7794 6 15.3978 6 15C6 14.6022 5.84196 14.2206 5.56066 13.9393C5.27936 13.658 4.89782 13.5 4.5 13.5ZM18 13.5C17.6022 13.5 17.2206 13.658 16.9393 13.9393C16.658 14.2206 16.5 14.6022 16.5 15C16.5 15.3978 16.658 15.7794 16.9393 16.0607C17.2206 16.342 17.6022 16.5 18 16.5C18.3978 16.5 18.7794 16.342 19.0607 16.0607C19.342 15.7794 19.5 15.3978 19.5 15C19.5 14.6022 19.342 14.2206 19.0607 13.9393C18.7794 13.658 18.3978 13.5 18 13.5Z"
                                        fill="black" />
                                </svg>
                            </span>
                        </button>
                    @endif
                    @if (request()->userLogin()->hasAnyRole([ADMIN, KETOAN]))
                        <button type="button" @click="x_payment='khachhang',openModal('UpdatePaymentModal')" x-tooltip="KH Thanh Toán" :disabled="!(disblePayment_KH == false && xListSelect.length > 0)"
                            :class="!(disblePayment_KH == false && xListSelect.length > 0) ? 'cursor-not-allowed opacity-75' :
                            ''"
                            class="xxl:w-vw-[30] xxl:!rounded-vw-[8] xxl:p-vw-[5] xxl:h-vw-[30] bg-main-2 flex h-[30px] w-[30px] items-center justify-center !rounded-[8px] p-[5px]">
                            <svg xmlns="http://www.w3.org/2000/svg" width="100%" height="100%" viewBox="0 0 22 22" fill="none">
                                <path d="M19.7084 11.9167V4.58333C19.7084 3.82394 19.0928 3.20833 18.3334 3.20833H3.66669C2.9073 3.20833 2.29169 3.82394 2.29169 4.58333V17.4167C2.29169 18.1761 2.9073 18.7917 3.66669 18.7917H13.049" stroke="black"
                                    stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M19.7084 15.5833H14.2084" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M17.4167 17.875L19.7084 15.5833L17.4169 13.2917" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                <path
                                    d="M5.5 14.1429H9.42857C9.84534 14.1429 10.245 13.9773 10.5397 13.6826C10.8344 13.3879 11 12.9882 11 12.5714C11 12.1547 10.8344 11.755 10.5397 11.4603C10.245 11.1656 9.84534 11 9.42857 11H7.85714C7.44037 11 7.04068 10.8344 6.74598 10.5397C6.45128 10.245 6.28571 9.84534 6.28571 9.42858C6.28571 9.01181 6.45128 8.61211 6.74598 8.31741C7.04068 8.02271 7.44037 7.85715 7.85714 7.85715H11.7857"
                                    stroke="black" stroke-width="2" stroke-miterlimit="10" />
                                <path d="M8.64288 5.5V7.85714" stroke="black" stroke-width="2" stroke-miterlimit="10" />
                                <path d="M8.64288 16.5V14.1429" stroke="black" stroke-width="2" stroke-miterlimit="10" />
                            </svg>
                        </button>
                        <button type="button" @click="x_payment='ncc',openModal('UpdatePaymentModal')" x-tooltip="Thanh Toán NCC" :disabled="!(disblePayment_NCC == false && xListSelect.length > 0)"
                            :class="!(disblePayment_NCC == false && xListSelect.length > 0) ? 'cursor-not-allowed opacity-75' :
                            ''"
                            class="xxl:w-vw-[30] xxl:!rounded-vw-[8] xxl:p-vw-[5] xxl:h-vw-[30] bg-main-2 flex h-[30px] w-[30px] items-center justify-center !rounded-[8px] p-[5px]">
                            <svg xmlns="http://www.w3.org/2000/svg" width="100%" height="100%" viewBox="0 0 22 22" fill="none">
                                <path d="M19.7084 11.9167V4.58333C19.7084 3.82394 19.0928 3.20833 18.3334 3.20833H3.66669C2.9073 3.20833 2.29169 3.82394 2.29169 4.58333V17.4167C2.29169 18.1761 2.9073 18.7917 3.66669 18.7917H13.049" stroke="black"
                                    stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M14.2084 15.5833H19.7084" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M16.5 17.875L14.2084 15.5833L16.4999 13.2917" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                <path
                                    d="M5.5 14.1429H9.42857C9.84534 14.1429 10.245 13.9773 10.5397 13.6826C10.8344 13.3879 11 12.9882 11 12.5714C11 12.1547 10.8344 11.755 10.5397 11.4603C10.245 11.1656 9.84534 11 9.42857 11H7.85714C7.44037 11 7.04068 10.8344 6.74598 10.5397C6.45128 10.245 6.28571 9.84534 6.28571 9.42858C6.28571 9.01181 6.45128 8.61211 6.74598 8.31741C7.04068 8.02271 7.44037 7.85715 7.85714 7.85715H11.7857"
                                    stroke="black" stroke-width="2" stroke-miterlimit="10" />
                                <path d="M8.64288 5.5V7.85714" stroke="black" stroke-width="2" stroke-miterlimit="10" />
                                <path d="M8.64288 16.5V14.1429" stroke="black" stroke-width="2" stroke-miterlimit="10" />
                            </svg>
                        </button>
                    @endif
                    @if (request()->userLogin()->hasAnyRole([ADMIN, OPS]))
                        <a href="{{ url('scan') }}" x-tooltip="Quét đơn hàng ">
                            <button type="button" class="xxl:w-vw-[30] xxl:!rounded-vw-[8] xxl:p-vw-[5] xxl:h-vw-[30] bg-main-2 flex h-[30px] w-[30px] items-center justify-center !rounded-[8px] p-[5px]">
                                <svg xmlns="http://www.w3.org/2000/svg" width="100%" height="100%" viewBox="0 0 24 24" fill="none">
                                    <g clip-path="url(#clip0_5_1289)">
                                        <path
                                            d="M23 4.5V8H22V4.5C21.9995 4.10234 21.8413 3.72111 21.5601 3.43992C21.2789 3.15873 20.8977 3.00053 20.5 3H17V2H20.5C21.1628 2.00079 21.7982 2.26444 22.2669 2.73311C22.7356 3.20178 22.9992 3.8372 23 4.5ZM4.5 22C4.10234 21.9995 3.72111 21.8413 3.43992 21.5601C3.15873 21.2789 3.00053 20.8977 3 20.5V17H2V20.5C2.00079 21.1628 2.26444 21.7982 2.73311 22.2669C3.20178 22.7356 3.8372 22.9992 4.5 23H8V22H4.5ZM22 20.5C21.9995 20.8977 21.8413 21.2789 21.5601 21.5601C21.2789 21.8413 20.8977 21.9995 20.5 22H17V23H20.5C21.1628 22.9992 21.7982 22.7356 22.2669 22.2669C22.7356 21.7982 22.9992 21.1628 23 20.5V17H22V20.5ZM3 4.5C3.00053 4.10234 3.15873 3.72111 3.43992 3.43992C3.72111 3.15873 4.10234 3.00053 4.5 3H8V2H4.5C3.8372 2.00079 3.20178 2.26444 2.73311 2.73311C2.26444 3.20178 2.00079 3.8372 2 4.5V8H3V4.5ZM10 19V6H9V19H10ZM6 6V19H8V6H6ZM14 19V6H12V19H14ZM17 6V19H19V6H17ZM15 6V19H16V6H15Z"
                                            fill="black" />
                                    </g>
                                    <defs>
                                        <clipPath id="clip0_5_1289">
                                            <rect width="24" height="24" fill="black" />
                                        </clipPath>
                                    </defs>
                                </svg>
                            </button>
                        </a>
                    @endif
                    @if (request()->userLogin()->hasAnyRole([ADMIN, MANAGER, KETOAN, CS, SALE, OPS]))
                        <button type="button" x-tooltip="Xuất Excel Report" @click="exportReport()"
                            class="xxl:w-vw-[30] xxl:!rounded-vw-[8] xxl:p-vw-[5] xxl:h-vw-[30] bg-main-2 flex h-[30px] w-[30px] items-center justify-center !rounded-[8px] p-[5px]">
                            <svg xmlns="http://www.w3.org/2000/svg" width="100%" height="100%" viewBox="0 0 24 24" fill="none">
                                <path
                                    d="M5.25589 16C3.8899 15.0291 3 13.4422 3 11.6493C3 9.20008 4.8 6.9375 7.5 6.5C8.34694 4.48637 10.3514 3 12.6893 3C15.684 3 18.1317 5.32251 18.3 8.25C19.8893 8.94488 21 10.6503 21 12.4969C21 14.0582 20.206 15.4339 19 16.2417M12 21V11M12 21L9 18M12 21L15 18"
                                    stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </button>
                    @endif
                </div>
            </div>
            <div class="header-right-manager xxl:gap-x-vw-[12] flex items-center justify-end gap-x-[12px]">
                <div class="filter-table relative" x-data="{ open: false }" @click.outside="open = false">
                    <button type="button" @click="open = !open" class="xxl:!rounded-vw-[5px] flex items-center justify-center !rounded-[5px] bg-[#F7F8FA] px-[1rem] py-[0.4rem] !text-[1rem]">
                        <span class="xxl:mr-vw-[5] text-main-1 mr-[5px] inline-flex" x-text="xLength">10</span>
                        <span class="xxl:w-vw-[8px] xxl:h-vw-[5px] inline-flex h-[5px] w-[8px]">
                            <svg xmlns="http://www.w3.org/2000/svg" width="100%" height="100%" viewBox="0 0 8 5" fill="none">
                                <path
                                    d="M7.83497 0.749336L4.54466 4.63357C4.23252 4.98882 3.75142 4.98882 3.45218 4.63357L0.161865 0.749336C-0.15027 0.381538 0.00579771 0.100004 0.486902 0.100004H7.50994C8.00436 0.100004 8.14711 0.38193 7.83497 0.749336Z"
                                    class="fill-main-1" />
                            </svg>
                        </span>
                    </button>
                    <div class="filter-table-dropdown absolute left-0 top-full z-10 mt-[0.2rem] w-full !rounded-[0.4rem] bg-white shadow-md" x-cloak x-show="open">
                        <ul class="m-0 p-0">
                            <li @click="xLength=10,open=false" class="cursor-pointer px-[0.8rem] py-[0.4rem] hover:bg-gray-100">
                                <a href="javascript:;" class="text-[0.8rem] !text-black">10</a>
                            </li>
                            <li @click="xLength=35,open=false" class="cursor-pointer px-[0.8rem] py-[0.4rem] hover:bg-gray-100">
                                <a href="javascript:;" class="text-[0.8rem] !text-black">35</a>
                            </li>
                            <li @click="xLength=50,open=false" class="cursor-pointer px-[0.8rem] py-[0.4rem] hover:bg-gray-100">
                                <a href="javascript:;" class="text-[0.8rem] !text-black">50</a>
                            </li>
                            <li @click="xLength=100,open=false" class="cursor-pointer px-[0.8rem] py-[0.4rem] hover:bg-gray-100">
                                <a href="javascript:;" class="text-[0.8rem] !text-black">100</a>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="search-table">
                    <div>
                        <input type="text" x-model="keywords" placeholder="Tìm kiếm đơn hàng" class="placeholder:text-black/50">
                        <button type="button" @click="search()">
                            <svg xmlns="http://www.w3.org/2000/svg" width="100%" height="100%" viewBox="0 0 24 24" fill="none">
                                <path d="M16.6725 16.6412L21 21M19 11C19 15.4183 15.4183 19 11 19C6.58172 19 3 15.4183 3 11C3 6.58172 6.58172 3 11 3C15.4183 3 19 6.58172 19 11Z" class="stroke-black/50" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" />
                            </svg>
                        </button>
                    </div>
                </div>
                <a href="javascript:;" data-bs-toggle="modal" data-bs-target="#exampleModalSearch" class="xxl:gap-x-vw-[6] flex items-center gap-x-[6px] !text-black no-underline">
                    <button type="button" class="xxl:w-vw-[30] xxl:!rounded-vw-[8] xxl:p-vw-[5] xxl:h-vw-[30] bg-main-2 flex h-[30px] w-[30px] items-center justify-center !rounded-[8px] p-[5px]">
                        <svg xmlns="http://www.w3.org/2000/svg" width="100%" height="100%" viewBox="0 0 24 24" fill="none">
                            <path
                                d="M19 3H5C3.89543 3 3 3.89543 3 5V6.17157C3 6.70201 3.21071 7.21071 3.58579 7.58579L9.41421 13.4142C9.78929 13.7893 10 14.298 10 14.8284V20V20.2857C10 20.9183 10.7649 21.2351 11.2122 20.7878L12 20L13.4142 18.5858C13.7893 18.2107 14 17.702 14 17.1716V14.8284C14 14.298 14.2107 13.7893 14.5858 13.4142L20.4142 7.58579C20.7893 7.21071 21 6.70201 21 6.17157V5C21 3.89543 20.1046 3 19 3Z"
                                stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </button>
                    <span class="xxl:text-vw-[16] inline-block text-[16px]">Bộ lọc</span>
                </a>
            </div>
        </div>
        <div class="header-status flex items-center justify-between">
            <button type="button" class="!rounded-[0.625rem] text-[1rem] !font-medium" :class="{ 'active': statusActive == 0 }" @click="$dispatch('changestatus', { statusActive: 0 }),statusActive=0,setTimeout(() => {table.ajax.reload()}, 100);">
                Tất cả <span x-text="`(${xStatus.all})`"></span>
            </button>
            <span class="xxl:w-vw-[24] xxl:h-vw-[24] h-[24px] w-[24px]">
                <svg xmlns="http://www.w3.org/2000/svg" width="100%" height="100%" viewBox="0 0 24 24" fill="none">
                    <path
                        d="M7.59691 8.10541C7.34931 7.96392 7.0451 7.96493 6.79846 8.10807C6.5518 8.25122 6.39999 8.51482 6.39999 8.8V15.2C6.39999 15.4852 6.5518 15.7488 6.79846 15.8919C7.0451 16.035 7.34931 16.0362 7.59691 15.8946L13.1969 12.6946C13.4462 12.5522 13.6 12.2871 13.6 12C13.6 11.7129 13.4462 11.4478 13.1969 11.3054L7.59691 8.10541Z"
                        fill="black" />
                    <path d="M16 16H17.6V8H16V16Z" fill="black" />
                </svg>
            </span>
            @foreach ($statusBill as $key => $v)
                <button type="button" class="!rounded-[0.625rem] text-[1rem] !font-medium" @click="$dispatch('changestatus', { statusActive: {{ $v->id }} }),statusActive={{ $v->id }},setTimeout(() => {table.ajax.reload()}, 100);"
                    :class="{ 'active': statusActive == {{ $v->id }} }">
                    {{ $v->name }} <span x-text="`(${xStatus.key_{{ $v->id }}})`"></span>
                </button>
                <span class="xxl:w-vw-[24] xxl:h-vw-[24] h-[24px] w-[24px]">
                    <svg xmlns="http://www.w3.org/2000/svg" width="100%" height="100%" viewBox="0 0 24 24" fill="none">
                        <path
                            d="M7.59691 8.10541C7.34931 7.96392 7.0451 7.96493 6.79846 8.10807C6.5518 8.25122 6.39999 8.51482 6.39999 8.8V15.2C6.39999 15.4852 6.5518 15.7488 6.79846 15.8919C7.0451 16.035 7.34931 16.0362 7.59691 15.8946L13.1969 12.6946C13.4462 12.5522 13.6 12.2871 13.6 12C13.6 11.7129 13.4462 11.4478 13.1969 11.3054L7.59691 8.10541Z"
                            fill="black" />
                        <path d="M16 16H17.6V8H16V16Z" fill="black" />
                    </svg>
                </span>
            @endforeach
        </div>
        <div class="wrap-table-manager">
            <div class="table-data" x-init="initDataTable">
                <table class="order-column border-main-1 table !border-[0] border-l-[0] border-solid" id="DataTable" x-ref="DataTable">
                    <thead class="text-white">
                        <th class="th-first saveinfosender !bg-main-1 min-w-[5rem] !px-[0.6vw] text-center text-[0.875rem] font-normal !text-white">
                            <label for="order-check-bill-all" class="inline-flex cursor-pointer text-[0.875rem]">
                                <input x-model="CheckAll" type="checkbox" name="" id="order-check-bill-all">
                                <i class="!border-main-1 bg-white">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="10" viewBox="0 0 12 10" fill="none" preserveAspectRatio="none">
                                        <path d="M1.75 4.9999L4.58 7.8299L10.25 2.16992" class="stroke-main-1" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"></path>
                                    </svg>
                                </i>
                            </label>
                            STT
                        </th>
                        @if (request()->userLogin()->hasAnyRole([ADMIN, MANAGER]))
                            @component('manager.thead.theadadmin')
                            @endcomponent
                        @endif
                        @if (request()->userLogin()->hasRole(KETOAN))
                            @component('manager.thead.theadketoan')
                            @endcomponent
                        @endif
                        @if (request()->userLogin()->hasRole(SALE))
                            @component('manager.thead.theadsale')
                            @endcomponent
                        @endif
                        @if (request()->userLogin()->hasRole(CS))
                            @component('manager.thead.theadcs')
                            @endcomponent
                        @endif
                        @if (request()->userLogin()->hasRole(OPS))
                            @component('manager.thead.theadops')
                            @endcomponent
                        @endif
                        @if (request()->userLogin()->hasRole(CTV))
                            @component('manager.thead.theadctv')
                            @endcomponent
                        @endif
                    </thead>
                </table>
            </div>
        </div>
        <template x-teleport="body">
            @include('manager.modal.boloc')
        </template>
        <template x-teleport="body">
            @include('manager.modal.xacnhanthanhtoan')
        </template>
        <template x-teleport="body">
            @include('manager.modal.xuathang')
        </template>
        <template x-teleport="body">
            @include('manager.modal.huydonhang')
        </template>
        <template x-teleport="body">
            @include('manager.modal.xoadonhang')
        </template>
        <template x-teleport="body">
            @include('manager.modal.departed')
        </template>
        <template x-teleport="body">
            @include('manager.modal.viewpayment')
        </template>
        <template x-teleport="body">
            @include('manager.modal.addcongno')
        </template>
        <div class="modal fade" id="NotesModal" tabindex="-1" aria-labelledby="NotesModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content" id="load-content-notes">

                </div>
            </div>
        </div>
        <template x-teleport="body">
            <div class="modal fade" id="ModalCVCK" tabindex="-1" aria-labelledby="ModalCVCKLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-body">
                            <div class="title-cvck flex items-center justify-between">
                                <h5 class="text-main-1">Vui lòng chọn</h5>
                                <button type="button" class="xxl:w-vw-[24] xxl:h-vw-[24] h-[24px] w-[24px]" data-bs-toggle="modal" data-bs-target="#ModalCVCK">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="100%" height="100%" viewBox="0 0 14 14" fill="none">
                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                            d="M0.29289 0.29289C0.68342 -0.09763 1.31658 -0.09763 1.70711 0.29289L7 5.5858L12.2929 0.29289C12.6834 -0.09763 13.3166 -0.09763 13.7071 0.29289C14.0976 0.68342 14.0976 1.31658 13.7071 1.70711L8.4142 7L13.7071 12.2929C14.0976 12.6834 14.0976 13.3166 13.7071 13.7071C13.3166 14.0976 12.6834 14.0976 12.2929 13.7071L7 8.4142L1.70711 13.7071C1.31658 14.0976 0.68342 14.0976 0.29289 13.7071C-0.09763 13.3166 -0.09763 12.6834 0.29289 12.2929L5.5858 7L0.29289 1.70711C-0.09763 1.31658 -0.09763 0.68342 0.29289 0.29289Z"
                                            fill="black" />
                                    </svg>
                                </button>
                            </div>
                            <div class="select-cvck flex items-center gap-x-[.3125rem]">
                                <button type="button" @click="confirmCVCK(true)">
                                    <span>CÓ CVCK</span>
                                </button>
                                <button type="button" @click="confirmCVCK(false)">
                                    <span>KHÔNG</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </template>
    </div>
    @push('scripts')
        <script>
            var tableConfig = {
                processing: false,
                serverSide: true,
                "ordering": false,
                "lengthChange": false,
                fixedColumns: {
                    left: 2,
                    right: 0
                },
                scrollCollapse: true,
                scrollX: true
            };

            function DataTableManager() {
                return {
                    xLength: 10,
                    keywords: '',
                    table: null,
                    xListSelect: [],
                    CheckAll: false,
                    statusActive: 0,
                    disblePayment_KH: true,
                    disblePayment_NCC: true,
                    disbleXuatHang: true,
                    disbleXoa: true,
                    disbleHuy: true,
                    disbleDebit: true,
                    disabledCongNo: true,
                    x_payment: '',
                    modal: null,
                    xStatus: @json($statusBillChange),
                    baseUrl: '{{ request()->root() }}',
                    initDataTable() {
                        const root = this;
                        tableConfig.language = {
                            url: BASE + 'assets/datatables/vi.json',
                        };
                        this.$nextTick(() => {
                            tableConfig.ajax = {
                                'url': '{{ url('api.order', ['method' => 'load-manager']) }}',
                                'type': 'POST',
                                'data': function(d) {
                                    d.length = root.xLength;
                                    d.keywords = root.keywords;
                                    d.fromdate = document.getElementById('chontungay').value;
                                    d.todate = document.getElementById('toingay').value;
                                    d.idbillstatus = document.getElementById('id_bill').value;
                                    d.kiemhang = document.getElementById('kiemhang_status').value;
                                    d.payment_khachhang = document.getElementById('payment_khachhang').value;
                                    d.payment_ncc = document.getElementById('payment_ncc').value;
                                    d.id_chinhanh = document.getElementById('id_chinhanh').value;
                                    d.id_daily = document.getElementById('id_daily').value;
                                    d.id_dichvu = document.getElementById('id_dichvu').value;
                                    d.id_sale = document.getElementById('id_sale').value;
                                    d.id_ctv = document.getElementById('id_ctv').value;
                                    const elCongNo = document.getElementById('id_congno');
                                    d.id_congno = elCongNo ? elCongNo.value : 0;
                                    const elTaiHang = document.getElementById('id_taihang');
                                    d.id_taihang = elTaiHang ? elTaiHang.value : 0;
                                },
                                beforeSend: function() {
                                    holdonCustomOpen();
                                },
                                "dataSrc": function(json) {
                                    root.statusActive = document.getElementById('id_bill').value;
                                    root.xStatus = json.statusCounts;
                                    if (document.getElementById('id_ctv').value != '' && document
                                        .getElementById('id_ctv').value != 0) {
                                        root.disbleDebit = false;
                                    } else {
                                        root.disbleDebit = true;
                                    }
                                    if (document.getElementById('payment_khachhang').value ==
                                        {{ DA_NHAP_CUOC_BAN }} || document.getElementById('payment_khachhang')
                                        .value ==
                                        {{ DA_CHOT_CONG_NO }}) {
                                        root.disblePayment_KH = false;
                                    } else {
                                        root.disblePayment_KH = true;
                                    }
                                    if (document.getElementById('payment_ncc').value ==
                                        {{ CHUA_THANH_TOAN_NCC }}) {
                                        root.disblePayment_NCC = false;
                                    } else {
                                        root.disblePayment_NCC = true;
                                    }
                                    if (document.getElementById('id_bill').value ==
                                        {{ DA_NHAN_HANG }}) {
                                        root.disbleXuatHang = false;
                                    } else {
                                        root.disbleXuatHang = true;
                                    }
                                    if (document.getElementById('id_bill').value ==
                                        {{ HUY }}) {
                                        root.disbleXoa = false;
                                    } else {
                                        root.disbleXoa = true;
                                    }
                                    if (document.getElementById('id_bill').value ==
                                        {{ MOI_TAO }} || document.getElementById('id_bill').value ==
                                        {{ DA_XAC_NHAN }}) {
                                        root.disbleHuy = false;
                                    } else {
                                        root.disbleHuy = true;
                                    }
                                    if (document.getElementById('payment_khachhang').value ==
                                        {{ DA_CHOT_CUOC_BAN }}) {
                                        root.disabledCongNo = false;
                                    } else {
                                        root.disabledCongNo = true;
                                    }
                                    root.xListSelect = [];
                                    root.CheckAll = false;
                                    return json.data;
                                },
                                complete: function() {
                                    holdonClose();
                                }
                            };
                            tableConfig.columns = columns_table;
                            tableConfig.pageLength = this.xLength;
                            this.table = new DataTable(this.$refs.DataTable, tableConfig);
                        });
                        this.$watch('xLength', (value) => {
                            this.table.page.len(value).draw();
                        });
                        this.$watch('CheckAll', value => {
                            if (value) {
                                document.querySelectorAll('input.check_all_input').forEach((el) => {
                                    el.checked = true;
                                    this.xListSelect = Array.from(document.querySelectorAll(
                                        'input.check_all_input:checked')).map((el) => el.value);
                                });
                            } else {
                                document.querySelectorAll('input.check_all_input').forEach((el) => {
                                    el.checked = false;
                                    this.xListSelect = [];
                                });
                            }
                        });
                    },
                    AddOrderToDebit() {
                        if (this.xListSelect.length == 0) {
                            Toastify({
                                text: "Vui lòng chọn đơn hàng để thêm vào công nợ",
                                duration: 2500,
                                newWindow: false,
                                close: true,
                                gravity: "top",
                                position: "right",
                                className: "!flex items-center gap-x-[0.5rem]",
                                stopOnFocus: true,
                                style: {
                                    background: "var(--color-alert)",
                                },
                                offset: {
                                    x: 8,
                                    y: 1,
                                },
                            }).showToast();
                            return;
                        }
                        this.openModal('AddDebitModal');
                    },
                    confirmCVCK(cvck = false) {
                        const idBill = this.xListSelect[0];
                        const newUrl = this.baseUrl + '/print/bill/' + idBill + '?cvck=' + (cvck ? 1 : 0);
                        this.xListSelect = [];
                        this.modal.hide();
                        this.$store.globalFunc.printBtn(newUrl);
                    },
                    openModal(modal) {
                        this.modal = new bootstrap.Modal(document.getElementById(modal));
                        this.modal.show();
                    },
                    async UpdateStatusPayment(type) {
                        this.modal.hide();
                        holdonCustomOpen();
                        const data = await fetch('{{ url('api.order', ['method' => 'update-status-payment']) }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json'
                            },
                            body: JSON.stringify({
                                list_id: this.xListSelect,
                                payment_type: type,
                            })
                        });
                        const response = await data.json();
                        this.xListSelect = [];
                        this.CheckAll = false;
                        this.table.ajax.reload();
                        holdonClose();
                    },
                    async UpdateStatusXuatHang() {
                        this.modal.hide();
                        holdonCustomOpen();
                        const data = await fetch('{{ url('api.order', ['method' => 'update-xuat-hang']) }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json'
                            },
                            body: JSON.stringify({
                                list_id: this.xListSelect,
                            })
                        });
                        const response = await data.json();
                        this.xListSelect = [];
                        this.CheckAll = false;
                        this.table.ajax.reload();
                        holdonClose();
                    },
                    async UpdateStatusHuyDonHang() {
                        this.modal.hide();
                        holdonCustomOpen();
                        const data = await fetch('{{ url('api.order', ['method' => 'update-huy-don-hang']) }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json'
                            },
                            body: JSON.stringify({
                                list_id: this.xListSelect,
                            })
                        });
                        const response = await data.json();
                        this.xListSelect = [];
                        this.CheckAll = false;
                        this.table.ajax.reload();
                        holdonClose();
                    },
                    async UpdateStatusXoaDonHang() {
                        this.modal.hide();
                        holdonCustomOpen();
                        const data = await fetch('{{ url('api.order', ['method' => 'update-xoa-don-hang']) }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json'
                            },
                            body: JSON.stringify({
                                list_id: this.xListSelect,
                            })
                        });
                        const response = await data.json();
                        this.xListSelect = [];
                        this.CheckAll = false;
                        this.table.ajax.reload();
                        holdonClose();
                    },
                    search() {
                        this.table.ajax.reload();
                        this.$dispatch('closemodal');
                    },
                    async exportDebit() {
                        holdonCustomOpen();
                        const id_ctv = document.getElementById('id_ctv').value;
                        const list_id = this.xListSelect;
                        const fromDate = document.getElementById('chontungay').value;
                        const toDate = document.getElementById('toingay').value;
                        const company = window.tomSelectInstances['id_ctv'].getOption(window.tomSelectInstances['id_ctv']
                            .getValue()).textContent;
                        const formattedFromDate = fromDate.replace(/\//g, '');
                        const formattedToDate = toDate.replace(/\//g, '');
                        const name_file = 'DEBT_' + formattedFromDate + '-' + formattedToDate + '_' + company;
                        try {
                            const blob = await this.$store.globalFunc.ExportExcel({
                                id_ctv: id_ctv,
                                list_id: list_id,
                            }, 'xuat-debit');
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
                        } finally {
                            holdonClose();
                        }
                    },
                    async exportDebitCaNhan(id_order, id_ctv, company) {
                        holdonCustomOpen();
                        const name_file = 'DEBT_' + company;
                        try {
                            const blob = await this.$store.globalFunc.ExportExcel({
                                id_ctv: id_ctv,
                                id_order: id_order,
                            }, 'xuat-debit-ca-nhan');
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
                        } finally {
                            holdonClose();
                        }
                    },
                    async exportReport() {
                        holdonCustomOpen();
                        const fromDate = document.getElementById('chontungay').value;
                        const toDate = document.getElementById('toingay').value;
                        const billstatus = document.getElementById('id_bill').value;
                        const payment_khachhang = document.getElementById('payment_khachhang').value;
                        const payment_ncc = document.getElementById('payment_ncc').value;
                        const id_chinhanh = document.getElementById('id_chinhanh').value;
                        const id_daily = document.getElementById('id_daily').value;
                        const id_dichvu = document.getElementById('id_dichvu').value;
                        const id_sale = document.getElementById('id_sale').value;
                        const id_ctv = document.getElementById('id_ctv').value;
                        try {
                            const date = new Date();
                            const formattedDate =
                                `${date.getFullYear()}/${(date.getMonth() + 1).toString().padStart(2, '0')}/${date.getDate().toString().padStart(2, '0')}`;
                            const blob = await this.$store.globalFunc.ExportExcel({
                                fromDate: fromDate,
                                toDate: toDate,
                                billstatus: billstatus,
                                payment_khachhang: payment_khachhang,
                                payment_ncc: payment_ncc,
                                id_chinhanh: id_chinhanh,
                                id_daily: id_daily,
                                id_dichvu: id_dichvu,
                                id_sale: id_sale,
                                id_ctv: id_ctv,
                            }, 'xuat-report');

                            const url = window.URL.createObjectURL(blob);
                            const a = document.createElement('a');
                            a.href = url;
                            a.download = (fromDate.replace(/\//g, '')) + `_` + (toDate.replace(/\//g, '')) +
                                `_{{ strtolower(request()->userLogin()->role()->name) }}_VAU_${formattedDate.replace(/\//g, '')}.xlsx`;
                            document.body.appendChild(a);
                            a.click();
                            a.remove();
                            window.URL.revokeObjectURL(url);
                        } catch (error) {
                            console.error('Error exporting report:', error);
                        } finally {
                            holdonClose();
                        }
                    }
                }
            }
        </script>
    @endpush
@endsection
