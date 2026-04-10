@extends('layout')
@section('content')
    <div class="wraper-create-order w-full">
        <div class="header-detail flex items-center">
            <div class="title-donhang">
                <h2>Thống kê</h2>
            </div>
        </div>
        <div class="box-thongke-top grid grid-cols-3 gap-x-[1.25rem]">
            <div class="box-thongke-item">
                <div class="title-thongke">
                    <p>Doanh thu</p>
                    <a href="javascript:;" data-bs-toggle="modal" data-bs-target="#exampleModalSearch">
                        Lọc dữ liệu thống kê
                        <span>
                            <svg width="30" height="30" viewBox="0 0 30 30" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M10.5 30H19.5C27 30 30 27 30 19.5V10.5C30 3 27 0 19.5 0H10.5C3 0 0 3 0 10.5V19.5C0 27 3 30 10.5 30Z" class="fill-main-1" />
                                <path
                                    d="M22 6H8C6.89543 6 6 6.89543 6 8V9.17157C6 9.70201 6.21071 10.2107 6.58579 10.5858L12.4142 16.4142C12.7893 16.7893 13 17.298 13 17.8284V23V23.2857C13 23.9183 13.7649 24.2351 14.2122 23.7878L15 23L16.4142 21.5858C16.7893 21.2107 17 20.702 17 20.1716V17.8284C17 17.298 17.2107 16.7893 17.5858 16.4142L23.4142 10.5858C23.7893 10.2107 24 9.70201 24 9.17157V8C24 6.89543 23.1046 6 22 6Z"
                                    stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>

                        </span>
                    </a>
                </div>
                <div class="body-thongke-item">
                    <div class="box-all-count flex items-center justify-between">
                        <div class="box-all-l">
                            <p>Tổng đơn hàng</p>
                            <p class="count">{{ $tongsodon }}</p>
                        </div>
                        <div class="box-all-r">
                            <p class="!mb-[1rem] flex justify-end">
                                <span class="flex w-[2.25rem] items-center justify-end">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="100%" height="100%" viewBox="0 0 36 36" fill="none">
                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                            d="M10.2889 1.87501C10.3336 1.87501 10.3788 1.87503 10.4246 1.87503L10.4801 1.87501C11.0073 1.87498 11.3465 1.87497 11.6781 1.90597C13.0309 2.03248 14.3177 2.54296 15.3879 3.37503H24.75C24.7794 3.37503 24.8083 3.37501 24.8368 3.37501C25.4499 3.37491 25.8673 3.37485 26.2342 3.42315C28.7583 3.75546 30.7446 5.74168 31.0768 8.26581C31.0894 8.36095 31.0987 8.45949 31.1055 8.56396C31.5217 8.75368 31.9072 8.99901 32.2615 9.31777C32.4091 9.45048 32.5495 9.59091 32.6823 9.73846C33.4747 10.6195 33.8133 11.6919 33.972 12.954C34.125 14.1718 34.125 15.7111 34.125 17.6205V21.0846C34.125 23.8413 34.125 26.0247 33.8953 27.7335C33.6589 29.4922 33.1606 30.9156 32.0382 32.0382C30.9156 33.1606 29.4922 33.6589 27.7335 33.8953C26.0247 34.125 23.8413 34.125 21.0846 34.125H14.9154C12.1588 34.125 9.97531 34.125 8.26648 33.8953C6.50785 33.6589 5.08443 33.1606 3.96189 32.0382C2.83935 30.9156 2.34117 29.4922 2.10472 27.7335C1.87498 26.0247 1.875 23.8413 1.87503 21.0846V10.4246C1.87503 10.3788 1.87501 10.3336 1.87501 10.2889C1.87485 9.09507 1.87473 8.33527 1.99855 7.67902C2.54235 4.79682 4.79682 2.54235 7.67902 1.99855C8.33527 1.87473 9.09507 1.87485 10.2889 1.87501ZM28.7211 7.99152C28.3342 6.75435 27.2598 5.82759 25.9405 5.6539C25.7397 5.62744 25.4824 5.62503 24.75 5.62503H17.7169C18.6813 6.58362 19.1188 6.98397 19.6152 7.26007C19.9422 7.44201 20.289 7.58569 20.649 7.68828C21.2689 7.86499 21.9486 7.87503 23.7426 7.87503H24.3795C26.1229 7.875 27.5577 7.87498 28.7211 7.99152ZM10.4246 4.12503C9.04968 4.12503 8.51809 4.12993 8.09619 4.20954C6.12415 4.58161 4.58161 6.12415 4.20954 8.09619C4.12993 8.51809 4.12503 9.04968 4.12503 10.4246V21C4.12503 23.8602 4.12741 25.8922 4.33467 27.4338C4.53756 28.9429 4.91806 29.8123 5.55288 30.4471C6.18769 31.0819 7.05717 31.4625 8.5663 31.6654C10.1078 31.8726 12.1398 31.875 15 31.875H21C23.8602 31.875 25.8922 31.8726 27.4338 31.6654C28.9429 31.4625 29.8123 31.0819 30.4471 30.4471C31.0819 29.8123 31.4625 28.9429 31.6654 27.4338C31.8726 25.8922 31.875 23.8602 31.875 21V17.6968C31.875 15.6931 31.8729 14.2957 31.7395 13.2347C31.6096 12.2017 31.3711 11.6453 31.0093 11.2431C30.9297 11.1546 30.8455 11.0703 30.7569 10.9907C30.3547 10.6289 29.7984 10.3904 28.7653 10.2605C27.7042 10.1271 26.307 10.125 24.3031 10.125H23.7426C23.6868 10.125 23.6317 10.125 23.5773 10.125C22.0053 10.1254 20.9916 10.1256 20.0322 9.85209C19.5061 9.70216 18.9991 9.49216 18.5212 9.22624C17.6494 8.7412 16.9327 8.02425 15.8214 6.91249C15.783 6.87397 15.744 6.83499 15.7045 6.79552L14.8791 5.97013C14.4542 5.54523 14.2917 5.38426 14.126 5.24689C13.371 4.62109 12.445 4.2375 11.4686 4.14619C11.2543 4.12615 11.0256 4.12503 10.4246 4.12503ZM18.375 15C18.375 14.3787 18.8787 13.875 19.5 13.875H27C27.6213 13.875 28.125 14.3787 28.125 15C28.125 15.6213 27.6213 16.125 27 16.125H19.5C18.8787 16.125 18.375 15.6213 18.375 15Z"
                                            fill="black" />
                                    </svg>
                                </span>
                            </p>
                            <p class="mb-0 hidden items-center justify-end gap-x-[0.4rem] text-[1rem] text-[#008C25]">
                                <span>+11,01%</span>
                                <span>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                        <path
                                            d="M21 7L14.21 13.79C14.117 13.8837 14.0064 13.9581 13.8846 14.0089C13.7627 14.0597 13.632 14.0858 13.5 14.0858C13.368 14.0858 13.2373 14.0597 13.1154 14.0089C12.9936 13.9581 12.883 13.8837 12.79 13.79L10.21 11.21C10.117 11.1163 10.0064 11.0419 9.88458 10.9911C9.76272 10.9403 9.63201 10.9142 9.5 10.9142C9.36799 10.9142 9.23728 10.9403 9.11542 10.9911C8.99356 11.0419 8.88296 11.1163 8.79 11.21L3 17"
                                            stroke="#008C25" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                        <path d="M21 11V7H17" stroke="#008C25" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </span>
                            </p>
                        </div>
                    </div>
                    <hr>
                    <div>
                        <ul class="m-0 p-0">
                            <li class="flex items-center justify-between gap-x-[1rem]">
                                <div class="line-order flex w-[13.4375rem] items-center gap-x-[.8125rem]">
                                    <span class="inline-block !border-[#008C25]"></span>
                                    <p class="mb-0 text-[1rem] font-semibold text-[#008C25]">Doanh thu:</p>
                                </div>
                                <div class="total-price">
                                    <p class="mb-0 text-[1rem] text-[#7C7C7C]">
                                        {{ number_format($tongdoanhthu, 0, ',', '.') }} đ</p>
                                </div>
                                <div class="total-order">
                                    <p class="mb-0 rounded-[.3125rem] bg-[#008C25]/10 px-[1.6875rem] py-[.3125rem] text-[1rem] font-semibold text-[#008C25]">
                                        {{ $tongdonco_cuocban }} đơn hàng</p>
                                </div>
                            </li>
                            <hr class="!my-[.625rem]">
                            <li class="flex items-center justify-between gap-x-[1rem]">
                                <div class="line-order flex w-[13.4375rem] items-center gap-x-[.8125rem]">
                                    <span class="inline-block !border-[#FCAC00]"></span>
                                    <p class="mb-0 text-[1rem] font-semibold text-[#FCAC00]">Phụ phí:</p>
                                </div>
                                <div class="total-price">
                                    <p class="mb-0 text-[1rem] text-[#7C7C7C]">
                                        {{ number_format($tongphuphi, 0, ',', '.') }} đ</p>
                                </div>
                                <div class="total-order">
                                    <p class="mb-0 rounded-[.3125rem] bg-[#FCAC00]/10 px-[1.6875rem] py-[.3125rem] text-[1rem] font-semibold text-[#FCAC00]">
                                        {{ $tongdonco_phuphi }} đơn hàng</p>
                                </div>
                            </li>
                            <hr class="!my-[.625rem]">
                            <li class="flex items-center justify-between gap-x-[1rem]">
                                <div class="line-order flex w-[13.4375rem] items-center gap-x-[.8125rem]">
                                    <span class="inline-block !border-[#A60000]"></span>
                                    <p class="mb-0 text-[1rem] font-semibold text-[#A60000]">Chưa thanh toán:</p>
                                </div>
                                <div class="total-price">
                                    <p class="mb-0 text-[1rem] text-[#7C7C7C]">
                                        {{ number_format($tongdoanhthu_chuathanhtoan, 0, ',', '.') }} đ</p>
                                </div>
                                <div class="total-order">
                                    <p class="mb-0 rounded-[.3125rem] bg-[#A60000]/10 px-[1.6875rem] py-[.3125rem] text-[1rem] font-semibold text-[#A60000]">
                                        {{ $tongdon_chuathanhtoan }} đơn hàng</p>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-[1.25rem]">
                <div class="box-thongke-item flex flex-col justify-between">
                    <div class="title-thongke">
                        <p>Cân nặng</p>
                    </div>
                    <div class="body-thongke-item relative flex-1 rounded-[.625rem] bg-[#F9FF99]/[0.5] p-[.625rem] pt-[2.125rem]">
                        <span class="icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="100%" height="100%" viewBox="0 0 22 22" fill="none">
                                <g clip-path="url(#clip0_2453_10717)">
                                    <path
                                        d="M19.5937 0.000183105H2.40634C1.07693 0.000483887 0.00034375 1.07711 0 2.40652V19.5935C0.00034375 20.9229 1.07693 21.9995 2.40634 21.9999H19.5937C20.9231 21.9995 21.9997 20.923 22 19.5935V2.40652C21.9997 1.07711 20.9231 0.000483887 19.5937 0.000183105ZM20.625 19.5935C20.6247 19.8805 20.5105 20.134 20.3228 20.3226C20.1342 20.5103 19.8807 20.6245 19.5937 20.6248H2.40634C2.1193 20.6245 1.86583 20.5103 1.6772 20.3226C1.48955 20.134 1.37543 19.8805 1.37509 19.5935V2.40652C1.37543 2.11949 1.48955 1.86601 1.6772 1.67704C1.86583 1.48974 2.1193 1.37557 2.40634 1.37527H19.5937C19.8807 1.37557 20.1342 1.48974 20.3228 1.67704C20.5105 1.86601 20.6247 2.11949 20.625 2.40652V19.5935H20.625Z"
                                        fill="black" />
                                    <path
                                        d="M5.50098 5.1176L6.63497 8.41687H11.639L12.3416 5.49727L12.7686 5.58454L13.1953 5.67112L12.7357 8.41682H15.3659L16.4999 5.11755C14.8939 4.14977 13.0127 3.59216 11.0008 3.59216C8.98858 3.59216 7.10698 4.14977 5.50098 5.1176Z"
                                        fill="black" />
                                </g>
                                <defs>
                                    <clipPath id="clip0_2453_10717">
                                        <rect width="22" height="22" fill="white" />
                                    </clipPath>
                                </defs>
                            </svg>
                        </span>
                        <div class="info-payment-thongke">
                            <p class="mb-0 flex items-center justify-start gap-x-[1rem]">
                                <span class="inline-block text-[1.5rem] font-medium text-black">{{ $tongcannang_bandau }}
                                </span>
                                <span class="inline-block text-[1rem] font-medium text-black">KG</span>
                            </p>
                            <p class="mb-0 flex items-center justify-start gap-x-[1rem]">
                                <span class="inline-block text-[1.5rem] font-medium text-[#008C25]">{{ $tongcannang_tinhphi }}
                                </span>
                                <span class="inline-block text-[1rem] font-medium text-[#008C25]">KG</span>
                            </p>
                        </div>
                    </div>
                </div>
                <div class="box-thongke-item flex flex-col justify-between">
                    <div class="title-thongke">
                        <p>Hoa hồng Sale</p>
                    </div>
                    <div class="body-thongke-item relative flex-1 rounded-[.625rem] bg-[#FFE9E9]/[0.5] p-[.625rem] pt-[2.125rem]">
                        <span class="icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="100%" height="100%" viewBox="0 0 24 24" fill="none">
                                <path d="M9 15L15 9" stroke="black" stroke-width="1.5" stroke-linecap="round" />
                                <path d="M15.5 14.5C15.5 15.0523 15.0523 15.5 14.5 15.5C13.9477 15.5 13.5 15.0523 13.5 14.5C13.5 13.9477 13.9477 13.5 14.5 13.5C15.0523 13.5 15.5 13.9477 15.5 14.5Z" fill="black" />
                                <path d="M10.5 9.5C10.5 10.0523 10.0523 10.5 9.5 10.5C8.94772 10.5 8.5 10.0523 8.5 9.5C8.5 8.94772 8.94772 8.5 9.5 8.5C10.0523 8.5 10.5 8.94772 10.5 9.5Z" fill="black" />
                                <path
                                    d="M2 12C2 7.28595 2 4.92893 3.46447 3.46447C4.92893 2 7.28595 2 12 2C16.714 2 19.0711 2 20.5355 3.46447C22 4.92893 22 7.28595 22 12C22 16.714 22 19.0711 20.5355 20.5355C19.0711 22 16.714 22 12 22C7.28595 22 4.92893 22 3.46447 20.5355C2 19.0711 2 16.714 2 12Z"
                                    stroke="black" stroke-width="1.5" />
                            </svg>
                        </span>
                        <div class="info-payment-thongke">
                            <p class="mb-0 flex items-center justify-start gap-x-[1rem]">
                                <span class="inline-block text-[1.5rem] font-medium text-black">{{ number_format($tong_hhkd, 0, ',', '.') }}
                                </span>
                            </p>
                            <p class="mb-0 flex items-center justify-start gap-x-[1rem]">
                                <span class="inline-block text-[1.5rem] font-medium text-[#A60000]">{{ !empty($tong_hhkd) && !empty($tongdoanhthu) ? round((@$tong_hhkd / @$tongdoanhthu) * 100, 2) : 0 }}%
                                </span>
                            </p>
                        </div>
                    </div>
                </div>
                <div class="box-thongke-item flex flex-col justify-between">
                    <div class="title-thongke">
                        <p>Tổng thuế</p>
                    </div>
                    <div class="body-thongke-item relative flex-1 rounded-[.625rem] bg-[#FFE7A8]/[0.5] p-[.625rem] pt-[2.125rem]">
                        <span class="icon">
                            <svg width="100%" height="100%" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M3.28409 9.19602V8.18182H8.0625V9.19602H6.28125V14H5.06534V9.19602H3.28409ZM9.14134 14H7.82315L9.83168 8.18182H11.4169L13.4226 14H12.1044L10.647 9.51136H10.6016L9.14134 14ZM9.05895 11.7131H12.1726V12.6733H9.05895V11.7131ZM15.2763 8.18182L16.4496 10.1648H16.495L17.674 8.18182H19.0632L17.2876 11.0909L19.103 14H17.6882L16.495 12.0142H16.4496L15.2564 14H13.8473L15.6683 11.0909L13.8814 8.18182H15.2763Z"
                                    fill="black" />
                                <path
                                    d="M1 11C1 6.28595 1 3.92893 2.46447 2.46447C3.92893 1 6.28595 1 11 1C15.714 1 18.0711 1 19.5355 2.46447C21 3.92893 21 6.28595 21 11C21 15.714 21 18.0711 19.5355 19.5355C18.0711 21 15.714 21 11 21C6.28595 21 3.92893 21 2.46447 19.5355C1 18.0711 1 15.714 1 11Z"
                                    stroke="black" stroke-width="1.5" />
                            </svg>
                        </span>
                        <div class="info-payment-thongke">
                            <p class="mb-0 flex items-center justify-start gap-x-[1rem]">
                                <span class="inline-block text-[1.5rem] font-medium text-black">{{ number_format($tong_vat, 0, ',', '.') }}
                                    đ
                                </span>
                            </p>
                            <p class="mb-0 flex items-center justify-start gap-x-[1rem]">
                                <span class="inline-block text-[1.5rem] font-medium text-[#A60000]">{{ !empty($tong_vat) && !empty($tongdoanhthu) ? round((@$tong_vat / @$tongdoanhthu) * 100, 2) : 0 }}%
                                </span>
                            </p>
                        </div>
                    </div>
                </div>
                <div class="box-thongke-item flex flex-col justify-between">
                    <div class="title-thongke">
                        <p>Lợi nhuận</p>
                    </div>
                    <div class="body-thongke-item relative flex-1 rounded-[.625rem] bg-[#DFFFC8]/[0.5] p-[.625rem] pt-[2.125rem]">
                        <div class="info-payment-thongke">
                            <p class="mb-0 flex items-center justify-start gap-x-[1rem]">
                                <span class="inline-block text-[1.5rem] font-medium text-black">{{ number_format($tong_loinhuan, 0, ',', '.') }}
                                </span>
                            </p>
                            <p class="mb-0 flex items-center justify-start gap-x-[1rem]">
                                <span class="inline-block text-[1.5rem] font-medium text-[#008C25]">{{ !empty($tong_loinhuan) && !empty($tongdoanhthu) ? round((@$tong_loinhuan / @$tongdoanhthu) * 100, 2) : 0 }}%
                                </span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="box-thongke-item">
                <div class="title-thongke">
                    <p>Thông báo mới</p>
                    <a href="{{ url('viewNotification') }}">
                        Xem tất cả
                    </a>
                </div>
                <div class="list-thongbao">
                    <div class="thongbao-table">
                        <div class="heading-thongbao">
                            <p class="w-[40%]">Tiêu đề</p>
                            <p class="w-[22%] text-center">Người tạo</p>
                            <p class="w-[15%] text-right">Thời gian</p>
                            <p class="w-[15%] text-right">Loại</p>
                        </div>
                        <div class="body-thongbao">
                            @foreach ($listThongbao as $item)
                                <div x-data @click="$store.globalFunc.LoadModalThongBao({{ $item->id }},'OpenPopupThongBao')" class="row-thongbao flex items-center justify-between py-[0.5rem] odd:bg-[#D5D5D5]/20 even:bg-[#D5D5D5]/10">
                                    <p class="!text-main-1 line-clamp-1 w-[40%]">
                                        {{ $item->name }}{{ $item->name }}{{ $item->name }}{{ $item->name }}</p>
                                    <p class="flex w-[22%] items-center justify-center gap-x-[0.2rem] text-center">
                                        <span>
                                            <img src="{{ assets('assets/images/thongbao_' . $item->user->roles()->first()->name . '.svg') }}" alt="Thông báo">
                                        </span>
                                        <i class="not-italic text-black">{{ $item->user->fullname }}</i>
                                    </p>
                                    <p class="w-[15%] text-right">{{ date('d/m/Y', strtotime($item->created_at)) }}
                                    </p>
                                    <p class="flex w-[15%] items-center justify-end gap-x-[0.4rem] text-center">
                                        @if ($item->khachhang == 1 && request()->userLogin()->hasAnyRole([ADMIN, CTV]))
                                            <span>
                                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <g clip-path="url(#clip0_2441_11646)">
                                                        <rect width="24" height="24" rx="4" fill="#FCAC00" />
                                                        <path
                                                            d="M19.8174 16.9893C19.2997 16.5277 18.8464 15.9986 18.4698 15.4161C18.0586 14.6121 17.8122 13.7341 17.745 12.8336V10.1812C17.7485 8.76677 17.2354 7.39972 16.3021 6.3369C15.3688 5.27408 14.0795 4.58865 12.6765 4.4094V3.71678C12.6765 3.52668 12.601 3.34436 12.4666 3.20994C12.3321 3.07552 12.1498 3 11.9597 3C11.7696 3 11.5873 3.07552 11.4529 3.20994C11.3185 3.34436 11.243 3.52668 11.243 3.71678V4.42013C9.85249 4.61231 8.57878 5.30188 7.65773 6.36113C6.73669 7.42038 6.23073 8.77753 6.23356 10.1812V12.8336C6.16631 13.7341 5.91988 14.6121 5.50872 15.4161C5.13873 15.9972 4.69272 16.5263 4.18255 16.9893C4.12528 17.0396 4.07938 17.1015 4.0479 17.1709C4.01643 17.2404 4.0001 17.3157 4 17.3919V18.1221C4 18.2645 4.05657 18.4011 4.15726 18.5018C4.25795 18.6025 4.39451 18.6591 4.53691 18.6591H19.4631C19.6055 18.6591 19.7421 18.6025 19.8427 18.5018C19.9434 18.4011 20 18.2645 20 18.1221V17.3919C19.9999 17.3157 19.9836 17.2404 19.9521 17.1709C19.9206 17.1015 19.8747 17.0396 19.8174 16.9893ZM5.11678 17.5852C5.61633 17.1027 6.05616 16.5619 6.42685 15.9745C6.94476 15.0035 7.24694 13.9321 7.31275 12.8336V10.1812C7.29146 9.55197 7.39701 8.92487 7.62311 8.33727C7.84922 7.74967 8.19125 7.21358 8.62886 6.76091C9.06646 6.30825 9.59068 5.94828 10.1703 5.70243C10.7499 5.45658 11.3731 5.32988 12.0027 5.32988C12.6323 5.32988 13.2555 5.45658 13.8351 5.70243C14.4147 5.94828 14.9389 6.30825 15.3765 6.76091C15.8141 7.21358 16.1562 7.74967 16.3823 8.33727C16.6084 8.92487 16.7139 9.55197 16.6926 10.1812V12.8336C16.7584 13.9321 17.0606 15.0035 17.5785 15.9745C17.9492 16.5619 18.389 17.1027 18.8886 17.5852H5.11678Z"
                                                            fill="white" />
                                                        <path
                                                            d="M12.0268 20.4523C12.365 20.4445 12.6896 20.3174 12.9431 20.0933C13.1966 19.8693 13.3627 19.5628 13.4121 19.2281H10.5879C10.6386 19.5719 10.8125 19.8856 11.0772 20.1108C11.3419 20.336 11.6793 20.4573 12.0268 20.4523Z"
                                                            fill="white" />
                                                    </g>
                                                    <defs>
                                                        <clipPath id="clip0_2441_11646">
                                                            <rect width="24" height="24" rx="4" fill="white" />
                                                        </clipPath>
                                                    </defs>
                                                </svg>
                                            </span>
                                        @endif
                                        @if ($item->noibo == 1 && request()->userLogin()->hasAnyRole([ADMIN, MANAGER, SALE,CS,OPS,KETOAN]))
                                            <span>
                                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <g clip-path="url(#clip0_2441_11669)">
                                                        <rect width="24" height="24" rx="4" class="fill-main-2" />
                                                        <path
                                                            d="M19.8174 16.9893C19.2997 16.5277 18.8464 15.9986 18.4698 15.4161C18.0586 14.6121 17.8122 13.7341 17.745 12.8336V10.1812C17.7485 8.76677 17.2354 7.39972 16.3021 6.3369C15.3688 5.27408 14.0795 4.58865 12.6765 4.4094V3.71678C12.6765 3.52668 12.601 3.34436 12.4666 3.20994C12.3321 3.07552 12.1498 3 11.9597 3C11.7696 3 11.5873 3.07552 11.4529 3.20994C11.3185 3.34436 11.243 3.52668 11.243 3.71678V4.42013C9.85249 4.61231 8.57878 5.30188 7.65773 6.36113C6.73669 7.42038 6.23073 8.77753 6.23356 10.1812V12.8336C6.16631 13.7341 5.91988 14.6121 5.50872 15.4161C5.13873 15.9972 4.69272 16.5263 4.18255 16.9893C4.12528 17.0396 4.07938 17.1015 4.0479 17.1709C4.01643 17.2404 4.0001 17.3157 4 17.3919V18.1221C4 18.2645 4.05657 18.4011 4.15726 18.5018C4.25795 18.6025 4.39451 18.6591 4.53691 18.6591H19.4631C19.6055 18.6591 19.7421 18.6025 19.8427 18.5018C19.9434 18.4011 20 18.2645 20 18.1221V17.3919C19.9999 17.3157 19.9836 17.2404 19.9521 17.1709C19.9206 17.1015 19.8747 17.0396 19.8174 16.9893ZM5.11678 17.5852C5.61633 17.1027 6.05616 16.5619 6.42685 15.9745C6.94476 15.0035 7.24694 13.9321 7.31275 12.8336V10.1812C7.29146 9.55197 7.39701 8.92487 7.62311 8.33727C7.84922 7.74967 8.19125 7.21358 8.62886 6.76091C9.06646 6.30825 9.59068 5.94828 10.1703 5.70243C10.7499 5.45658 11.3731 5.32988 12.0027 5.32988C12.6323 5.32988 13.2555 5.45658 13.8351 5.70243C14.4147 5.94828 14.9389 6.30825 15.3765 6.76091C15.8141 7.21358 16.1562 7.74967 16.3823 8.33727C16.6084 8.92487 16.7139 9.55197 16.6926 10.1812V12.8336C16.7584 13.9321 17.0606 15.0035 17.5785 15.9745C17.9492 16.5619 18.389 17.1027 18.8886 17.5852H5.11678Z"
                                                            fill="black" />
                                                        <path
                                                            d="M12.0268 20.4523C12.365 20.4445 12.6896 20.3174 12.9431 20.0933C13.1966 19.8693 13.3627 19.5628 13.4121 19.2281H10.5879C10.6386 19.5719 10.8125 19.8856 11.0772 20.1108C11.3419 20.336 11.6793 20.4573 12.0268 20.4523Z"
                                                            fill="black" />
                                                    </g>
                                                    <defs>
                                                        <clipPath id="clip0_2441_11669">
                                                            <rect width="24" height="24" rx="4" fill="black" />
                                                        </clipPath>
                                                    </defs>
                                                </svg>
                                            </span>
                                        @endif
                                    </p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="box-thongke-top mt-[1.25rem] grid grid-cols-2 gap-x-[1.25rem]">
            <div class="box-thongke-item {{ request()->userLogin()->hasRole(CTV)? 'col-span-full': '' }}">
                <div class="title-thongke">
                    <p>Quốc gia sử dụng dịch vụ</p>
                </div>
                <div class="box-thong-ke-quoc-gia">
                    <div class="table-cus">
                        <div class="heading-table-cus flex items-center">
                            <p class="w-[25%]">Tên quốc gia</p>
                            <p class="w-[13%]">SL đơn hàng</p>
                            <p class="w-[20%] text-center">Cân nặng tính phí</p>
                            <p class="w-[20%] text-center">Doanh thu</p>
                            <p class="w-[10%] text-center">Tỷ suất</p>
                            <p class="w-[12%] text-center">Tỷ lệ giao</p>
                        </div>
                        <div class="body-table-cus">
                            @foreach ($listQuocgia as $k => $item)
                                <div class="border-b border-[#E6E6E6] p-[0.3125rem_0]" x-data="{ showDichvuQuocgia: false }">
                                    <div class="row-table-cus flex items-center">
                                        <p class="flex w-[25%] items-center gap-x-[0.2rem]">
                                            <span>
                                                @include('component.image', [
                                                    'class' => 'rounded-full',
                                                    'w' => 24,
                                                    'h' => 24,
                                                    'z' => 2,
                                                    'is_watermarks' => false,
                                                    'destination' => 'news',
                                                    'image' => @$item->photo ?? '',
                                                    'alt' => @$item->name ?? '',
                                                ])
                                            </span>
                                            <i class="text-main-1 not-italic">#{{ $k + 1 }}.</i>{{ $item->namevi }}
                                        </p>
                                        <div class="w-[13%]">
                                            <div class="progress" role="progressbar" aria-label="Example with label" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100">
                                                <div class="progress-bar py-1 text-[.7rem] font-normal" style="width:{{ !empty($item->total_donhang) && !empty($tongsodon) ? ($item->total_donhang / $tongsodon) * 100 : 0 }}%">
                                                    {{ $item->total_donhang }} đơn hàng</div>
                                            </div>
                                        </div>
                                        <p class="w-[20%] text-center !text-[#8C8C8C]">{{ $item->tongcannang_tinhphi }} KG
                                        </p>
                                        <p class="!text-main-1 w-[20%] text-center font-medium">
                                            {{ number_format($item->total_cuocban, 0, ',', '.') }}</p>
                                        <p class="w-[10%] text-center">
                                            {{ $item->tysuat }}%
                                        </p>
                                        <p class="flex w-[12%] items-center justify-between gap-x-[0.4rem] text-center">
                                            <span class="flex-1 text-center">
                                                {{ $item->tylegiao }}%
                                            </span>
                                            <span class="w-[1rem] cursor-pointer" :class="showDichvuQuocgia ? 'rotate-180' : ''" @click="showDichvuQuocgia = !showDichvuQuocgia">
                                                <svg width="100%" height="100%" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                        d="M3.99805 5.99023C3.86754 6.11376 3.8676 6.31492 3.99805 6.43848L7.77148 10.0107C7.89696 10.1295 8.10064 10.1292 8.22656 10.0088L8.22754 10.0098L12.002 6.4375L12.001 6.43652C12.0671 6.37556 12.0996 6.29405 12.0996 6.21387C12.0996 6.13143 12.0647 6.04966 12.002 5.99023C11.8746 5.86966 11.6714 5.86972 11.5439 5.99023L7.99902 9.34473L4.45605 5.99023C4.3287 5.86969 4.12548 5.86981 3.99805 5.99023Z"
                                                        class="fill-main-1 stroke-main-1" stroke-width="0.2" />
                                                </svg>

                                            </span>
                                        </p>
                                    </div>
                                    <div class="box-show-dichvu-quocgia" x-show="showDichvuQuocgia" x-cloak>
                                        <div class="heading-table-dichvu flex items-center">
                                            <p class="w-[20%]">Dịch vụ</p>
                                            <p class="w-[10%]">Số lượng</p>
                                            <p class="w-[13%] text-center">Gross.W</p>
                                            <p class="w-[13%] text-center">Charged.W</p>
                                            <p class="w-[13%] text-center">Re-weight</p>
                                            <p class="w-[20%] text-center">Tiền cước</p>
                                            <p class="w-[20%] text-center">Lợi nhuận</p>
                                        </div>
                                        @php
                                            $request = request()->all();
                                            $orderBySv = \NINACORE\Models\NewsModel::whereType('dich-vu')
                                                ->with([
                                                    'orders_dich_vu' => function ($query) use ($item, $request, $FormDate, $ToDate) {
                                                        $query
                                                            ->whereRaw("JSON_UNQUOTE(JSON_EXTRACT(info_receiver, '$.country_id')) = ?", [(string) $item->id])
                                                            ->when(
                                                                request()
                                                                    ->userLogin()
                                                                    ->hasRole(SALE),
                                                                function ($q) {
                                                                    $q->where('id_sale', request()->userLogin()->id);
                                                                },
                                                            )
                                                            ->when(
                                                                request()
                                                                    ->userLogin()
                                                                    ->hasRole(CTV),
                                                                function ($q) {
                                                                    $q->where('id_ctv', request()->userLogin()->id);
                                                                },
                                                            )
                                                            ->whereBetween('created_at', [$FormDate->startOfDay(), $ToDate->endOfDay()])
                                                            ->when(!empty($request['id_chinhanh']), function ($q) use ($request) {
                                                                $q->whereRaw("JSON_UNQUOTE(dichvu->'$.id_chinhanh_nhanhang') = ?", [$request['id_chinhanh']]);
                                                            })
                                                            ->when(!empty($request['id_daily']), function ($q) use ($request) {
                                                                $q->whereRaw("JSON_UNQUOTE(dichvu->'$.id_daily') = ?", [$request['id_daily']]);
                                                            });
                                                    },
                                                ])
                                                ->get();
                                        @endphp
                                        <div class="space-y-[.625rem]">
                                            @foreach ($orderBySv as $kk => $vv)
                                                @if ($vv->orders_dich_vu->count() == 0)
                                                    @continue
                                                @endif
                                                <div class="row-table-cus flex items-center">
                                                    <p class="w-[20%] !text-black">{{ $vv->name }}</p>
                                                    <p class="w-[10%] !text-black">{{ $vv->orders_dich_vu->count() }} đơn
                                                    </p>
                                                    <p class="w-[13%] text-center !text-black">
                                                        {{ $vv->orders_dich_vu->sum('cannangttg') }} KG</p>
                                                    <p class="w-[13%] text-center !text-[#FCAC00]">
                                                        {{ $vv->orders_dich_vu->sum('cannangttc') }} KG</p>
                                                    <p class="w-[13%] text-center !text-[#A60000]">
                                                        {{ $vv->orders_dich_vu->sum('re_weight') }} KG</p>
                                                    <p class="!text-main-1 w-[20%] text-center">
                                                        {{ number_format($vv->orders_dich_vu->sum('tongcuocban'), 0, ',', '.') }}
                                                        đ
                                                    </p>
                                                    <p class="!text-update w-[20%] text-center">
                                                        {{ number_format($vv->orders_dich_vu->sum('tongloinhuan'), 0, ',', '.') }}
                                                        đ
                                                    </p>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
            @if (!request()->userLogin()->hasRole(CTV))
                <div class="box-thongke-item">
                    <div class="title-thongke">
                        <p>Thống kê danh sách sale</p>
                    </div>
                    <div class="wrap-thongke-sale flex items-start justify-between" x-data="VinhDanhSale()">
                        <div class="danhsach-sale">
                            <div class="table-sale-cus">
                                <div class="heading-table-sale-cus flex items-center">
                                    <p class="w-[40%]">Tên Sale</p>
                                    <p class="w-[20%] text-center">SL đơn hàng</p>
                                    <p class="w-[20%] text-center">Cân nặng</p>
                                    <p class="w-[20%] text-center">Doanh thu</p>
                                </div>
                                <div class="body-table-sale-cus">
                                    <template x-for="(item, index) in listSaleTop" :key="index">
                                        <div class="row-table-sale-cus flex items-center py-[0.5rem]">
                                            <p class="flex w-[40%] items-center gap-x-[0.2rem] !font-semibold">
                                                <span class="text-main-1 inline-block" x-text="item.fullname"></span>
                                                <span class="inline-block text-[#7C7C7C]" x-text="` - ${item.code}`"></span>
                                            </p>
                                            <p class="w-[20%] text-center" x-text="`${item.tongdon} đơn`"></p>
                                            <p class="w-[20%] text-center">
                                                <span x-text="item.tongcannang_bandau"></span> / <span class="text-main-1" x-text="` ${item.tongcannang_tinhphi} KG`"></span>
                                            </p>
                                            <p class="!text-update w-[20%] text-center" x-text="`${formatVND(item.total_cuocban.toString())} đ`"></p>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </div>
                        <div class="vinhdanh-sale">
                            <h4>Top #3 trong tháng</h4>
                            <div class="chart-vinhdanh flex items-end">
                                <template x-for="(item, index) in listSaleTop.slice(0, 3)" :key="index">
                                    <div class="item-chart-vinhdanh flex flex-col items-center justify-end">
                                        <div class="photo-sale">
                                            <span>
                                                <img x-bind:src="`{{ request()->root() }}/thumbs/36x36x1/upload/user/${item.avatar}.webp`" x-bind:alt="item.fullname"
                                                    x-bind:onerror="`this.src ='{{ request()->root() }}/thumbs/36x36x1/assets/images/noimage.png.webp'`" />
                                            </span>
                                        </div>
                                        <div class="line" x-bind:style="`height: ${index==0 ? 10.1875 : index==1 ? 6.5625 : 3.0625}rem;background-color: ${index==0 ? '#E14434' : index==1 ? '#FFB823' : '#FF7601'};`">
                                        </div>
                                        <p class="text-main-1 mb-0 mt-[0.5rem] text-center text-[.875rem] font-medium" x-text="shortname(item.fullname)"></p>
                                    </div>
                                </template>
                            </div>
                            <div class="tabs-sort grid grid-cols-2 gap-[0.4rem]">
                                <div class="tab-sort">
                                    <p style="--color:#FF894F" @click="sortBy = 'total_cuocban'" :class="{ 'active': sortBy === 'total_cuocban' }">Doanh số</p>
                                </div>
                                <div class="tab-sort">
                                    <p style="--color:#C68EFD" @click="sortBy = 'cannang'" :class="{ 'active': sortBy === 'cannang' }">Cân nặng</p>
                                </div>
                                <div class="tab-sort col-span-full">
                                    <p style="--color:#7AE2CF" @click="sortBy = 'soluong'" :class="{ 'active': sortBy === 'soluong' }">Số lượng đơn hàng</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
    <div class="modal fade" id="OpenPopupThongBao" tabindex="-1" aria-labelledby="staticChinhSachBaoMatLabel" aria-hidden="true">
        <div class="modal-dialog xxl:!max-w-vw-[1200] modal-dialog-centered modal-dialog-scrollable modal-lg">

        </div>
    </div>
    @component('thongke.boloc')
    @endcomponent
