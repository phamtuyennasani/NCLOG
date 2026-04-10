@extends('layout')
@section('content')
    <div class="w-full" x-data="updateTracking()">
        <input type="hidden" name="id_order" value="{{ $item->id }}">
        <div class="wraper-create-order w-full">
            <div class="header-detail flex items-center">
                <div class="title-donhang">
                    <h2>Trạng thái đơn hàng: <span class="text-main-3">{{ $item->id_bill }}</span></h2>
                </div>
                <div class="flex flex-1 justify-end gap-x-[1rem]">
                    @if ($item->istaihang)
                        <div class="title-donhang !mr-0">
                            <h2>MÃ TẢI: <span class="!text-main-1">{{ $item->taihang->code }}</span>
                            </h2>
                        </div>
                    @endif
                </div>
            </div>
            <div class="body-detail grid grid-cols-3">
                <div class="col-span-2">
                    <div class="detail-box detail-box-payment">
                        <div class="title-box-detail !mb-[.8125rem] flex items-center justify-between">
                            <h3 class="!text-main-1">Trạng thái vận chuyển</h3>
                            <button type="button" class="xxl:w-vw-[30] xxl:h-vw-[30] flex h-[30px] w-[30px] items-center justify-center !p-0">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-full" width="100%" height="100%" viewBox="0 0 30 30" fill="none">
                                    <path opacity="0.1" d="M5 15C5 6.765 6.765 5 15 5C23.235 5 25 6.765 25 15C25 23.235 23.235 25 15 25C6.765 25 5 23.235 5 15Z" class="fill-main-1" />
                                    <path d="M11.6667 15H18.3334" class="stroke-main-1" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                    <path d="M15 11.6667V18.3334" class="stroke-main-1" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                    <path d="M5 15C5 6.765 6.765 5 15 5C23.235 5 25 6.765 25 15C25 23.235 23.235 25 15 25C6.765 25 5 23.235 5 15Z" class="stroke-main-1" stroke-width="2" />
                                </svg>
                            </button>
                        </div>
                        @if (!empty($item->ngaygiaodukien))
                            <p class="text-[1rem] text-[#8C8C8C]">Dự kiến hoàn thành: <span
                                    class="text-update inline-block text-[1rem] font-bold">{{ \Carbon\Carbon::parse($item->ngaygiaodukien)->locale('vi')->translatedFormat('l, d') . ' tháng ' . \Carbon\Carbon::parse($item->ngaygiaodukien)->format('m, Y \l\ú\c h:i A') }}</span>
                            </p>
                        @endif
                        @if ($item->bill_status != HUY)
                            <div class="show-progress-bar">
                                <div
                                    class="custom-progress {{ in_array($item->bill_status, [DA_GIAO]) ? 'before:w-[calc(100%_-_2rem)]' : '' }} {{ in_array($item->bill_status, [DUYET_XUAT_HANG, DANG_PHAT_HANG, CAP_BEN, DA_GIAO, CAUTION, CUSTOM_RELEASING, RETURN_ORDER]) ? 'before:w-[calc(50%_-_2rem)]' : '' }} relative flex items-center justify-between">
                                    <div class="box-progress {{ in_array($item->bill_status, [DA_NHAN_HANG, DUYET_XUAT_HANG, DANG_PHAT_HANG, CAP_BEN, DA_GIAO, CAUTION, CUSTOM_RELEASING, RETURN_ORDER]) ? 'box-progress-import' : '' }}">
                                        <div class="box-icon mx-auto">
                                            <span>
                                                <i class="block h-[2rem] w-[2rem]">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="100%" height="100%" viewBox="0 0 32 32" fill="none">
                                                        <path
                                                            d="M27.3333 9.70381L16 16.0002M16 16.0002L4.66663 9.70381M16 16.0002V28.6668M18.6667 27.852L17.036 28.7579C16.6579 28.968 16.4688 29.073 16.2687 29.1142C16.0913 29.1507 15.9087 29.1507 15.7315 29.1142C15.5312 29.073 15.3421 28.968 14.964 28.7579L5.09729 23.2764C4.69795 23.0546 4.49824 22.9436 4.35284 22.7858C4.22421 22.6463 4.12687 22.4808 4.06731 22.3006C4 22.0968 4 21.8684 4 21.4115V10.5887C4 10.1319 4 9.90347 4.06731 9.69973C4.12687 9.51949 4.22421 9.35405 4.35284 9.21447C4.49824 9.05668 4.69793 8.94575 5.09729 8.72388L14.964 3.2424C15.3421 3.03232 15.5312 2.92728 15.7315 2.88609C15.9087 2.84965 16.0913 2.84965 16.2687 2.88609C16.4688 2.92728 16.6579 3.03232 17.036 3.2424L26.9027 8.72388C27.3021 8.94575 27.5017 9.05668 27.6472 9.21447C27.7757 9.35405 27.8732 9.51949 27.9327 9.69973C28 9.90347 28 10.1319 28 10.5887V16.6668M10 6.00015L22 12.6668M21.3333 24.0002L24 26.6668L29.3333 21.3335"
                                                            stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                                    </svg>
                                                </i>
                                            </span>
                                        </div>
                                        <p class="mb-0">Nhận hàng</p>
                                    </div>
                                    <div class="box-progress {{ in_array($item->bill_status, [DUYET_XUAT_HANG, DANG_PHAT_HANG, CAP_BEN, DA_GIAO, CAUTION, CUSTOM_RELEASING, RETURN_ORDER]) ? 'box-progress-export' : '' }}">
                                        <div class="box-icon mx-auto">
                                            <span>
                                                <i class="block h-[3rem] w-[3rem]">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="100%" height="100%" viewBox="0 0 48 48" fill="none">
                                                        <path d="M5.25 22.25C5.66421 22.25 6 22.5858 6 23C6 23.4142 5.66421 23.75 5.25 23.75C4.83579 23.75 4.5 23.4142 4.5 23C4.5 22.5858 4.83579 22.25 5.25 22.25Z" fill="white" stroke="white" />
                                                        <path d="M40.75 22.25C41.1642 22.25 41.5 22.5858 41.5 23C41.5 23.4142 41.1642 23.75 40.75 23.75C40.3358 23.75 40 23.4142 40 23C40 22.5858 40.3358 22.25 40.75 22.25Z" fill="white" stroke="white" />
                                                        <path d="M14.5 24H33.5M33.5 24L24.5 15M33.5 24L24.5 33" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                                    </svg>
                                                </i>
                                            </span>
                                        </div>
                                        <p class="p_export mb-0">Đang vận chuyển</p>
                                    </div>
                                    <div class="box-progress {{ in_array($item->bill_status, [DA_GIAO]) ? 'box-progress-success' : '' }}">
                                        <div class="box-icon mx-auto">
                                            <span>
                                                <i class="block h-[3rem] w-[3rem]">
                                                    <svg width="100%" height="100%" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M9.7832 26.5374L18.3316 35.0854L37.4169 16" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" />
                                                    </svg>
                                                </i>
                                            </span>
                                        </div>
                                        <p class="mb-0">Đã giao hàng</p>
                                    </div>
                                </div>
                            </div>
                        @endif
                        <div class="body-list-history">
                            <div class="header-hostory">
                                <div class="h-time">Thời gian</div>
                                <div class="h-diachi">Địa chỉ</div>
                                <div class="h-trangthai">Trạng thái vận chuyển</div>
                                <div class="h-ghichu">
                                    <div class="flex w-full items-center justify-between !p-0">
                                        Ghi chú (Nếu có)
                                        <button type="button" class="xxl:w-vw-[30] xxl:h-vw-[30] flex h-[30px] w-[30px] items-center justify-center !p-0" @click="openHistory = !openHistory">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-full" width="100%" height="100%" viewBox="0 0 30 30" fill="none">
                                                <path opacity="0.1" d="M5 15C5 6.765 6.765 5 15 5C23.235 5 25 6.765 25 15C25 23.235 23.235 25 15 25C6.765 25 5 23.235 5 15Z" class="fill-main-1" />
                                                <path d="M11.6667 15H18.3334" class="stroke-main-1" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                                <path d="M15 11.6667V18.3334" class="stroke-main-1" stroke-width="2" stroke-linecap="round" :class="{ 'hidden': openHistory }" stroke-linejoin="round" />
                                                <path d="M5 15C5 6.765 6.765 5 15 5C23.235 5 25 6.765 25 15C25 23.235 23.235 25 15 25C6.765 25 5 23.235 5 15Z" class="stroke-main-1" stroke-width="2" />
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <div class="body-hostory" x-show="openHistory">
                                @foreach ($historyOrder ?? [] as $v)
                                    <div class="item-history flex items-center" id="id_line_{{@$v->id??rand()}}">
                                        <div class="h-time">
                                            <p class="!font-semibold">{{ \Carbon\Carbon::parse($v->thoigian)->translatedFormat('d \\T\\há\\n\\g m, Y') }}
                                            </p>
                                            <p class="!mt-">
                                                {{ \Carbon\Carbon::parse($v->thoigian)->translatedFormat('h:i A') }}
                                            </p>
                                        </div>
                                        <div class="h-diachi">
                                            <p>{{ $v->diadiem }}</p>
                                        </div>
                                        <div class="h-trangthai">
                                            <p class="uppercase">{{ $v->trangthai }}</p>
                                        </div>
                                        <div class="h-ghichu flex items-start justify-between">
                                            <p class="flex-1"> {{ $v->ghichu }}</p>
                                            @if(!empty($v->id))
                                            <button type="button" x-tooltip="Xóa hành trình" @click="idhistory_selected='{{$v->id}}',openModal('XoaDonHangModal')" class="flex w-[1.25rem] h-[1.25rem]items-center justify-center">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="100%" height="100%" viewBox="0 0 20 20" fill="none">
                                                    <g clip-path="url(#clip0_4129_16791)">
                                                        <path d="M10.0001 10.0001H13.3334H6.66675M18.3334 10.0001C18.3334 14.6024 14.6024 18.3334 10.0001 18.3334C5.39771 18.3334 1.66675 14.6024 1.66675 10.0001C1.66675 5.39771 5.39771 1.66675 10.0001 1.66675C14.6024 1.66675 18.3334 5.39771 18.3334 10.0001Z" stroke="#7C7C7C" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                                    </g>
                                                    <defs>
                                                        <clipPath id="clip0_4129_16791">
                                                            <rect width="20" height="20" fill="white"></rect>
                                                        </clipPath>
                                                    </defs>
                                                </svg>
                                            </button>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        <div class="detail-box-payment">
                            <div class="add-history body-payment space-y-[.8rem]">
                                <div class="bottom-cuocvon grid grid-cols-12 gap-x-[.625rem]">
                                    <div class="col-span-3">
                                        <div class="col-input-payment">
                                            <p>Thời gian</p>
                                            <div class="grid !grid-cols-9 gap-x-[.625rem]">
                                                <div class="col-span-7">
                                                    <div class="flex items-center justify-between gap-x-[.25rem]">
                                                        <div class="group-input-payment flex-1">
                                                            <input type="text" x-model="timer" name="history[thoigian]" id="thoigian" value="">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-span-2 flex items-center justify-center">
                                                    <span class="inline-block w-[1.5rem]">
                                                        <svg width="100%" height="100%" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                            <path d="M2.66699 11.3333H13.3337M13.3337 11.3333L10.667 14M13.3337 11.3333L10.667 8.66667M2.66699 4.66667H13.3337M2.66699 4.66667L5.33366 2M2.66699 4.66667L5.33366 7.33333" stroke="black"
                                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                                        </svg>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-span-9">
                                        <div class="col-input-payment" x-data="{ open: false }">
                                            <p class="flex items-center justify-between">
                                                Trạng thái
                                                <span @click="open = !open" class="text-main-1 inline-flex cursor-pointer items-center gap-x-[0.4rem] text-[.875rem]">
                                                    Sổ trang thái lưu sẵn
                                                    <i class="h-[.5rem] w-[.875rem]">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="100%" height="100%" viewBox="0 0 14 8" fill="none">
                                                            <path
                                                                d="M1.03125 1.02246C0.856507 1.18809 0.856362 1.45653 1.03125 1.62207L6.69238 6.98047C6.86168 7.14033 7.1373 7.13943 7.30664 6.97656L7.30762 6.97754L12.9658 1.62012C13.0555 1.53839 13.0996 1.42803 13.0996 1.32031C13.0995 1.21104 13.0522 1.10241 12.9678 1.02246C12.7959 0.859802 12.5224 0.859802 12.3506 1.02246L6.99902 6.08594L1.64941 1.02246C1.47757 0.859802 1.2031 0.859802 1.03125 1.02246Z"
                                                                class="fill-main-1 stroke-main-1" stroke-width="0.2" />
                                                        </svg>
                                                    </i>
                                                </span>
                                            </p>
                                            <div class="group-input-payment relative flex-1" :class="(errors.trangthai) ? '!border-red-500' : ''">
                                                <input type="text" x-model="trangthai" name="history[trangthai]" value="">
                                                <div class="box-select z-10" x-cloak x-show="open" @click.outside="open = false">
                                                    <select id="trangthai" class="tom-select" @change="trangthai = $event.target.value, open = false">
                                                        <option value="">Chọn trạng thái từ danh sách có sẵn</option>
                                                        @foreach ($sotrangthai as $v)
                                                            <option value="{{ $v->namevi }}">{{ $v->namevi }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="bottom-cuocvon grid grid-cols-12 gap-x-[.625rem]">
                                    <div class="col-span-3">
                                        <div class="col-input-payment">
                                            <p>Địa điểm</p>
                                            <div class="grid !grid-cols-9 gap-x-[.625rem]">
                                                <div class="col-span-7">
                                                    <div class="flex items-center justify-between gap-x-[.25rem]">
                                                        <div class="group-input-payment flex-1" :class="(errors.diadiem) ? '!border-red-500' : ''">
                                                            <input type="text" x-model="diadiem" name="history[diadiem]" value="">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-span-2 flex items-center justify-center">
                                                    <span class="inline-block w-[1.5rem]">
                                                        <svg width="100%" height="100%" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                            <path d="M2.66699 11.3333H13.3337M13.3337 11.3333L10.667 14M13.3337 11.3333L10.667 8.66667M2.66699 4.66667H13.3337M2.66699 4.66667L5.33366 2M2.66699 4.66667L5.33366 7.33333" stroke="black"
                                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                                        </svg>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-span-9" x-data="{ open: false }">
                                        <div class="col-input-payment">
                                            <p class="flex items-center justify-between">
                                                Ghi chú
                                                <span @click="open = !open" class="text-main-1 inline-flex cursor-pointer items-center gap-x-[0.4rem] text-[.875rem]">
                                                    Ghi chú lưu sẵn
                                                    <i class="h-[.5rem] w-[.875rem]">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="100%" height="100%" viewBox="0 0 14 8" fill="none">
                                                            <path
                                                                d="M1.03125 1.02246C0.856507 1.18809 0.856362 1.45653 1.03125 1.62207L6.69238 6.98047C6.86168 7.14033 7.1373 7.13943 7.30664 6.97656L7.30762 6.97754L12.9658 1.62012C13.0555 1.53839 13.0996 1.42803 13.0996 1.32031C13.0995 1.21104 13.0522 1.10241 12.9678 1.02246C12.7959 0.859802 12.5224 0.859802 12.3506 1.02246L6.99902 6.08594L1.64941 1.02246C1.47757 0.859802 1.2031 0.859802 1.03125 1.02246Z"
                                                                class="fill-main-1 stroke-main-1" stroke-width="0.2" />
                                                        </svg>
                                                    </i>
                                                </span>
                                            </p>
                                            <div class="group-input-payment relative flex-1">
                                                <input type="text" x-model="ghichu" name="history[ghichu]" value="">
                                                <div class="box-select" x-cloak x-show="open" @click.outside="open = false">
                                                    <select id="ghichu" class="tom-select" @change="ghichu = $event.target.value, open = false">
                                                        <option value="">Chọn ghi chú từ danh sách có sẵn</option>
                                                        @foreach ($soghichu as $v)
                                                            <option value="{{ $v->namevi }}">{{ $v->namevi }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="detail-box detail-box-action-btn w-full !px-0 !pb-0">
                                <div class="flex items-center justify-end gap-x-[0.313rem]">
                                    <button type="button" @click="UpdateStatusTracking()" class="cus-btn btn-out !border-main-1 !bg-main-1 active:!border-update active:!bg-update hover:!bg-update hover:!border-update">
                                        Cập nhật trạng thái vận chuyển
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="space-y-[.9375rem]">
                    <div class="detail-box !bg-main-2/30" x-data="{ openDetail: false }">
                        @component('vieworder.component.thongtindoitac', ['item' => $item])
                        @endcomponent
                    </div>
                    <div class="detail-box detail-box-payment">
                        <div class="title-box-detail !mb-[1rem] flex items-center justify-between">
                            <h3>Trạng thái đơn hàng</h3>
                        </div>
                        <div class="body-trangthai">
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
                            <hr>
                            <form action="" class="create_order" @submit.prevent="submitForm" id="updateTracking">

                                <div class="space-y-[.9375rem]">
                                    @if (request()->userLogin()->hasAnyRole([ADMIN]) && !in_array($item->bill_status, [MOI_TAO, DA_XAC_NHAN]))
                                        <div class="box-update-khachhang body-payment grid grid-cols-12 gap-x-[.625rem]">
                                            <div class="bottom-cuocvon col-span-full !mt-0">
                                                <div class="col-input-payment">
                                                    <p>Trạng thái đơn hàng</p>
                                                    <div class="grid !grid-cols-5 gap-x-[.625rem]">
                                                        <div class="col-span-full">
                                                            <div class="group-input-payment group-input-payment-select">
                                                                <select name="data[bill_status]" id="bill_status">
                                                                    @foreach ($trangthaixuly as $v)
                                                                        <option {{ $item->bill_status == $v->id ? 'selected' : '' }} value="{{ $v->id }}">
                                                                            {{ $v->namevi }}
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <hr>
                                    @endif
                                    <div class="box-update-khachhang body-payment grid grid-cols-12 gap-x-[.625rem]">
                                        <div class="bottom-cuocvon col-span-5 !mt-0">
                                            <div class="col-input-payment">
                                                <p>Đại lý gửi hàng</p>
                                                <div class="grid !grid-cols-5 gap-x-[.625rem]">
                                                    <div class="col-span-4">
                                                        <div class="group-input-payment group-input-payment-select">
                                                            <select name="dichvu[id_daily]" id="id_daily">
                                                                @foreach (\NINACORE\Models\NewsModel::where('type', 'dai-ly')->orderBy('numb', 'asc')->get() as $v)
                                                                    <option {{ @$item->dichvu['id_daily'] == $v->id ? 'selected' : '' }} value="{{ $v->id }}">{{ $v->namevi }}
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="bottom-cuocvon-upload-photo flex items-center justify-center">
                                                        <button type="button">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="100%" height="100%" viewBox="0 0 16 16" fill="none">
                                                                <path d="M2.66699 11.3333H13.3337M13.3337 11.3333L10.667 14M13.3337 11.3333L10.667 8.66667M2.66699 4.66667H13.3337M2.66699 4.66667L5.33366 2M2.66699 4.66667L5.33366 7.33333" stroke="black"
                                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                                            </svg>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="bottom-cuocvon col-span-7 !mt-0">
                                            <div class="col-input-payment">
                                                <p>Mã nội bộ Đại lý</p>
                                                <div class="flex items-center justify-between gap-x-[.25rem]">
                                                    <div class="group-input-payment flex-1">
                                                        <input type="text" name="dichvu[madaily]" placeholder="Mã nội bộ Đại lý" value="{{ $item->dichvu['madaily'] }}">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="box-update-khachhang body-payment grid grid-cols-12 gap-x-[.625rem]">
                                        <div class="bottom-cuocvon col-span-5 !mt-0">
                                            <div class="col-input-payment">
                                                <p>Đối tác vận chuyển</p>
                                                <div class="grid !grid-cols-5 gap-x-[.625rem]">
                                                    <div class="col-span-4">
                                                        <div class="group-input-payment group-input-payment-select">
                                                            <select name="dichvu[id_doitacchungchuyen]" id="id_doitacchungchuyen">
                                                                @foreach (\NINACORE\Models\NewsModel::where('type', 'doi-tac-chung-chuyen')->orderBy('numb', 'asc')->get() as $v)
                                                                    <option {{ @$item->dichvu['id_doitacchungchuyen'] == $v->id ? 'selected' : '' }} value="{{ $v->id }}">{{ $v->namevi }}
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="bottom-cuocvon-upload-photo flex items-center justify-center">
                                                        <button type="button">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="100%" height="100%" viewBox="0 0 16 16" fill="none">
                                                                <path d="M2.66699 11.3333H13.3337M13.3337 11.3333L10.667 14M13.3337 11.3333L10.667 8.66667M2.66699 4.66667H13.3337M2.66699 4.66667L5.33366 2M2.66699 4.66667L5.33366 7.33333" stroke="black"
                                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                                            </svg>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="bottom-cuocvon col-span-7 !mt-0">
                                            <div class="col-input-payment">
                                                <p>Mã nội bộ Đối tác</p>
                                                <div class="flex items-center justify-between gap-x-[.25rem]">
                                                    <div class="group-input-payment flex-1">
                                                        <input type="text" name="dichvu[madoitac]" placeholder="Mã nội bộ Đối tác" value="{{ $item->dichvu['madoitac'] }}">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                    </div>
                                    <div class="box-update-khachhang body-payment grid grid-cols-12 gap-x-[.625rem]">
                                        <div class="bottom-cuocvon col-span-full !mt-0">
                                            <div class="col-input-payment">
                                                <div class="col-input-payment">
                                                    <p>Ref Code</p>
                                                    <div class="flex items-center justify-between gap-x-[.25rem]">
                                                        <div class="group-input-payment flex-1">
                                                            <input type="text" name="data[ref_code]" placeholder="Ref Code" value="{{ $item->ref_code }}">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <hr>
                                    <div>
                                        <div class="box-update-khachhang body-payment space-y-[.625rem]">
                                            @foreach ($item->packages_thucte as $k => $package)
                                                <div class="box-update-khachhang body-payment grid grid-cols-12 gap-x-[.625rem]">
                                                    <div class="bottom-cuocvon col-span-full !mt-0">
                                                        <div class="col-input-payment">
                                                            <p>#{{ $k + 1 }} HAWB: <span class="text-main-1">{{ $package->code }}</span></p>
                                                            <div class="grid !grid-cols-12 gap-x-[.625rem]" x-data="{ keyword: '{{ $package->mathamchieu }}' }">
                                                                <div class="col-span-5">
                                                                    <div class="wrap-input-form wrap-block-step">
                                                                        <select name="tracking[{{ $k }}][id_thamchieu]" id="courier_{{ $k }}" name="data[courier_code_{{ $k }}]" class="tom-select">
                                                                            <option value="">Chọn Carriers</option>
                                                                            @foreach ($courier['data'] ?? [] as $v)
                                                                                <option {{ $package->id_thamchieu == $v['courier_code'] ? 'selected' : '' }} value="{{ $v['courier_code'] }}">{{ $v['courier_name'] }}
                                                                                </option>
                                                                            @endforeach
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                                <div class="bottom-cuocvon col-span-7 !mt-0 flex justify-between gap-x-[.625rem]">
                                                                    <div class="col-input-payment flex-1">
                                                                        <div class="flex items-center justify-between gap-x-[.25rem]">
                                                                            <div class="group-input-payment flex-1">
                                                                                <input name="tracking[{{ $k }}][mathamchieu]" type="text" @keyup.debounce.750ms="$store.globalFunc.DetectCourier(keyword,'courier_{{ $k }}')"
                                                                                    x-model="keyword" placeholder="Nhập mã tham chiếu đơn hàng (REF)" value="{{ $package->mathamchieu }}">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <input type="hidden" name="tracking[{{ $k }}][old_id_thamchieu]" value="{{ $package->id_thamchieu }}">
                                                                    <input type="hidden" name="tracking[{{ $k }}][old_mathamchieu]" value="{{ $package->mathamchieu }}">
                                                                    <input type="hidden" name="tracking[{{ $k }}][tracking_id]" value="{{ $package->tracking_id }}">
                                                                    <input type="hidden" name="tracking[{{ $k }}][id]" value="{{ $package->id }}">
                                                                    <button type="button"
                                                                        class="!border-main-1 {{ !empty($package->tracking_id) ? 'bg-main-1' : '' }} active:!bg-main-1 group flex items-center !justify-center !rounded-[.3125rem] border px-[.1875rem]">
                                                                        <span class="inline-block w-[1rem]">
                                                                            <svg xmlns="http://www.w3.org/2000/svg" width="100%" height="100%" viewBox="0 0 16 16" fill="none">
                                                                                <g clip-path="url(#clip0_3450_29417)">
                                                                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                                                                        d="M2.66634 4.00004C3.40271 4.00004 3.99967 3.40307 3.99967 2.66671C3.99967 1.93033 3.40271 1.33337 2.66634 1.33337C1.92996 1.33337 1.33301 1.93033 1.33301 2.66671C1.33301 3.40307 1.92996 4.00004 2.66634 4.00004Z"
                                                                                        class="fill-main-2 {{ !empty($package->tracking_id) ? 'stroke-white' : 'stroke-main-1' }} group-active:stroke-white" stroke-width="0.75" stroke-linecap="round"
                                                                                        stroke-linejoin="round" />
                                                                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                                                                        d="M3.33301 14C4.43757 14 5.33301 13.1046 5.33301 12C5.33301 10.8954 4.43757 10 3.33301 10C2.22844 10 1.33301 10.8954 1.33301 12C1.33301 13.1046 2.22844 14 3.33301 14Z"
                                                                                        class="fill-main-2 {{ !empty($package->tracking_id) ? 'stroke-white' : 'stroke-main-1' }} group-active:stroke-white" stroke-width="0.75" stroke-linecap="round"
                                                                                        stroke-linejoin="round" />
                                                                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                                                                        d="M12.667 14.6666C13.7716 14.6666 14.667 13.7712 14.667 12.6666C14.667 11.5621 13.7716 10.6666 12.667 10.6666C11.5624 10.6666 10.667 11.5621 10.667 12.6666C10.667 13.7712 11.5624 14.6666 12.667 14.6666Z"
                                                                                        class="fill-main-2 {{ !empty($package->tracking_id) ? 'stroke-white' : 'stroke-main-1' }} group-active:stroke-white" stroke-width="0.75" stroke-linecap="round"
                                                                                        stroke-linejoin="round" />
                                                                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                                                                        d="M7.33366 9.33333C8.80643 9.33333 10.0003 8.13943 10.0003 6.66667C10.0003 5.1939 8.80643 4 7.33366 4C5.86089 4 4.66699 5.1939 4.66699 6.66667C4.66699 8.13943 5.86089 9.33333 7.33366 9.33333Z"
                                                                                        class="fill-main-2 {{ !empty($package->tracking_id) ? 'stroke-white' : 'stroke-main-1' }} group-active:stroke-white" stroke-width="0.75" stroke-linecap="round"
                                                                                        stroke-linejoin="round" />
                                                                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                                                                        d="M11.3333 4.00004C12.0697 4.00004 12.6667 3.40307 12.6667 2.66671C12.6667 1.93033 12.0697 1.33337 11.3333 1.33337C10.597 1.33337 10 1.93033 10 2.66671C10 3.40307 10.597 4.00004 11.3333 4.00004Z"
                                                                                        class="fill-main-2 {{ !empty($package->tracking_id) ? 'stroke-white' : 'stroke-main-1' }} group-active:stroke-white" stroke-width="0.75" stroke-linecap="round"
                                                                                        stroke-linejoin="round" />
                                                                                    <path d="M3.66699 3.66663L5.00033 4.99996" class="{{ !empty($package->tracking_id) ? 'stroke-white' : 'stroke-main-1' }} group-active:stroke-white" stroke-width="0.75"
                                                                                        stroke-linecap="round" stroke-linejoin="round" />
                                                                                    <path d="M9.99967 4L9.33301 4.66667" class="{{ !empty($package->tracking_id) ? 'stroke-white' : 'stroke-main-1' }} group-active:stroke-white" stroke-width="0.75"
                                                                                        stroke-linecap="round" stroke-linejoin="round" />
                                                                                    <path d="M11.333 11.1666L9.33301 8.66663" class="{{ !empty($package->tracking_id) ? 'stroke-white' : 'stroke-main-1' }} group-active:stroke-white" stroke-width="0.75"
                                                                                        stroke-linecap="round" stroke-linejoin="round" />
                                                                                    <path d="M4.66699 10.3333L6.00033 9" class="{{ !empty($package->tracking_id) ? 'stroke-white' : 'stroke-main-1' }} group-active:stroke-white" stroke-width="0.75"
                                                                                        stroke-linecap="round" stroke-linejoin="round" />
                                                                                </g>
                                                                                <defs>
                                                                                    <clipPath id="clip0_3450_29417">
                                                                                        <rect width="16" height="16" fill="white" />
                                                                                    </clipPath>
                                                                                </defs>
                                                                            </svg>
                                                                        </span>
                                                                    </button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                    <div class="detail-box detail-box-action-btn w-full !px-0 !pb-0">
                                        <p class="text-note-order !mb-[0.313rem] text-right text-[1rem] font-bold text-[var(--color)]" style="--color:{{ $item->status->options2['color'] }}">
                                            {{ $item->status->options2['label'] }}</p>
                                        <div class="flex items-center justify-end gap-x-[0.313rem]">
                                            <a class="cus-btn btn-out" href="{{ url('order.view', ['id' => $item->id]) }}">Thoát</a>
                                            @if (request()->userLogin()->hasRole(CS) &&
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
                                            <button class="cus-btn btn-out !border-[#008C25] !bg-[#008C25]">
                                                Cập nhật
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <input type="hidden" name="id_order" value="{{ $item->id }}">
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal fade" id="XoaDonHangModal" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered !max-w-[23.073vw]">
                <div class="modal-content !rounded-[1.042vw]">
                    <div class="modal-header bg-alert !rounded-tl-[1.042vw] !rounded-tr-[1.042vw]">
                        <h5 class="modal-title flex items-center text-[1vw] font-bold !text-white" id="XoaDonHangModalLabel">
                            <span class="mr-[0.365vw] flex w-[1.042vw] items-center"><img src="@asset('assets/images/icon_alert.png')"
                                    alt=""></span>
                            Xác nhận hành trình đơn hàng
                        </h5>
                    </div>
                    <div class="modal-body !p-[0.729vw]">
                        <div class="flex items-center justify-between">
                            <p class="mb-0 flex-1 text-[0.833vw]">Bạn xác nhận muốn xóa hành trình đã chọn ?</p>
                            <p class="mb-0 ml-[0.2vw] w-[3.281vw]"><img src="@asset('assets/images/icon_xacnhan.png')" alt="">
                            </p>
                        </div>
                    </div>
                    <div class="modal-footer flex items-center !px-[1.406vw]">
                        <button @click="removeHistory()" type="button"
                            class="bg-alert mr-[0.3vw] rounded-[0.521vw] text-white">Có
                            tôi xác nhận</button>
                        <a href="javascript:void(0)" class="text-[0.8vw] !text-blue-500 no-underline"
                            data-bs-dismiss="modal">Hủy</a>
                    </div>
                </div>
            </div>
        </div>


    </div>
@endsection
@push('scripts')
    <script>
        function updateTracking() {
            return {
                timer: '{{ \Carbon\Carbon::now()->format('d/m/Y H:i:s') }}',
                diadiem: '',
                trangthai: '',
                ghichu: '',
                openHistory: true,
                modal: null,
                idhistory_selected: null,
                errors: {
                    'diadiem': false,
                    'trangthai': false,
                },
                init() {
                    flatpickr("#thoigian", {
                        dateFormat: "d/m/Y H:i:s",
                        enableTime: true,
                        enableSeconds: true,
                        defaultDate: '{{ \Carbon\Carbon::now()->format('d/m/Y H:i:s') }}',
                        formatDate: function(date, format) {
                            let day = ('0' + date.getDate()).slice(-2);
                            let month = ('0' + (date.getMonth() + 1)).slice(-2);
                            let year = date.getFullYear();
                            let hours = ('0' + date.getHours()).slice(-2);
                            let minutes = ('0' + date.getMinutes()).slice(-2);
                            let seconds = ('0' + date.getSeconds()).slice(-2);
                            return `${day}/${month}/${year} ${hours}:${minutes}:${seconds}`;
                        },
                    });
                    this.$watch('diadiem', (value) => {
                        this.errors['diadiem'] = false;
                    });
                    this.$watch('trangthai', (value) => {
                        this.errors['trangthai'] = false;
                    });
                },
                async removeHistory(){
                    console.log(this.idhistory_selected);
                    const data = await fetch('{{ url('api.order', ['method' => 'delete-tracking-history']) }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({
                            id: this.idhistory_selected,
                        }),
                    }).then(res => res.json());
                    if(data.status == 'success'){
                        document.getElementById('id_line_' + this.idhistory_selected).remove();
                        this.modal.hide();
                    }
                },
                openModal(modal) {
                    this.modal = new bootstrap.Modal(document.getElementById(modal));
                    this.modal.show();
                },
                UpdateStatusTracking() {
                    if (this.trangthai == '') {
                        this.errors['trangthai'] = true;
                    } else {
                        this.errors['trangthai'] = false;
                    }
                    if (this.diadiem == '') {
                        this.errors['diadiem'] = true;
                    } else {
                        this.errors['diadiem'] = false;
                    }
                    if (this.errors['diadiem'] || this.errors['trangthai']) {
                        return;
                    }
                    holdonCustomOpen();
                    const formData = new FormData();
                    formData.append('id_order', '{{ $item->id }}');
                    formData.append('thoigian', this.timer);
                    formData.append('diadiem', this.diadiem);
                    formData.append('trangthai', this.trangthai);
                    formData.append('ghichu', this.ghichu);
                    fetch('{{ url('api.order', ['method' => 'update-tracking-history']) }}', {
                        method: 'POST',
                        body: formData
                    }).then(res => res.json()).then(res => {
                        if (res.status == 'success') {
                            holdonClose();
                            Swal.fire({
                                title: 'Cập nhật thành công',
                                text: res.message,
                                icon: 'success',
                                showCancelButton: false,
                                cancelButtonColor: "#d33",
                                confirmButtonColor: "#5AAE33",
                                confirmButtonText: "Đồng ý",
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    location.reload();
                                }
                            });
                        } else {
                            holdonClose();
                        }
                    }).catch(err => {
                        holdonClose();
                    });
                },
                submitForm() {
                    const form = document.getElementById('updateTracking');
                    if (!form) return;
                    if (!form.checkValidity()) {
                        form.classList.add("was-validated");
                        return;
                    }
                    if (form.checkValidity() === true) {
                        holdonCustomOpen();
                        const formData = new FormData(form);
                        fetch('{{ url('api.order', ['method' => 'update-tracking']) }}', {
                            method: 'POST',
                            body: formData
                        }).then(res => res.json()).then(res => {
                            if (res.status == 'success') {
                                holdonClose();
                                Swal.fire({
                                    title: 'Cập nhật thành công',
                                    text: res.message,
                                    icon: 'success',
                                    showCancelButton: false,
                                    cancelButtonColor: "#d33",
                                    confirmButtonColor: "#5AAE33",
                                    confirmButtonText: "Đồng ý",
                                }).then((result) => {
                                    if (result.isConfirmed) {
                                        location.reload();
                                    }
                                });
                            } else {
                                holdonClose();
                            }
                        }).catch(err => {
                            holdonClose();
                        });
                    }
                }
            }
        }
    </script>
@endpush
