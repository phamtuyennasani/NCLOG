@extends('layout')
@section('content')
    <div class="wrap-manager space-y-[1.25rem]" x-data="DataTableManager()">
        <div class="header-manager flex items-center justify-between">
            <div class="header-left-manager flex items-center">
                <h1>Danh sách Pickup</h1>
                <div class="group-button-manager xxl:gap-x-vw-[15] flex items-center gap-x-[15px]">
                    @if (request()->userLogin()->hasAnyRole([ADMIN, CS, SALE, CTV]))
                        <a data-bs-toggle="modal" data-bs-target="#ModalCreateCongNo" @click="$dispatch('createpickup')" href="javascript:;" class="xxl:gap-x-vw-[6] flex items-center gap-x-[6px] !text-black no-underline">
                            <button type="button" class="xxl:w-vw-[30] xxl:!rounded-vw-[8] xxl:p-vw-[7.5] xxl:h-vw-[30] bg-main-2 flex h-[30px] w-[30px] items-center justify-center !rounded-[8px] p-[7.5px]">
                                <svg xmlns="http://www.w3.org/2000/svg" width="100%" height="100%" viewBox="0 0 17 17" fill="none">
                                    <path d="M1 8.5H16M8.5 1V16" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </button>
                            <span class="xxl:text-vw-[16] inline-block text-[16px]">Tạo mới pickup</span>
                        </a>
                    @endif
                    @if (request()->userLogin()->hasAnyRole([ADMIN, MANAGER]))
                        <button type="button" x-tooltip="Xoá pickup" @click="if(xListSelect.length==0) {return ;};openModal('XoaDonHangModal')" 
                            :class="!(xListSelect.length > 0) ? 'cursor-not-allowed opacity-75' : ''"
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
        <div class="header-status flex items-center justify-start">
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
                <table class="order-column border-[#A2F0DD]/30 table !border-[0] border-l-[0] border-solid" id="DataTable" x-ref="DataTable">
                    <thead class="text-white">
                        <th class="th-first saveinfosender !bg-[#A2F0DD]/30 min-w-[5rem] !px-[0.6vw] text-center text-[0.875rem] font-normal !text-[#8C8C8C]">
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
                        <th class="!bg-[#A2F0DD]/30 !px-[0.6vw] text-left text-[0.875rem] font-normal !text-[#8C8C8C]">
                            Tên Shipper</th>
                        <th class="!bg-[#A2F0DD]/30 !px-[0.6vw] text-left text-[0.875rem] font-normal !text-[#8C8C8C]">
                            Phương tiện</th>
                        <th class="!bg-[#A2F0DD]/30 !px-[0.6vw] text-left text-[0.875rem] font-normal !text-[#8C8C8C]">
                            Người tạo</th>
                        <th class="!bg-[#A2F0DD]/30 !px-[0.6vw] text-left text-[0.875rem] font-normal !text-[#8C8C8C]">
                            Ngày tạo</th>
                        <th class="!bg-[#A2F0DD]/30 !px-[0.6vw] text-left text-[0.875rem] font-normal !text-[#8C8C8C]">
                            Ngày hẹn / Ngày nhận</th>
                        <th class="!bg-[#A2F0DD]/30 !px-[0.6vw] text-[0.875rem] font-normal text-center !text-[#8C8C8C]">
                            Trạng thái giao hàng</th>
                        <th class="!bg-[#A2F0DD]/30 !px-[0.6vw] text-center text-[0.875rem] font-normal !text-[#8C8C8C]">
                            Chi phí công</th>
                        <th class="!bg-[#A2F0DD]/30 !px-[0.6vw] text-left text-[0.875rem] font-normal !text-[#8C8C8C]">
                            Ghi chú</th>
                        <th class="!bg-[#A2F0DD]/30 !px-[0.6vw] !text-right text-[0.875rem] font-normal !text-[#8C8C8C]">
                            Thao tác</th>
                    </thead>
                </table>
            </div>
        </div>
        <template x-teleport="body">
            @include('pickup.modal.boloc')
        </template>
        <template x-teleport="body">
            @include('pickup.modal.create')
        </template>
        <div class="modal fade" id="XoaDonHangModal" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered !max-w-[23.073vw]">
                <div class="modal-content !rounded-[1.042vw]">
                    <div class="modal-header bg-alert !rounded-tl-[1.042vw] !rounded-tr-[1.042vw]">
                        <h5 class="modal-title flex items-center text-[1vw] font-bold !text-white" id="XoaDonHangModalLabel">
                            <span class="mr-[0.365vw] flex w-[1.042vw] items-center"><img src="@asset('assets/images/icon_alert.png')"
                                    alt=""></span>
                            Xác nhận xóa pickup
                        </h5>
                    </div>
                    <div class="modal-body !p-[0.729vw]">
                        <div class="flex items-center justify-between">
                            <p class="mb-0 flex-1 text-[0.833vw]">Bạn xác nhận xóa
                                các pickup được chọn?</p>
                            <p class="mb-0 ml-[0.2vw] w-[3.281vw]"><img src="@asset('assets/images/icon_xacnhan.png')" alt="">
                            </p>
                        </div>
                    </div>
                    <div class="modal-footer flex items-center !px-[1.406vw]">
                        <button @click="UpdateXoaPickUp()" type="button"
                            class="bg-alert mr-[0.3vw] rounded-[0.521vw] text-white">Có
                            tôi xác nhận</button>
                        <a href="javascript:void(0)" class="text-[0.8vw] !text-blue-500 no-underline"
                            data-bs-dismiss="modal">Hủy</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @push('scripts')
    <script>
        var tableConfig = {
            processing: false,
            serverSide: true,
            "ordering": false,
            "lengthChange": false,
            fixedColumns: {
                left: 0,
                right: 0
            },
            scrollCollapse: true,
            scrollX: true
        };
        const columns_table = [{
                data: 'stt'
            },
            {
                data: 'ten_shipper',
            },
            {
                data: 'phuong_tien'
            },
            {
                data: 'nguoi_tao'
            },
            {
                data: 'ngay_tao'
            },
            {
                data: 'ngay_hen_ngay_nhan'
            },
            {
                data: 'trang_thai'
            },
            {
                data: 'chi_phi_cong'
            },
            {
                data: 'ghi_chu'
            },
            {
                data: 'thaotac'
            },
        ];
        function DataTableManager() {
            return {
                xLength: 35,
                keywords: '',
                table: null,
                xListSelect: [],
                CheckAll: false,
                statusActive: 0,
                modal: null,
                xStatus: @json($statusBillChange),
                baseUrl: '{{ request()->root() }}',
                openModal(modal) {
                    this.modal = new bootstrap.Modal(document.getElementById(modal));
                    this.modal.show();
                },
                initDataTable(){
                    const root = this;
                    tableConfig.language = {
                        url: BASE + 'assets/datatables/vi.json',
                    };
                    this.$nextTick(() => {
                        tableConfig.ajax = {
                            'url': '{{ url('api.pickup', ['method' => 'load-manager']) }}',
                            'type': 'POST',
                            'data': function(d) {
                                d.length = root.xLength;
                                d.keywords = root.keywords;
                                d.fromdate = document.getElementById('chontungay').value;
                                d.todate = document.getElementById('toingay').value;
                                d.status = document.getElementById('id_status').value;
                                d.id_province = document.getElementById('id_city_search').value;
                                d.id_ward = document.getElementById('id_ward_search').value;
                                d.id_shipper = document.getElementById('id_shipper').value;
                            },
                            beforeSend: function() {
                                holdonCustomOpen();
                            },
                            "dataSrc": function(json) {
                                root.statusActive = document.getElementById('id_status').value;
                                root.xStatus = json.statusCounts;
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
                UpdatePickUp(id){
                    this.$dispatch('openmodalcreatepickup', { idpickupEdit: id });
                },
                search(){
                    const modal = bootstrap.Modal.getInstance(document.getElementById('exampleModalSearch'));
                    if(modal){
                        modal.hide();
                    }
                    this.table.ajax.reload();
                },
                async UpdateXoaPickUp(){
                    this.modal.hide();
                    if (this.xListSelect.length == 0) {
                        ShowErrorMessage('Vui lòng chọn pickup để xóa !!');
                        return;
                    }
                    try {
                        holdonCustomOpen();
                        const response = await fetch('{{ url('api.pickup', ['method' => 'xoa-pickup']) }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                            },
                            body: JSON.stringify({
                                list_id: this.xListSelect,
                            }),
                        });
                        const result = await response.json();
                        if (result.status == 'success') {
                            ToastifySuccess(result.message);
                            this.table.ajax.reload(null, false);
                            this.xListSelect = [];
                            this.CheckAll = false;
                        } else {
                            ShowErrorMessage(result.message);
                        }
                    } catch (error) {
                        console.error('Error:', error);
                        ShowErrorMessage('Đã xảy ra lỗi trong quá trình xóa pickup.');
                    } finally {
                        holdonClose();
                    }
                }
            }
        }
    </script>   
    @endpush
@endsection