@endsection
@push('scripts')
    <script>
        function VinhDanhSale() {
            return {
                listSaleTop: @json($listSaleTop, JSON_UNESCAPED_UNICODE, JSON_UNESCAPED_SLASHES),
                sortBy: 'total_cuocban',
                init() {
                    this.$watch('sortBy', (value) => {
                        if (value === 'total_cuocban') {
                            this.sortByTotalCuocban();
                        } else if (value === 'cannang') {
                            this.sortByCanNang();
                        } else if (value === 'soluong') {
                            this.sortBySoLuong();
                        }
                    });
                },
                sortByTotalCuocban() {
                    this.listSaleTop.sort((a, b) => (b.total_cuocban || 0) - (a.total_cuocban || 0));
                },
                sortByCanNang() {
                    this.listSaleTop.sort((a, b) => (b.tongcannang_tinhphi || 0) - (a.tongcannang_tinhphi || 0));
                },
                sortBySoLuong() {
                    this.listSaleTop.sort((a, b) => (b.tongdon || 0) - (a.tongdon || 0));
                },
                shortname(name) {
                   const words = name.split(' ');
                    if (words.length === 1) {
                        return words[0].toUpperCase();
                    } else {
                        return (words[words.length - 2].charAt(0) +'.'+ words[words.length - 1]).toUpperCase();
                    }
                },
                formatVND(value) {
                    if (!value || value === 'NaN') return 0;
                    let numericValue = parseFloat(value.replace(/(?!^-)[^0-9]/g, ''), 10);
                    return numericValue.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
                },
            }
        }
    </script>
@endpush
