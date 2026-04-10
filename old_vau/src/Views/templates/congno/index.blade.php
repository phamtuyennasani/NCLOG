@extends('layout')
@section('content')
    <div class="page-congno w-full" x-data="CongNo()">
        <h1 class="xxl:!text-vw-[20] xxl:!mb-vw-[15] !mb-[.9375rem] !text-[1.25rem] !font-[600] !leading-[normal]">
            Quản lý công nợ
        </h1>
        <div class="wrap-box-thongke grid grid-cols-6 gap-[.9375rem]" x-cloak>
            <div class="box-item-thongke-congno bg-main-2/60 rounded-[.625rem] p-[.625rem] text-black">
                <p class="title-box">Tổng công nợ</p>
                <div class="flex items-center justify-between">
                    <p class="total-price" x-text="formatVND(boxcongno?.tongcongno?.totalPrice.toString())"></p>
                    <p class="price-unit">VNĐ</p>
                </div>
                <p class="total-count mb-0" x-text="`Tổng ${boxcongno?.tongcongno?.count??0} công nợ`"></p>
            </div>
            <div class="box-item-thongke-congno bg-update rounded-[.625rem] p-[.625rem] text-white">
                <p class="title-box">Đã thanh toán</p>
                <div class="flex items-center justify-between">
                    <p class="total-price" x-text="formatVND(boxcongno?.dathanhtoan?.totalPrice.toString())"></p>
                    <p class="price-unit">VNĐ</p>
                </div>
                <p class="total-count mb-0" x-text="`Tổng ${boxcongno?.dathanhtoan?.count??0} công nợ`"></p>
            </div>
            <div class="box-item-thongke-congno bg-warn rounded-[.625rem] p-[.625rem] text-black">
                <p class="title-box">Chưa thanh toán</p>
                <div class="flex items-center justify-between">
                    <p class="total-price" x-text="formatVND(boxcongno?.chuathanhtoan?.totalPrice.toString())"></p>
                    <p class="price-unit">VNĐ</p>
                </div>
                <p class="total-count mb-0 !text-black/50" x-text="`Tổng ${boxcongno?.chuathanhtoan?.count??0} công nợ`">
                </p>
            </div>
            <div class="box-item-thongke-congno bg-alert rounded-[.625rem] p-[.625rem] text-white">
                <p class="title-box">Quá hạn</p>
                <div class="flex items-center justify-between">
                    <p class="total-price" x-text="formatVND(boxcongno?.quahan?.totalPrice.toString())"></p>
                    <p class="price-unit">VNĐ</p>
                </div>
                <p class="total-count mb-0" x-text="`Tổng ${boxcongno?.quahan?.count??0} công nợ`"></p>
            </div>
            @if (!request()->userLogin()->hasRole(CTV))
                <div class="box-item-thongke-congno bg-teal rounded-[.625rem] p-[.625rem] text-black">
                    <p class="title-box">Hoa hồng kinh doanh</p>
                    <div class="flex items-center justify-between">
                        <p class="total-price" x-text="formatVND(boxcongno?.hoahongsale?.totalPrice.toString())"></p>
                        <p class="price-unit">VNĐ</p>
                    </div>
                    <p class="total-count mb-0" x-text="`${boxcongno?.hoahongsale?.phantram??0}%`"></p>
                </div>
            @endif
        </div>
        <div class="wrap-manager space-y-[.9375rem]">
            <div class="header-manager flex items-center justify-between">
                <div class="header-left-manager flex items-center">
                    <h2>Danh sách công nợ</h2>
                    <div class="group-button-manager xxl:gap-x-vw-[15] flex items-center gap-x-[15px]">
                        @if (!request()->userLogin()->hasRole(CTV))
                            <a href="javascript:;" data-bs-toggle="modal" data-bs-target="#ModalCreateCongNo" class="xxl:gap-x-vw-[6] flex items-center gap-x-[6px] !text-black no-underline">
                                <button type="button" class="xxl:w-vw-[30] xxl:!rounded-vw-[8] xxl:p-vw-[7.5] xxl:h-vw-[30] bg-main-2 flex h-[30px] w-[30px] items-center justify-center !rounded-[8px] p-[7.5px]">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="100%" height="100%" viewBox="0 0 17 17" fill="none">
                                        <path d="M1 8.5H16M8.5 1V16" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </button>
                                <span class="xxl:text-vw-[16] inline-block text-[16px]">Tạo công nợ</span>
                            </a>
                            @if (request()->userLogin()->hasRole(ADMIN))
                                <button @click="openModal('XoaCongNoModal')" type="button" x-tooltip="Xoá công nợ"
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
                        @endif
                    </div>
                </div>
                <div class="header-right-manager xxl:gap-x-vw-[12] flex items-center justify-end gap-x-[12px]">
                    <div class="search-table">
                        <div>
                            <input type="text" x-model="keywords" placeholder="Tìm kiếm ghi nợ khách" class="placeholder:text-black/50">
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
            <div class="header-status flex items-center justify-start !gap-x-[.625rem]">
                <button type="button" class="!rounded-[0.625rem] text-[1rem] !font-medium" :class="{ 'active': statusActive == 0 }" @click="$dispatch('changestatus', { statusActive: 0 }),statusActive=0">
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
                @foreach ($statusCongno as $key => $v)
                    <button type="button" class="!rounded-[0.625rem] text-[1rem] !font-medium" @click="$dispatch('changestatus', { statusActive: {{ $v->id }} }),statusActive={{ $v->id }}"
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
                    <table class="order-column table !border-[0] border-l-[0] border-solid border-[#F9FAFB] bg-[#F9FAFB]/50" id="DataTable" x-ref="DataTable">
                        <thead class="text-white">
                            <th class="th-first saveinfosender min-w-[5rem] !bg-[#F9FAFB] !px-[0.6vw] text-center text-[0.875rem] font-normal !text-[#7C7C7C]">
                                <label for="order-check-bill-all" class="inline-flex cursor-pointer text-[0.875rem]">
                                    <input x-model="CheckAll" type="checkbox" name="" id="order-check-bill-all">
                                    <i class="!border-main-2 bg-main-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="12" height="10" viewBox="0 0 12 10" fill="none" preserveAspectRatio="none">
                                            <path d="M1.75 4.9999L4.58 7.8299L10.25 2.16992" class="stroke-white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"></path>
                                        </svg>
                                    </i>
                                </label>
                                STT
                            </th>
                            <th class="!bg-[#F9FAFB] !px-[0.6vw] text-left text-[0.875rem] font-normal !text-[#7C7C7C]">
                                Tên khách hàng</th>
                            <th class="!bg-[#F9FAFB] !px-[0.6vw] text-left text-[0.875rem] font-normal !text-[#7C7C7C]">
                                Mã công nợ</th>
                            <th class="!bg-[#F9FAFB] !px-[0.6vw] text-left text-[0.875rem] font-normal !text-[#7C7C7C]">
                                Ngày tạo</th>
                            <th class="!bg-[#F9FAFB] !px-[0.6vw] text-left text-[0.875rem] font-normal !text-[#7C7C7C]">
                                Kế toán phụ trách</th>
                            <th class="!bg-[#F9FAFB] !px-[0.6vw] text-center text-[0.875rem] font-normal !text-[#7C7C7C]">
                                Trạng thái thanh toán</th>
                            <th class="!bg-[#F9FAFB] !px-[0.6vw] text-center text-[0.875rem] font-normal !text-[#7C7C7C]">
                                Tổng tiền</th>
                            <th class="!bg-[#F9FAFB] !px-[0.6vw] text-center text-[0.875rem] font-normal !text-[#7C7C7C]">
                                Còn lại</th>
                            <th class="!bg-[#F9FAFB] !px-[0.6vw] text-center text-[0.875rem] font-normal !text-[#7C7C7C]">
                                Ngày thanh toán</th>
                            <th class="!bg-[#F9FAFB] !px-[0.6vw] text-left text-[0.875rem] font-normal !text-[#7C7C7C]">
                                Sale phụ trách</th>
                            <th class="!bg-[#F9FAFB] !px-[0.6vw] !text-center text-[0.875rem] font-normal !text-[#7C7C7C]">
                            </th>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
        <template x-teleport="body">
            @include('congno.modal.boloc')
        </template>
        <template x-teleport="body">
            @include('congno.modal.taocongno')
        </template>
        <template x-teleport="body">
            @include('congno.modal.huycongno')
        </template>
        <template x-teleport="body">
            @include('congno.modal.xoacongno')
        </template>
    </div>
