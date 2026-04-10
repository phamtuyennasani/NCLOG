<div id="top-sidebar" class="wrap-aside-bar xxl:pl-vw-[16] xxl:pr-vw-[11] xxl:pt-vw-[11] xxl:pb-vw-[30] pb-[30px] pl-[16px] pr-[11px] pt-[11px]">
    <div class="logo-aside-bar xxl:rounded-vw-[10] flex items-center justify-between">
        @include('component.header_sidebar')
    </div>
</div>
<div class="menu-aside-bar xxl:pl-vw-[35] xxl:pr-vw-[15] overflow-hidden pl-[35px] pr-[15px]" id="my-sidebar">
    <div class="block-menu xxl:border-b-vw-[1] xxl:mb-vw-[15] xxl:pb-vw-[15] mb-[15px] border-b-[1px] border-dashed border-white pb-[15px]">
        <p class="xxl:text-vw-[16] mb-[10px] text-[16px] font-normal uppercase leading-normal !text-black/50">Tác vụ</p>
        <ul class="m-0 p-0">
            <li class="xxl:rounded-vw-[10] xxl:px-vw-[10] xxl:py-vw-[8] xxl:mb-vw-[2] {{ ($com ?? '') == 'manager' ? 'active' : '' }} mb-[2px] rounded-[10px] px-[10px] py-[8px]">
                <a href="{{ url('manager') }}" class="xxl:gap-x-vw-[5] flex items-center gap-x-[5px] !text-black/50">
                    <span class="xxl:w-vw-[25] xxl:h-vw-[25] inline-block h-[25px] w-[25px]">
                        <img class="w-full" src="{{ assets('assets/images/icon/icon_menu1.svg') }}" alt="Icon">
                    </span>
                    <span class="xxl:text-vw-[16] inline-block text-[16px]">
                        Đơn hàng
                    </span>
                </a>
            </li>
            @if (request()->userLogin()->hasAnyRole([ADMIN, CS, SALE, CTV]))
                <li class="xxl:rounded-vw-[10] xxl:px-vw-[10] xxl:py-vw-[8] xxl:mb-vw-[2] {{ ($com ?? '') == 'create-order' ? 'active' : '' }} mb-[2px] rounded-[10px] px-[10px] py-[8px]">
                    <a href="{{ url('order.create') }}" class="xxl:gap-x-vw-[5] flex items-center gap-x-[5px] !text-black/50">
                        <span class="xxl:w-vw-[25] xxl:h-vw-[25] inline-block h-[25px] w-[25px]">
                            <img class="w-full" src="{{ assets('assets/images/icon/icon_menu2.svg') }}" alt="Icon">
                        </span>
                        <span class="xxl:text-vw-[16] inline-block text-[16px]">
                            Tạo đơn nhanh
                        </span>
                    </a>
                </li>
            @endif
            @if (request()->userLogin()->hasAnyRole([OPS]))
                <li class="xxl:rounded-vw-[10] xxl:px-vw-[10] xxl:py-vw-[8] xxl:mb-vw-[2] {{ ($com ?? '') == 'scan' ? 'active' : '' }} mb-[2px] rounded-[10px] px-[10px] py-[8px]">
                    <a href="{{ url('scan') }}" class="xxl:gap-x-vw-[5] flex items-center gap-x-[5px] !text-black/50">
                        <span class="xxl:w-vw-[25] xxl:h-vw-[25] inline-block h-[25px] w-[25px]">
                            <img class="w-full" src="{{ assets('assets/images/icon_quetma.svg') }}" alt="Icon">
                        </span>
                        <span class="xxl:text-vw-[16] inline-block text-[16px]">
                            Quét kiện hàng
                        </span>
                    </a>
                </li>
            @endif
            @if (request()->userLogin()->hasAnyRole([ADMIN, KETOAN, MANAGER, CTV]))
                <li class="xxl:rounded-vw-[10] xxl:px-vw-[10] xxl:py-vw-[8] xxl:mb-vw-[2] {{ ($com ?? '') == 'quan-ly-cong-no' ? 'active' : '' }} mb-[2px] rounded-[10px] px-[10px] py-[8px]">
                    <a href="{{ url('congno.index') }}" class="xxl:gap-x-vw-[5] flex items-center gap-x-[5px] !text-black/50">
                        <span class="xxl:w-vw-[25] xxl:h-vw-[25] inline-block h-[25px] w-[25px]">
                            <img class="w-full" src="{{ assets('assets/images/icon/icon_menu_congno.svg') }}" alt="Icon">
                        </span>
                        <span class="xxl:text-vw-[16] inline-block text-[16px]">
                            Quản lý công nợ
                        </span>
                    </a>
                </li>
            @endif
            @if (request()->userLogin()->hasAnyRole([ADMIN, KETOAN, MANAGER]))
                <li class="xxl:rounded-vw-[10] xxl:px-vw-[10] xxl:py-vw-[8] xxl:mb-vw-[2] {{ ($com ?? '') == 'quan-ly-cong-no-dai-ly' ? 'active' : '' }} mb-[2px] rounded-[10px] px-[10px] py-[8px]">
                    <a href="{{ url('congnodaily.index') }}" class="xxl:gap-x-vw-[5] flex items-center gap-x-[5px] !text-black/50">
                        <span class="xxl:w-vw-[25] xxl:h-vw-[25] inline-block h-[25px] w-[25px]">
                            <img class="w-full" src="{{ assets('assets/images/icon/icon_menu_congno.svg') }}" alt="Icon">
                        </span>
                        <span class="xxl:text-vw-[16] inline-block text-[16px]">
                            Công nợ đại lý
                        </span>
                    </a>
                </li>
            @endif
            @if (request()->userLogin()->hasAnyRole([ADMIN, OPS, MANAGER, CS]))
                <li class="xxl:rounded-vw-[10] xxl:px-vw-[10] xxl:py-vw-[8] xxl:mb-vw-[2] {{ ($com ?? '') == 'quan-ly-tai-hang' ? 'active' : '' }} mb-[2px] rounded-[10px] px-[10px] py-[8px]">
                    <a href="{{ url('taihang.index') }}" class="xxl:gap-x-vw-[5] flex items-center gap-x-[5px] !text-black/50">
                        <span class="xxl:w-vw-[25] xxl:h-vw-[25] inline-block h-[25px] w-[25px]">
                            <img class="w-full" src="{{ assets('assets/images/icon/icon_menu_congno.svg') }}" alt="Icon">
                        </span>
                        <span class="xxl:text-vw-[16] inline-block text-[16px]">
                            Quản lý tải
                        </span>
                    </a>
                </li>
            @endif
            @if (request()->userLogin()->hasAnyRole([ADMIN, MANAGER, SALE, CS, OPS, CTV]))
                <li class="xxl:rounded-vw-[10] xxl:px-vw-[10] xxl:py-vw-[8] {{ ($com ?? '') == 'pickup' ? 'active' : '' }} rounded-[10px] px-[10px] py-[8px]">
                    <a href="{{ url('pickup.index') }}" class="xxl:gap-x-vw-[5] flex items-center gap-x-[5px] !text-black/50">
                        <span class="xxl:w-vw-[25] xxl:h-vw-[25] inline-block h-[25px] w-[25px]">
                            <img class="w-full" src="{{ assets('assets/images/icon/icon_pickup.svg') }}" alt="Icon">
                        </span>
                        <span class="xxl:text-vw-[16] inline-block text-[16px]">
                            Quản lý Pickup
                        </span>
                    </a>
                </li>
            @endif
            @if (request()->userLogin()->hasAnyRole([ADMIN, MANAGER, SALE, KETOAN, CTV]))
                <li class="xxl:rounded-vw-[10] xxl:px-vw-[10] xxl:py-vw-[8] {{ ($com ?? '') == 'thongke' ? 'active' : '' }} rounded-[10px] px-[10px] py-[8px]">
                    <a href="{{ url('thongke') }}" class="xxl:gap-x-vw-[5] flex items-center gap-x-[5px] !text-black/50">
                        <span class="xxl:w-vw-[25] xxl:h-vw-[25] inline-block h-[25px] w-[25px]">
                            <img class="w-full" src="{{ assets('assets/images/icon/icon_menu3.svg') }}" alt="Icon">
                        </span>
                        <span class="xxl:text-vw-[16] inline-block text-[16px]">
                            Thống kê
                        </span>
                    </a>
                </li>
            @endif
            
        </ul>
    </div>
    @if (request()->userLogin()->hasAnyRole([ADMIN, MANAGER, CS, SALE, CTV]))
        <div class="block-menu xxl:border-b-vw-[1] xxl:mb-vw-[15] xxl:pb-vw-[15] mb-[15px] border-b-[1px] border-dashed border-white pb-[15px]">
            <p class="xxl:text-vw-[16] mb-[10px] text-[16px] font-normal uppercase leading-normal !text-black/50">
                Khách hàng
            </p>
            <ul class="m-0 p-0">
                <li class="xxl:rounded-vw-[10] xxl:px-vw-[10] xxl:py-vw-[8] xxl:mb-vw-[2] {{ ($com ?? '') == 'customer' && in_array(@$type ?? '', ['sender']) ? 'active' : '' }} mb-[2px] rounded-[10px] px-[10px] py-[8px]">
                    <a href="{{ url('customer', ['type' => 'sender', 'method' => '']) }}" class="xxl:gap-x-vw-[5] flex items-center gap-x-[5px] !text-black/50">
                        <span class="xxl:w-vw-[25] xxl:h-vw-[25] inline-block h-[25px] w-[25px]">
                            <img class="w-full" src="{{ assets('assets/images/icon/icon_menu4.svg') }}" alt="Icon">
                        </span>
                        <span class="xxl:text-vw-[16] inline-block text-[16px]">
                            Khách hàng
                        </span>
                    </a>
                </li>
                <li class="xxl:rounded-vw-[10] xxl:px-vw-[10] xxl:py-vw-[8] xxl:mb-vw-[2] {{ ($com ?? '') == 'customer' && in_array(@$type ?? '', ['receiver']) ? 'active' : '' }} mb-[2px] rounded-[10px] px-[10px] py-[8px]">
                    <a href="{{ url('customer', ['type' => 'receiver', 'method' => '']) }}" class="xxl:gap-x-vw-[5] flex items-center gap-x-[5px] !text-black/50">
                        <span class="xxl:w-vw-[25] xxl:h-vw-[25] inline-block h-[25px] w-[25px]">
                            <img class="w-full" src="{{ assets('assets/images/icon/icon_menu5.svg') }}" alt="Icon">
                        </span>
                        <span class="xxl:text-vw-[16] inline-block text-[16px]">
                            Địa chỉ nhận
                        </span>
                    </a>
                </li>
                @if (!request()->userLogin()->hasAnyRole([CTV, MANAGER]))
                    <li class="xxl:rounded-vw-[10] xxl:px-vw-[10] xxl:py-vw-[8] {{ ($com ?? '') == 'khachhang' && in_array(@$type ?? '', ['ctv']) ? 'active' : '' }} rounded-[10px] px-[10px] py-[8px]">
                        <a href="{{ url('khachhang', ['method' => '']) }}" class="xxl:gap-x-vw-[5] flex items-center gap-x-[5px] !text-black/50">
                            <span class="xxl:w-vw-[25] xxl:h-vw-[25] inline-block h-[25px] w-[25px]">
                                <img class="w-full" src="{{ assets('assets/images/icon/icon_menu6.svg') }}" alt="Icon">
                            </span>
                            <span class="xxl:text-vw-[16] inline-block text-[16px]">Cộng tác viên</span>
                        </a>
                    </li>
                @endif
            </ul>
        </div>
    @endif
    @if (!request()->userLogin()->hasAnyRole([CTV, CS, OPS, SALE]))
        <div class="block-menu xxl:border-b-vw-[1] xxl:mb-vw-[15] xxl:pb-vw-[15] mb-[15px] border-b-[1px] border-dashed border-white pb-[15px]">
            <p class="xxl:text-vw-[16] mb-[10px] text-[16px] font-normal uppercase leading-normal !text-black/50">
                Nhân sự
            </p>
            <ul class="m-0 p-0">
                @if (request()->userLogin()->hasAnyRole([ADMIN, KETOAN, CS]))
                    <li class="xxl:rounded-vw-[10] xxl:px-vw-[10] xxl:py-vw-[8] xxl:mb-vw-[2] {{ ($com ?? '') == 'nhansu' && in_array(@$type ?? '', ['sale']) ? 'active' : '' }} mb-[2px] rounded-[10px] px-[10px] py-[8px]">
                        <a href="{{ url('nhansu', ['type' => 'sale', 'method' => '']) }}" class="xxl:gap-x-vw-[5] flex items-center gap-x-[5px] !text-black/50">
                            <span class="xxl:w-vw-[25] xxl:h-vw-[25] inline-block h-[25px] w-[25px]">
                                <img class="w-full" src="{{ assets('assets/images/icon/icon_menu7.svg') }}" alt="Icon">
                            </span>
                            <span class="xxl:text-vw-[16] inline-block text-[16px]">Danh sách Sale</span>
                        </a>
                    </li>
                @endif
                @if (request()->userLogin()->hasAnyRole([ADMIN, CS]))
                    <li class="xxl:rounded-vw-[10] xxl:px-vw-[10] xxl:py-vw-[8] xxl:mb-vw-[2] {{ ($com ?? '') == 'nhansu' && in_array(@$type ?? '', ['ketoan', 'cs', 'ops','shipper']) ? 'active active_default' : '' }} mb-[2px] rounded-[10px] px-[10px] py-[8px]"
                        x-data="{ open: false }" :class="{ 'active': open }" @click.outside="open = false">
                        <a href="javascript:;" class="xxl:gap-x-vw-[5] relative flex items-center gap-x-[5px] !text-black/50" @click="if(!$el.parentElement.classList.contains('active_default')) open = !open">
                            <span class="xxl:w-vw-[25] xxl:h-vw-[25] inline-block h-[25px] w-[25px]">
                                <img class="w-full" src="{{ assets('assets/images/icon/icon_menu8.svg') }}" alt="Icon">
                            </span>
                            <span class="xxl:text-vw-[16] inline-block text-[16px]">Nhân viên Nội bộ</span>
                            <i class="xxl:w-vw-[8px] xxl:h-vw-[8px] absolute right-0 top-1/2 h-[8px] w-[8px] -translate-y-1/2">
                                <img class="w-full" src="{{ assets('assets/images/icon/icon_next.svg') }}" alt="Icon">
                            </i>
                        </a>
                        <ul class="xxl:!pl-vw-[30] xxl:!mt-vw-[3] m-0 !mt-[3px] p-0 !pl-[30px]" x-cloak x-transition x-show="open">
                            <li class="xxl:mb-vw-[3] xxl:pt-vw-[5] {{ @$type == 'ketoan' ? 'active' : '' }} pt-[5px]">
                                <a class="xxl:text-vw-[14] block text-[14px] !text-black/50 hover:!text-black" href="{{ url('nhansu', ['type' => 'ketoan', 'method' => '']) }}">
                                    Tài khoản Kế toán
                                </a>
                            </li>
                            <li class="xxl:mb-vw-[3] xxl:pt-vw-[5] {{ @$type == 'cs' ? 'active' : '' }} pt-[5px]">
                                <a class="xxl:text-vw-[14] block text-[14px] !text-black/50 hover:!text-black" href="{{ url('nhansu', ['type' => 'cs', 'method' => '']) }}">
                                    Tài khoản CS
                                </a>
                            </li>
                            <li class="xxl:mb-vw-[3] xxl:pt-vw-[5] {{ @$type == 'ops' ? 'active' : '' }} pt-[5px]">
                                <a class="xxl:text-vw-[14] block text-[14px] !text-black/50 hover:!text-black" href="{{ url('nhansu', ['type' => 'ops', 'method' => '']) }}">
                                    Tài khoản OPS
                                </a>
                            </li>
                            <li class="xxl:mb-vw-[3] xxl:pt-vw-[5] {{ @$type == 'shipper' ? 'active' : '' }} pt-[5px]">
                                <a class="xxl:text-vw-[14] block text-[14px] !text-black/50 hover:!text-black" href="{{ url('nhansu', ['type' => 'shipper', 'method' => '']) }}">
                                    Tài khoản Shipper
                                </a>
                            </li>
                        </ul>
                    </li>
                @endif
                @if (request()->userLogin()->hasAnyRole([ADMIN, SALE, CS]))
                    <li class="xxl:rounded-vw-[10] xxl:px-vw-[10] xxl:py-vw-[8] {{ ($com ?? '') == 'nhansu' && in_array(@$type ?? '', ['manager']) ? 'active active_default' : '' }} rounded-[10px] px-[10px] py-[8px]" x-data="{ open: false }"
                        :class="{ 'active': open }" @click.outside="open = false">
                        <a href="javascript:;" class="xxl:gap-x-vw-[5] relative flex items-center gap-x-[5px] !text-black/50" @click="if(!$el.parentElement.classList.contains('active_default')) open = !open">
                            <span class="xxl:w-vw-[25] xxl:h-vw-[25] inline-block h-[25px] w-[25px]">
                                <img class="w-full" src="{{ assets('assets/images/icon/icon_menu9.svg') }}" alt="Icon">
                            </span>
                            <span class="xxl:text-vw-[16] inline-block text-[16px]">Nhân sự Quản lý</span>
                            <i class="xxl:w-vw-[8px] xxl:h-vw-[8px] absolute right-0 top-1/2 h-[8px] w-[8px] -translate-y-1/2">
                                <img class="w-full" src="{{ assets('assets/images/icon/icon_next.svg') }}" alt="Icon">
                            </i>
                        </a>
                        <ul class="xxl:!pl-vw-[30] xxl:!mt-vw-[3] m-0 !mt-[3px] p-0 !pl-[30px]" x-cloak x-transition x-show="open">
                            <li class="xxl:mb-vw-[3] xxl:pt-vw-[5] {{ @$type == 'manager' ? 'active' : '' }} pt-[5px]">
                                <a class="xxl:text-vw-[14] block text-[14px] !text-black/50 hover:!text-black" href="{{ url('nhansu', ['type' => 'manager', 'method' => '']) }}">
                                    Tài khoản Manager
                                </a>
                            </li>
                        </ul>
                    </li>
                @endif
            </ul>
        </div>
    @endif
    @if (request()->userLogin()->hasAnyRole([ADMIN, KETOAN, CS]))
        <div class="block-menu xxl:border-b-vw-[1] xxl:mb-vw-[15] xxl:pb-vw-[15] mb-[15px] border-b-[1px] border-dashed border-white pb-[15px]">
            <p class="xxl:text-vw-[16] mb-[10px] text-[16px] font-normal uppercase leading-normal !text-black/50">
                Dữ liệu
            </p>
            <ul class="m-0 p-0">
                @if (request()->userLogin()->hasAnyRole([ADMIN, CS]))
                    <li class="xxl:rounded-vw-[10] xxl:px-vw-[10] xxl:py-vw-[8] xxl:mb-vw-[2] {{ ($com ?? '') == 'dulieu' && in_array(@$type ?? '', ['dich-vu', 'dich-vu-di-kem', 'dich-vu-chi-tiet', 'chi-nhanh-nhan-hang', 'tinh-trang-don']) ? 'active active_default' : '' }} mb-[2px] rounded-[10px] px-[10px] py-[8px]"
                        x-data="{ open: false }" :class="{ 'active': open }" @click.outside="open = false">
                        <a href="javascript:void(0);" @click="if(!$el.parentElement.classList.contains('active_default')) open = !open" class="xxl:gap-x-vw-[5] relative flex items-center gap-x-[5px] !text-black/50">
                            <span class="xxl:w-vw-[25] xxl:h-vw-[25] inline-block h-[25px] w-[25px]">
                                <img class="w-full" src="{{ assets('assets/images/icon/icon_menu10.svg') }}" alt="Icon">
                            </span>
                            <span class="xxl:text-vw-[16] inline-block text-[16px]">Dịch vụ</span>
                            <i class="xxl:w-vw-[8px] xxl:h-vw-[8px] absolute right-0 top-1/2 h-[8px] w-[8px] -translate-y-1/2">
                                <img class="w-full" src="{{ assets('assets/images/icon/icon_next.svg') }}" alt="Icon">
                            </i>
                        </a>
                        <ul class="xxl:!pl-vw-[30] xxl:!mt-vw-[3] m-0 !mt-[3px] p-0 !pl-[30px]" x-cloak x-transition x-show="open" x-transition>
                            <li class="xxl:mb-vw-[3] xxl:pt-vw-[5] {{ @$type == 'dich-vu' ? 'active' : '' }} pt-[5px]">
                                <a class="xxl:text-vw-[14] block text-[14px] !text-black/50 hover:!text-black" href="{{ url('dulieu', ['type' => 'dich-vu', 'method' => '']) }}">
                                    Dịch vụ chính
                                </a>
                            </li>
                            <li class="xxl:mb-vw-[3] xxl:pt-vw-[5] {{ @$type == 'dich-vu-chi-tiet' ? 'active' : '' }} pt-[5px]">
                                <a class="xxl:text-vw-[14] block text-[14px] !text-black/50 hover:!text-black" href="{{ url('dulieu', ['type' => 'dich-vu-chi-tiet', 'method' => '']) }}">
                                    Dịch vụ chi tiết
                                </a>
                            </li>
                            <li class="xxl:mb-vw-[3] xxl:pt-vw-[5] {{ @$type == 'dich-vu-di-kem' ? 'active' : '' }} pt-[5px]">
                                <a class="xxl:text-vw-[14] block text-[14px] !text-black/50 hover:!text-black" href="{{ url('dulieu', ['type' => 'dich-vu-di-kem', 'method' => '']) }}">
                                    Dịch vụ đi kèm
                                </a>
                            </li>
                            <li class="xxl:mb-vw-[3] xxl:pt-vw-[5] {{ @$type == 'chi-nhanh-nhan-hang' ? 'active' : '' }} pt-[5px]">
                                <a class="xxl:text-vw-[14] block text-[14px] !text-black/50 hover:!text-black" href="{{ url('dulieu', ['type' => 'chi-nhanh-nhan-hang', 'method' => '']) }}">
                                    Chi nhánh nhận hàng
                                </a>
                            </li>
                            <li class="xxl:mb-vw-[3] xxl:pt-vw-[5] {{ @$type == 'tinh-trang-don' ? 'active' : '' }} pt-[5px]">
                                <a class="xxl:text-vw-[14] block text-[14px] !text-black/50 hover:!text-black" href="{{ url('dulieu', ['type' => 'tinh-trang-don']) }}">Tình trạng đơn</a>
                            </li>
                        </ul>
                    </li>
                @endif
                @if (request()->userLogin()->hasAnyRole([ADMIN, KETOAN]))
                    <li class="xxl:rounded-vw-[10] xxl:px-vw-[10] xxl:py-vw-[8] xxl:mb-vw-[2] {{ ($com ?? '') == 'dulieu' && in_array(@$type ?? '', ['trang-thai-xu-ly', 'trang-thai-thanh-toan-khach-hang', 'trang-thai-thanh-cong-no', 'trang-thai-thanh-toan-ncc', 'trang-thai-pickup', 'trang-thai-tai-hang', 'trang-thai-chi-ho']) ? 'active active_default' : '' }} mb-[2px] rounded-[10px] px-[10px] py-[8px]"
                        x-data="{ open: false }" :class="{ 'active': open }" @click.outside="open = false">
                        <a href="javascript:void(0);" @click="if(!$el.parentElement.classList.contains('active_default')) open = !open" class="xxl:gap-x-vw-[5] relative flex items-center gap-x-[5px] !text-black/50">
                            <span class="xxl:w-vw-[25] xxl:h-vw-[25] inline-block h-[25px] w-[25px]">
                                <img class="w-full" src="{{ assets('assets/images/icon/icon_menu10.svg') }}" alt="Icon">
                            </span>
                            <span class="xxl:text-vw-[16] inline-block text-[16px]">Trạng thái</span>
                            <i class="xxl:w-vw-[8px] xxl:h-vw-[8px] absolute right-0 top-1/2 h-[8px] w-[8px] -translate-y-1/2">
                                <img class="w-full" src="{{ assets('assets/images/icon/icon_next.svg') }}" alt="Icon">
                            </i>
                        </a>
                        <ul class="xxl:!pl-vw-[30] xxl:!mt-vw-[3] m-0 !mt-[3px] p-0 !pl-[30px]" x-cloak x-transition x-show="open" x-transition>
                            @if (!request()->userLogin()->hasRole(KETOAN))
                                <li class="xxl:mb-vw-[3] xxl:pt-vw-[5] {{ @$type == 'trang-thai-xu-ly' ? 'active' : '' }} pt-[5px]">
                                    <a class="xxl:text-vw-[14] block text-[14px] !text-black/50 hover:!text-black" href="{{ url('dulieu', ['type' => 'trang-thai-xu-ly', 'method' => '']) }}">
                                        Trạng thái xử lý
                                    </a>
                                </li>
                                <li class="xxl:mb-vw-[3] xxl:pt-vw-[5] {{ @$type == 'trang-thai-tai-hang' ? 'active' : '' }} pt-[5px]">
                                    <a class="xxl:text-vw-[14] block text-[14px] !text-black/50 hover:!text-black" href="{{ url('dulieu', ['type' => 'trang-thai-tai-hang', 'method' => '']) }}">
                                        Trạng thái tải hàng
                                    </a>
                                </li>
                                <li class="xxl:mb-vw-[3] xxl:pt-vw-[5] {{ @$type == 'trang-thai-pickup' ? 'active' : '' }} pt-[5px]">
                                    <a class="xxl:text-vw-[14] block text-[14px] !text-black/50 hover:!text-black" href="{{ url('dulieu', ['type' => 'trang-thai-pickup', 'method' => '']) }}">
                                        Trạng thái pickup   
                                    </a>
                                </li>
                            @endif
                            <li class="xxl:mb-vw-[3] xxl:pt-vw-[5] {{ @$type == 'trang-thai-thanh-toan-khach-hang' ? 'active' : '' }} pt-[5px]">
                                <a class="xxl:text-vw-[14] block text-[14px] !text-black/50 hover:!text-black" href="{{ url('dulieu', ['type' => 'trang-thai-thanh-toan-khach-hang', 'method' => '']) }}">
                                    KH thanh toán
                                </a>
                            </li>
                            <li class="xxl:mb-vw-[3] xxl:pt-vw-[5] {{ @$type == 'trang-thai-thanh-toan-ncc' ? 'active' : '' }} pt-[5px]">
                                <a class="xxl:text-vw-[14] block text-[14px] !text-black/50 hover:!text-black" href="{{ url('dulieu', ['type' => 'trang-thai-thanh-toan-ncc', 'method' => '']) }}">
                                    Thanh toán NCC
                                </a>
                            </li>
                            <li class="xxl:mb-vw-[3] xxl:pt-vw-[5] {{ @$type == 'trang-thai-thanh-cong-no' ? 'active' : '' }} pt-[5px]">
                                <a class="xxl:text-vw-[14] block text-[14px] !text-black/50 hover:!text-black" href="{{ url('dulieu', ['type' => 'trang-thai-thanh-cong-no', 'method' => '']) }}">
                                    Thanh toán công nợ
                                </a>
                            </li>
                            <li class="xxl:mb-vw-[3] xxl:pt-vw-[5] {{ @$type == 'trang-thai-chi-ho' ? 'active' : '' }} pt-[5px]">
                                <a class="xxl:text-vw-[14] block text-[14px] !text-black/50 hover:!text-black" href="{{ url('dulieu', ['type' => 'trang-thai-chi-ho', 'method' => '']) }}">
                                    Trạng thái chi hộ
                                </a>
                            </li>
                        </ul>
                    </li>
                @endif
                @if (request()->userLogin()->hasAnyRole([ADMIN, CS]))
                    <li class="xxl:rounded-vw-[10] xxl:px-vw-[10] xxl:py-vw-[8] xxl:mb-vw-[2] {{ ($com ?? '') == 'dulieu' && in_array(@$type ?? '', ['loai-kien', 'hang-hoa']) ? 'active active_default' : '' }} mb-[2px] rounded-[10px] px-[10px] py-[8px]"
                        x-data="{ open: false }" :class="{ 'active': open }" @click.outside="open = false">
                        <a href="javascript:;" class="xxl:gap-x-vw-[5] relative flex items-center gap-x-[5px] !text-black/50" @click="if(!$el.parentElement.classList.contains('active_default')) open = !open">
                            <span class="xxl:w-vw-[25] xxl:h-vw-[25] inline-block h-[25px] w-[25px]">
                                <img class="w-full" src="{{ assets('assets/images/icon/icon_menu11.svg') }}" alt="Icon">
                            </span>
                            <span class="xxl:text-vw-[16] inline-block text-[16px]">Đơn vị</span>
                            <i class="xxl:w-vw-[8px] xxl:h-vw-[8px] absolute right-0 top-1/2 h-[8px] w-[8px] -translate-y-1/2">
                                <img class="w-full" src="{{ assets('assets/images/icon/icon_next.svg') }}" alt="Icon">
                            </i>
                        </a>
                        <ul class="xxl:!pl-vw-[30] xxl:!mt-vw-[3] m-0 !mt-[3px] p-0 !pl-[30px]" x-cloak x-transition x-show="open">
                            <li class="xxl:mb-vw-[3] xxl:pt-vw-[5] {{ @$type == 'loai-kien' ? 'active' : '' }} pt-[5px]">
                                <a class="xxl:text-vw-[14] block text-[14px] !text-black/50 hover:!text-black" href="{{ url('dulieu', ['type' => 'loai-kien', 'method' => '']) }}">
                                    Loại kiện
                                </a>
                            </li>
                            <li class="xxl:mb-vw-[3] xxl:pt-vw-[5] {{ @$type == 'hang-hoa' ? 'active' : '' }} pt-[5px]">
                                <a class="xxl:text-vw-[14] block text-[14px] !text-black/50 hover:!text-black" href="{{ url('dulieu', ['type' => 'hang-hoa', 'method' => '']) }}">
                                    Hàng hóa (Loại của kiện)
                                </a>
                            </li>
                        </ul>
                    </li>
                @endif
                @if (request()->userLogin()->hasAnyRole([ADMIN, CS]))
                    <li class="xxl:rounded-vw-[10] xxl:px-vw-[10] xxl:py-vw-[8] xxl:mb-vw-[2] {{ ($com ?? '') == 'dulieu' && in_array(@$type ?? '', ['loai-buu-gui', 'ly-do-gui-hang', 'hinh-thuc-gui-hang', 'delivery-term', 'hinh-thuc-van-chuyen','phuong-tien']) ? 'active active_default' : '' }} mb-[2px] rounded-[10px] px-[10px] py-[8px]"
                        x-data="{ open: false }" :class="{ 'active': open }" @click.outside="open = false">
                        <a href="javascript:void(0);" @click="if(!$el.parentElement.classList.contains('active_default')) open = !open" class="xxl:gap-x-vw-[5] relative flex items-center gap-x-[5px] !text-black/50">
                            <span class="xxl:w-vw-[25] xxl:h-vw-[25] inline-block h-[25px] w-[25px]">
                                <img class="w-full" src="{{ assets('assets/images/icon/icon_menu12.svg') }}" alt="Icon">
                            </span>
                            <span class="xxl:text-vw-[16] inline-block text-[16px]">Phân loại</span>
                            <i class="xxl:w-vw-[8px] xxl:h-vw-[8px] absolute right-0 top-1/2 h-[8px] w-[8px] -translate-y-1/2">
                                <img class="w-full" src="{{ assets('assets/images/icon/icon_next.svg') }}" alt="Icon">
                            </i>
                        </a>
                        <ul class="xxl:!pl-vw-[30] xxl:!mt-vw-[3] m-0 !mt-[3px] p-0 !pl-[30px]" x-cloak x-transition x-show="open">
                            <li class="xxl:mb-vw-[3] xxl:pt-vw-[5] {{ @$type == 'loai-buu-gui' ? 'active' : '' }} pt-[5px]">
                                <a class="xxl:text-vw-[14] block text-[14px] !text-black/50 hover:!text-black" href="{{ url('dulieu', ['type' => 'loai-buu-gui', 'method' => '']) }}">
                                    Loại bưu gửi
                                </a>
                            </li>
                            <li class="xxl:mb-vw-[3] xxl:pt-vw-[5] {{ @$type == 'ly-do-gui-hang' ? 'active' : '' }} pt-[5px]">
                                <a class="xxl:text-vw-[14] block text-[14px] !text-black/50 hover:!text-black" href="{{ url('dulieu', ['type' => 'ly-do-gui-hang', 'method' => '']) }}">
                                    Lý do gửi hàng
                                </a>
                            </li>
                            <li class="xxl:mb-vw-[3] xxl:pt-vw-[5] {{ @$type == 'hinh-thuc-gui-hang' ? 'active' : '' }} pt-[5px]">
                                <a class="xxl:text-vw-[14] block text-[14px] !text-black/50 hover:!text-black" href="{{ url('dulieu', ['type' => 'hinh-thuc-gui-hang', 'method' => '']) }}">
                                    Hình thức gửi hàng
                                </a>
                            </li>
                            <li class="xxl:mb-vw-[3] xxl:pt-vw-[5] {{ @$type == 'delivery-term' ? 'active' : '' }} pt-[5px]">
                                <a class="xxl:text-vw-[14] block text-[14px] !text-black/50 hover:!text-black" href="{{ url('dulieu', ['type' => 'delivery-term', 'method' => '']) }}">
                                    Delivery term
                                </a>
                            </li>
                            <li class="xxl:mb-vw-[3] xxl:pt-vw-[5] {{ @$type == 'phuong-tien' ? 'active' : '' }} pt-[5px]">
                                <a class="xxl:text-vw-[14] block text-[14px] !text-black/50 hover:!text-black" href="{{ url('dulieu', ['type' => 'phuong-tien', 'method' => '']) }}">
                                    Phương tiện
                                </a>
                            </li>
                        </ul>
                    </li>
                @endif
                @if (request()->userLogin()->hasAnyRole([ADMIN, CS]))
                    <li class="xxl:rounded-vw-[10] xxl:px-vw-[10] xxl:py-vw-[8] xxl:mb-vw-[2] {{ ($com ?? '') == 'place' && in_array(@$type ?? '', ['country', 'wards', 'province']) ? 'active active_default' : '' }} mb-[2px] rounded-[10px] px-[10px] py-[8px]"
                        x-data="{ open: false }" :class="{ 'active': open }" @click.outside="open = false">
                        <a href="javascript:;" class="xxl:gap-x-vw-[5] relative flex items-center gap-x-[5px] !text-black/50" @click="if(!$el.parentElement.classList.contains('active_default')) open = !open">
                            <span class="xxl:w-vw-[25] xxl:h-vw-[25] inline-block h-[25px] w-[25px]">
                                <img class="w-full" src="{{ assets('assets/images/icon/icon_menu13.svg') }}" alt="Icon">
                            </span>
                            <span class="xxl:text-vw-[16] inline-block text-[16px]">Quốc gia</span>
                            <i class="xxl:w-vw-[8px] xxl:h-vw-[8px] absolute right-0 top-1/2 h-[8px] w-[8px] -translate-y-1/2">
                                <img class="w-full" src="{{ assets('assets/images/icon/icon_next.svg') }}" alt="Icon">
                            </i>
                        </a>
                        <ul class="xxl:!pl-vw-[30] xxl:!mt-vw-[3] m-0 !mt-[3px] p-0 !pl-[30px]" x-cloak x-transition x-show="open">
                            <li class="xxl:mb-vw-[3] xxl:pt-vw-[5] {{ @$type == 'country' ? 'active' : '' }} pt-[5px]">
                                <a class="xxl:text-vw-[14] block text-[14px] !text-black/50 hover:!text-black" href="{{ url('place', ['place' => 'country', 'method' => '']) }}">
                                    Quốc gia
                                </a>
                            </li>
                            <li class="xxl:mb-vw-[3] xxl:pt-vw-[5] {{ @$type == 'province' ? 'active' : '' }} pt-[5px]">
                                <a class="xxl:text-vw-[14] block text-[14px] !text-black/50 hover:!text-black" href="{{ url('place', ['place' => 'province', 'method' => '']) }}">
                                    Tỉnh / Thành phố
                                </a>
                            </li>
                            <li class="xxl:mb-vw-[3] xxl:pt-vw-[5] {{ @$type == 'wards' ? 'active' : '' }} pt-[5px]">
                                <a class="xxl:text-vw-[14] block text-[14px] !text-black/50 hover:!text-black" href="{{ url('place', ['place' => 'wards', 'method' => '']) }}">
                                    Phường / Xã
                                </a>
                            </li>
                        </ul>
                    </li>
                @endif
                @if (request()->userLogin()->hasAnyRole([ADMIN, CS]))
                    <li class="xxl:rounded-vw-[10] xxl:px-vw-[10] xxl:py-vw-[8] xxl:mb-vw-[2] {{ ($com ?? '') == 'dulieu' && in_array(@$type ?? '', ['dai-ly', 'doi-tac-chung-chuyen', 'hang-bay', 'so-trang-thai', 'so-ghi-chu']) ? 'active active_default' : '' }} mb-[2px] rounded-[10px] px-[10px] py-[8px]"
                        x-data="{ open: false }" :class="{ 'active': open }" @click.outside="open = false">
                        <a href="javascript:;" class="xxl:gap-x-vw-[5] relative flex items-center gap-x-[5px] !text-black/50" @click="if(!$el.parentElement.classList.contains('active_default')) open = !open">
                            <span class="xxl:w-vw-[25] xxl:h-vw-[25] inline-block h-[25px] w-[25px]">
                                <img class="w-full" src="{{ assets('assets/images/icon/icon_menu14.svg') }}" alt="Icon">
                            </span>
                            <span class="xxl:text-vw-[16] inline-block text-[16px]">Đại lý</span>
                            <i class="xxl:w-vw-[8px] xxl:h-vw-[8px] absolute right-0 top-1/2 h-[8px] w-[8px] -translate-y-1/2">
                                <img class="w-full" src="{{ assets('assets/images/icon/icon_next.svg') }}" alt="Icon">
                            </i>
                        </a>
                        <ul class="xxl:!pl-vw-[30] xxl:!mt-vw-[3] m-0 !mt-[3px] p-0 !pl-[30px]" x-cloak x-transition x-show="open">
                            <li class="xxl:mb-vw-[3] xxl:pt-vw-[5] {{ @$type == 'dai-ly' ? 'active' : '' }} pt-[5px]">
                                <a class="xxl:text-vw-[14] block text-[14px] !text-black/50 hover:!text-black" href="{{ url('dulieu', ['type' => 'dai-ly', 'method' => '']) }}">Đại lý</a>
                            </li>
                            <li class="xxl:mb-vw-[3] xxl:pt-vw-[5] {{ @$type == 'hang-bay' ? 'active' : '' }} pt-[5px]">
                                <a class="xxl:text-vw-[14] block text-[14px] !text-black/50 hover:!text-black" href="{{ url('dulieu', ['type' => 'hang-bay', 'method' => '']) }}">Hãng bay</a>
                            </li>
                            <li class="xxl:mb-vw-[3] xxl:pt-vw-[5] {{ @$type == 'doi-tac-chung-chuyen' ? 'active' : '' }} pt-[5px]">
                                <a class="xxl:text-vw-[14] block text-[14px] !text-black/50 hover:!text-black" href="{{ url('dulieu', ['type' => 'doi-tac-chung-chuyen', 'method' => '']) }}">Đối
                                    tác chung chuyển</a>
                            </li>
                            <li class="xxl:mb-vw-[3] xxl:pt-vw-[5] {{ @$type == 'so-trang-thai' ? 'active' : '' }} pt-[5px]">
                                <a class="xxl:text-vw-[14] block text-[14px] !text-black/50 hover:!text-black" href="{{ url('dulieu', ['type' => 'so-trang-thai', 'method' => '']) }}">Sổ trạng
                                    thái</a>
                            </li>
                            <li class="xxl:mb-vw-[3] xxl:pt-vw-[5] {{ @$type == 'so-ghi-chu' ? 'active' : '' }} pt-[5px]">
                                <a class="xxl:text-vw-[14] block text-[14px] !text-black/50 hover:!text-black" href="{{ url('dulieu', ['type' => 'so-ghi-chu', 'method' => '']) }}">Sổ ghi
                                    chú</a>
                            </li>
                        </ul>
                    </li>
                @endif
                @if (request()->userLogin()->hasAnyRole([ADMIN, KETOAN]))
                    <li class="xxl:rounded-vw-[10] xxl:px-vw-[10] xxl:py-vw-[8] {{ ($com ?? '') == 'dulieu' && in_array(@$type ?? '', ['ty-gia-tien-te', 'phu-phi-ban', 'phu-phi-mua', 'loai-chi-ho', 'loai-chi-hhkh']) ? 'active active_default' : '' }} rounded-[10px] px-[10px] py-[8px]"
                        x-data="{ open: false }" :class="{ 'active': open }" @click.outside="open = false">
                        <a href="javascript:;" class="xxl:gap-x-vw-[5] relative flex items-center gap-x-[5px] !text-black/50" @click="if(!$el.parentElement.classList.contains('active_default')) open = !open">
                            <span class="xxl:w-vw-[25] xxl:h-vw-[25] inline-block h-[25px] w-[25px]">
                                <img class="w-full" src="{{ assets('assets/images/icon/icon_menu15.svg') }}" alt="Icon">
                            </span>
                            <span class="xxl:text-vw-[16] inline-block text-[16px]">Phụ phí</span>
                            <i class="xxl:w-vw-[8px] xxl:h-vw-[8px] absolute right-0 top-1/2 h-[8px] w-[8px] -translate-y-1/2">
                                <img class="w-full" src="{{ assets('assets/images/icon/icon_next.svg') }}" alt="Icon">
                            </i>
                        </a>
                        <ul class="xxl:!pl-vw-[30] xxl:!mt-vw-[3] m-0 !mt-[3px] p-0 !pl-[30px]" x-cloak x-transition x-show="open">
                            <li class="xxl:mb-vw-[3] xxl:pt-vw-[5] {{ @$type == 'phu-phi-mua' ? 'active' : '' }} pt-[5px]">
                                <a class="xxl:text-vw-[14] block text-[14px] !text-black/50 hover:!text-black" href="{{ url('dulieu', ['type' => 'phu-phi-mua', 'method' => '']) }}">Phụ phí
                                    (mua)</a>
                            </li>
                            <li class="xxl:mb-vw-[3] xxl:pt-vw-[5] {{ @$type == 'phu-phi-ban' ? 'active' : '' }} pt-[5px]">
                                <a class="xxl:text-vw-[14] block text-[14px] !text-black/50 hover:!text-black" href="{{ url('dulieu', ['type' => 'phu-phi-ban', 'method' => '']) }}">Phụ phí
                                    (bán)</a>
                            </li>
                            <li class="xxl:mb-vw-[3] xxl:pt-vw-[5] {{ @$type == 'loai-chi-ho' ? 'active' : '' }} pt-[5px]">
                                <a class="xxl:text-vw-[14] block text-[14px] !text-black/50 hover:!text-black" href="{{ url('dulieu', ['type' => 'loai-chi-ho', 'method' => '']) }}">Loại chi
                                    hộ</a>
                            </li>
                            <li class="xxl:mb-vw-[3] xxl:pt-vw-[5] {{ @$type == 'loai-chi-hhkh' ? 'active' : '' }} pt-[5px]">
                                <a class="xxl:text-vw-[14] block text-[14px] !text-black/50 hover:!text-black" href="{{ url('dulieu', ['type' => 'loai-chi-hhkh', 'method' => '']) }}">Loại chi
                                    HHKH</a>
                            </li>
                        </ul>
                    </li>
                @endif
            </ul>
        </div>
    @endif
    <div class="block-menu xxl:mb-vw-[15] mb-[15px]">
        <p class="xxl:text-vw-[16] mb-[10px] text-[16px] font-normal uppercase leading-normal !text-black/50">Cấu hình
        </p>
        <ul class="m-0 p-0">
            @if (request()->userLogin()->hasAnyRole([ADMIN]))
                <li class="xxl:rounded-vw-[10] xxl:px-vw-[10] xxl:py-vw-[8] xxl:mb-vw-[2] {{ ($com ?? '') == 'chinh-sach' && in_array(@$type ?? '', ['chinh-sach-dieu-khoan', 'bao-mat-thong-tin', 'quy-dinh-tao-don', 'quy-dinh-them-tai']) ? 'active active_default' : '' }} mb-[2px] rounded-[10px] px-[10px] py-[8px]"
                    x-data="{ open: false }" :class="{ 'active': open }" @click.outside="open = false">
                    <a href="javascript:;" class="xxl:gap-x-vw-[5] relative flex items-center gap-x-[5px] !text-black/50" @click="if(!$el.parentElement.classList.contains('active_default')) open = !open">
                        <span class="xxl:w-vw-[25] xxl:h-vw-[25] inline-block h-[25px] w-[25px]">
                            <img class="w-full" src="{{ assets('assets/images/icon_menu_chinhsach.svg') }}" alt="Icon">
                        </span>
                        <span class="xxl:text-vw-[16] inline-block text-[16px]">Chính sách</span>
                        <i class="xxl:w-vw-[8px] xxl:h-vw-[8px] absolute right-0 top-1/2 h-[8px] w-[8px] -translate-y-1/2">
                            <img class="w-full" src="{{ assets('assets/images/icon/icon_next.svg') }}" alt="Icon">
                        </i>
                    </a>
                    <ul class="xxl:!pl-vw-[30] xxl:!mt-vw-[3] m-0 !mt-[3px] p-0 !pl-[30px]" x-cloak x-transition x-show="open">
                        <li class="xxl:mb-vw-[3] xxl:pt-vw-[5] {{ @$type == 'quy-dinh-tao-don' ? 'active' : '' }} pt-[5px]">
                            <a class="xxl:text-vw-[14] block text-[14px] !text-black/50 hover:!text-black" href="{{ url('chinhsach', ['type' => 'quy-dinh-tao-don', 'method' => '']) }}">
                                Quy định tạo đơn
                            </a>
                        </li>
                        <li class="xxl:mb-vw-[3] xxl:pt-vw-[5] {{ @$type == 'quy-dinh-khai-hang' ? 'active' : '' }} pt-[5px]">
                            <a class="xxl:text-vw-[14] block text-[14px] !text-black/50 hover:!text-black" href="{{ url('chinhsach', ['type' => 'quy-dinh-khai-hang', 'method' => '']) }}">
                                Quy định khai hàng
                            </a>
                        </li>
                        <li class="xxl:mb-vw-[3] xxl:pt-vw-[5] {{ @$type == 'quy-dinh-them-tai' ? 'active' : '' }} pt-[5px]">
                            <a class="xxl:text-vw-[14] block text-[14px] !text-black/50 hover:!text-black" href="{{ url('chinhsach', ['type' => 'quy-dinh-them-tai', 'method' => '']) }}">
                                Quy định thêm tải
                            </a>
                        </li>
                        <li class="xxl:mb-vw-[3] xxl:pt-vw-[5] {{ @$type == 'chinh-sach-dieu-khoan' ? 'active' : '' }} pt-[5px]">
                            <a class="xxl:text-vw-[14] block text-[14px] !text-black/50 hover:!text-black" href="{{ url('chinhsach', ['type' => 'chinh-sach-dieu-khoan', 'method' => '']) }}">
                                Chính sách & điều khoản
                            </a>
                        </li>
                        <li class="xxl:mb-vw-[3] xxl:pt-vw-[5] {{ @$type == 'bao-mat-thong-tin' ? 'active' : '' }} pt-[5px]">
                            <a class="xxl:text-vw-[14] block text-[14px] !text-black/50 hover:!text-black" href="{{ url('chinhsach', ['type' => 'bao-mat-thong-tin', 'method' => '']) }}">
                                Bảo mật thông tin
                            </a>
                        </li>
                    </ul>
                </li>
            @endif
            <li class="xxl:rounded-vw-[10] xxl:px-vw-[10] xxl:py-vw-[8] xxl:mb-vw-[2] {{ in_array($com, ['company', 'photo', 'cap-nhat-thong-tin-ca-nhan']) || ($com == 'dulieu' && @$type == 'thong-bao') ? 'active active_default' : '' }} mb-[2px] rounded-[10px] px-[10px] py-[8px]"
                x-data="{ open: false }" :class="{ 'active': open }" @click.outside="open = false">
                <a href="javascript:;" class="xxl:gap-x-vw-[5] relative flex items-center gap-x-[5px] !text-black/50" @click="if(!$el.parentElement.classList.contains('active_default')) open = !open">
                    <span class="xxl:w-vw-[25] xxl:h-vw-[25] inline-block h-[25px] w-[25px]">
                        <img class="w-full" src="{{ assets('assets/images/icon/icon_menu16.svg') }}" alt="Icon">
                    </span>
                    <span class="xxl:text-vw-[16] inline-block text-[16px]">Cấu hình chung</span>
                    <i class="xxl:w-vw-[8px] xxl:h-vw-[8px] absolute right-0 top-1/2 h-[8px] w-[8px] -translate-y-1/2">
                        <img class="w-full" src="{{ assets('assets/images/icon/icon_next.svg') }}" alt="Icon">
                    </i>
                </a>
                <ul class="xxl:!pl-vw-[30] xxl:!mt-vw-[3] m-0 !mt-[3px] p-0 !pl-[30px]" x-cloak x-transition x-show="open">
                    @if (request()->userLogin()->hasAnyRole([ADMIN, CS, MANAGER, KETOAN]))
                        <li class="xxl:mb-vw-[3] xxl:pt-vw-[5] {{ @$type == 'thong-bao' ? 'active' : '' }} pt-[5px]">
                            <a class="xxl:text-vw-[14] block text-[14px] !text-black/50 hover:!text-black" href="{{ url('dulieu', ['type' => 'thong-bao', 'method' => '']) }}">Thông báo</a>
                        </li>
                    @endif
                    @if (request()->userLogin()->hasAnyRole([ADMIN]))
                        <li class="xxl:mb-vw-[3] xxl:pt-vw-[5] {{ @$type == 'logo' ? 'active' : '' }} pt-[5px]">
                            <a class="xxl:text-vw-[14] block text-[14px] !text-black/50 hover:!text-black" href="{{ url('photo', ['type' => 'logo']) }}">Logo</a>
                        </li>
                        <li class="xxl:mb-vw-[3] xxl:pt-vw-[5] {{ @$type == 'favicon' ? 'active' : '' }} pt-[5px]">
                            <a class="xxl:text-vw-[14] block text-[14px] !text-black/50 hover:!text-black" href="{{ url('photo', ['type' => 'favicon']) }}">Favicon</a>
                        </li>
                        <li class="xxl:mb-vw-[3] xxl:pt-vw-[5] {{ @$type == 'banner' ? 'active' : '' }} pt-[5px]">
                            <a class="xxl:text-vw-[14] block text-[14px] !text-black/50 hover:!text-black" href="{{ url('photo', ['type' => 'banner']) }}">Banner đăng nhập</a>
                        </li>
                        <li class="xxl:mb-vw-[3] xxl:pt-vw-[5] {{ @$type == 'social' ? 'active' : '' }} pt-[5px]">
                            <a class="xxl:text-vw-[14] block text-[14px] !text-black/50 hover:!text-black" href="{{ url('photo', ['type' => 'social'], ['act' => 'list']) }}">Social</a>
                        </li>
                        <li class="xxl:mb-vw-[3] xxl:pt-vw-[5] {{ @$type == 'chinh-sach-dieu-khoan' ? 'active' : '' }} pt-[5px]">
                            <a class="xxl:text-vw-[14] block text-[14px] !text-black/50 hover:!text-black" href="{{ url('company') }}">Thông tin công ty</a>
                        </li>
                    @endif
                    <li class="xxl:mb-vw-[3] xxl:pt-vw-[5] {{ @$com == 'cap-nhat-thong-tin-ca-nhan' ? 'active' : '' }} pt-[5px]">
                        <a class="xxl:text-vw-[14] block text-[14px] !text-black/50 hover:!text-black" href="{{ url('user.info') }}">Thông tin cá nhân</a>
                    </li>
                </ul>
            </li>

        </ul>
    </div>
</div>
@push('scripts')
    <script src="{{ assets('assets/js/smooth-scrollbar.js') }}"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            if (document.querySelector('#my-sidebar')) {
                Scrollbar.init(document.querySelector('#my-sidebar'), {
                    damping: 0.05,
                    continuousScrolling: false,
                });
            }
            if (document.querySelector('.scrollbar-eml')) {
                Scrollbar.init(document.querySelector('.scrollbar-eml'), {
                    damping: 0.05,
                    continuousScrolling: false,
                });
            }
        });
    </script>
@endpush