@endsection
@push('scripts')
    <script>
        const columns_table = [{
                data: 'stt'
            },
            {
                data: 'tenkhachhang'
            },
            {
                data: 'macongno'
            },
            {
                data: 'ngaytao'
            },
            {
                data: 'ketoanphutrach'
            },
            {
                data: 'trangthaithanhtoan'
            },
            {
                data: 'tongtien'
            },
            {
                data: 'conlai'
            },
            {
                data: 'ngaythanhtoan'
            },
            {
                data: 'salephutrach'
            },
            {
                data: 'thaotac'
            },
        ];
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

        function CongNo() {
            return {
                keywords: '',
                statusActive: 0,
                CheckAll: false,
                xLength: 20,
                table: null,
                xListSelect: [],
                boxcongno: [],
                disabledThanhToan: true,
                xStatus: @json($statusBillChange),
                modal: null,
                initDataTable() {
                    const root = this;
                    tableConfig.language = {
                        url: BASE + 'assets/datatables/vi.json',
                    };
                    this.$nextTick(() => {
                        tableConfig.ajax = {
                            'url': '{{ url('api.congno', ['method' => 'load-cong-no']) }}',
                            'type': 'POST',
                            'dataType': 'json',
                            'data': function(d) {
                                d.length = root.xLength;
                                d.keywords = root.keywords;
                                d.fromdate = document.getElementById('chontungay').value;
                                d.todate = document.getElementById('toingay').value;
                                d.status = document.getElementById('status').value;
                                d.id_sale = document.getElementById('id_sale').value;
                                d.id_ctv = document.getElementById('id_ctv').value;
                            },
                            beforeSend: function() {
                                holdonCustomOpen();
                            },
                            "dataSrc": function(json) {
                                root.xStatus = json.statusCounts;
                                root.boxcongno = json.listboxCongno;
                                if (document.getElementById('status').value == {{ CONG_NO_DA_CHOT }}) {
                                    root.disabledThanhToan = false;
                                } else {
                                    root.disabledThanhToan = true;
                                }
                                return json.data;
                            },
                            complete: function() {
                                holdonClose();
                            }
                        };
                        tableConfig.columns = columns_table;
                        tableConfig.pageLength = this.xLength;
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
                    this.$watch('statusActive', (value) => {
                        this.table.ajax.reload();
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
                format(content) {
                    return (
                        '<div class="mb-0 bg-[#F3F4F6]/50 flex items-center justify-between p-[.8125rem] pl-[7.5%]">' +
                        content + '</div>'
                    );
                },
                async ThanhToanCongNo() {
                    if (this.xListSelect.length == 0) {
                        ShowErrorMessage('Vui lòng chọn công nợ để thanh toán !!');
                        return;
                    }
                    try {
                        holdonCustomOpen();
                        const response = await fetch('{{ url('api.congno', ['method' => 'thanh-toan-cong-no']) }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                            },
                            body: JSON.stringify({
                                list_id: this.xListSelect,
                            }),
                        });
                        const result = await response.json();
                    } catch (error) {
                        console.error('Error:', error);
                        ShowErrorMessage('Đã xảy ra lỗi trong quá trình thanh toán công nợ.');
                    } finally {
                        holdonClose();
                    }
                },
                search() {
                    this.table.ajax.reload();
                    this.$dispatch('closemodal');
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
                        ShowErrorMessage('Đã xảy ra lỗi trong quá trình xuất debit công nợ.');
                    } finally {
                        holdonClose();
                    }
                },
                formatVND(value) {
                    if (!value) return 0;
                    let numericValue = parseFloat(value.replace(/(?!^-)[^0-9]/g, ''), 10);
                    return numericValue.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
                },
                openModal(modal) {
                    this.modal = new bootstrap.Modal(document.getElementById(modal));
                    this.modal.show();
                },
                async UpdateHuyCongNo() {
                    this.modal.hide();
                    if (this.xListSelect.length == 0) {
                        ShowErrorMessage('Vui lòng chọn công nợ để hủy !!');
                        return;
                    }
                    try {
                        holdonCustomOpen();
                        const response = await fetch('{{ url('api.congno', ['method' => 'huy-cong-no']) }}', {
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
                        ShowErrorMessage('Đã xảy ra lỗi trong quá trình hủy công nợ.');
                    } finally {
                        holdonClose();
                    }
                },
                async UpdateXoaCongNo() {
                    this.modal.hide();
                    if (this.xListSelect.length == 0) {
                        ShowErrorMessage('Vui lòng chọn công nợ để hủy !!');
                        return;
                    }
                    try {
                        holdonCustomOpen();
                        const response = await fetch('{{ url('api.congno', ['method' => 'xoa-cong-no']) }}', {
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
                        ShowErrorMessage('Đã xảy ra lỗi trong quá trình xóa công nợ.');
                    } finally {
                        holdonClose();
                    }
                }
            }
        }
    </script>
@endpush
