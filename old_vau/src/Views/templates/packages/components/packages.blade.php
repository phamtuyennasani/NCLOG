<div class="box-wrapper-packages wrap-manager space-y-[1.25rem]" x-data="Packages()">
    <div class="header-package flex items-center">
        <p class="title-dashboard">DANH SÁCH TẢI</p>
        <div class="tool flex items-center">
            <a href="javascript:;" class="xxl:gap-x-vw-[6] flex items-center gap-x-[6px] !text-black no-underline"
                data-bs-toggle="modal" data-bs-target="#ModalCreateTaiHang">
                <button type="button"
                    class="xxl:w-vw-[30] xxl:!rounded-vw-[8] xxl:p-vw-[7.5] xxl:h-vw-[30] bg-main-2 flex h-[30px] w-[30px] items-center justify-center !rounded-[8px] p-[7.5px]">
                    <svg xmlns="http://www.w3.org/2000/svg" width="100%" height="100%" viewBox="0 0 17 17"
                        fill="none">
                        <path d="M1 8.5H16M8.5 1V16" stroke="black" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" />
                    </svg>
                </button>
                <span class="xxl:text-vw-[16] inline-block text-[16px]">Tạo tải</span>
            </a>
            <button type="button" x-tooltip="Xoá tải" :class="{ 'cursor-not-allowed opacity-50': !xListSelect.length }"
                @click="openModal('XoaTaiHangModal')" :disabled="!xListSelect.length"
                class="xxl:w-vw-[30] xxl:!rounded-vw-[8] xxl:p-vw-[5] xxl:h-vw-[30] bg-main-2 flex h-[30px] w-[30px] items-center justify-center !rounded-[8px] p-[5px]">
                <svg width="100%" height="100%" viewBox="0 0 24 24" fill="none"
                    xmlns="http://www.w3.org/2000/svg">
                    <path d="M10 12V17" stroke="black" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" />
                    <path d="M14 12V17" stroke="black" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" />
                    <path d="M4 7H20" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    <path d="M6 10V18C6 19.6569 7.34315 21 9 21H15C16.6569 21 18 19.6569 18 18V10" stroke="black"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    <path d="M9 5C9 3.89543 9.89543 3 11 3H13C14.1046 3 15 3.89543 15 5V7H9V5Z" stroke="black"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </button>

            <a href="javascript:;" data-bs-toggle="modal" data-bs-target="#TaiHangSearch"
                class="xxl:gap-x-vw-[6] flex items-center gap-x-[6px] !text-black no-underline">
                <button type="button"
                    class="xxl:w-vw-[30] xxl:!rounded-vw-[8] xxl:p-vw-[5] xxl:h-vw-[30] bg-main-2 flex h-[30px] w-[30px] items-center justify-center !rounded-[8px] p-[5px]">
                    <svg xmlns="http://www.w3.org/2000/svg" width="100%" height="100%" viewBox="0 0 24 24"
                        fill="none">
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
        <button type="button" class="!rounded-[0.625rem] text-[1rem] !font-medium"
            :class="{ 'active': statusActive == 0 }"
            @click="$dispatch('changestatus', { statusActive: 0 }),statusActive=0">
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
        @foreach ($statusTaiHang as $key => $v)
            <button type="button" class="!rounded-[0.625rem] text-[1rem] !font-medium"
                @click="$dispatch('changestatus', { statusActive: {{ $v->id }} }),statusActive={{ $v->id }}"
                :class="{ 'active': statusActive == {{ $v->id }} }">
                {{ $v->name }} <span x-text="`(${xStatus.key_{{ $v->id }}})`"></span>
            </button>
            <span class="xxl:w-vw-[24] xxl:h-vw-[24] h-[24px] w-[24px]">
                <svg xmlns="http://www.w3.org/2000/svg" width="100%" height="100%" viewBox="0 0 24 24"
                    fill="none">
                    <path
                        d="M7.59691 8.10541C7.34931 7.96392 7.0451 7.96493 6.79846 8.10807C6.5518 8.25122 6.39999 8.51482 6.39999 8.8V15.2C6.39999 15.4852 6.5518 15.7488 6.79846 15.8919C7.0451 16.035 7.34931 16.0362 7.59691 15.8946L13.1969 12.6946C13.4462 12.5522 13.6 12.2871 13.6 12C13.6 11.7129 13.4462 11.4478 13.1969 11.3054L7.59691 8.10541Z"
                        fill="black" />
                    <path d="M16 16H17.6V8H16V16Z" fill="black" />
                </svg>
            </span>
        @endforeach
    </div>
    <div class="show-table-packages !mb-0">
        <div class="wrap-table-manager">
            <div class="table-data" x-init="initDataTable">
                <table
                    class="order-column table !border-[0] border-l-[0] border-solid !border-[#8C8C8C]/10 bg-[#F9FAFB]/50"
                    id="DataTable" x-ref="DataTable">
                    <thead class="text-white">
                        <th
                            class="th-first saveinfosender min-w-[5rem] !bg-[#F9FAFB] !px-[0.3vw] text-center text-[0.875rem] font-normal !text-[#7C7C7C]">
                            STT
                        </th>
                        <th class="!bg-[#F9FAFB] !px-[0.3vw] text-left text-[0.875rem] font-normal !text-[#7C7C7C]">
                            Mã tải</th>
                        <th class="!bg-[#F9FAFB] !px-[0.3vw] text-left text-[0.875rem] font-normal !text-[#7C7C7C]">
                            Ngày tạo</th>
                        <th class="!bg-[#F9FAFB] !px-[0.3vw] text-left text-[0.875rem] font-normal !text-[#7C7C7C]">
                            Ngày xuất</th>
                        <th class="!bg-[#F9FAFB] !px-[0.3vw] text-left text-[0.875rem] font-normal !text-[#7C7C7C]">
                            OPS phụ trách</th>
                        <th class="!bg-[#F9FAFB] !px-[0.3vw] text-left text-[0.875rem] font-normal !text-[#7C7C7C]">
                            Trạng thái</th>
                        <th class="!bg-[#F9FAFB] !px-[0.3vw] text-left text-[0.875rem] font-normal !text-[#7C7C7C]">
                            Tổng cân nặng</th>
                    </thead>
                </table>
            </div>
        </div>
    </div>
    <template x-teleport="body">
        @include('packages.modal.boloctai')
    </template>
    <template x-teleport="body">
        @include('packages.modal.taotai')
    </template>
    <template x-teleport="body">
        @include('packages.modal.xoatai')
    </template>
    <template x-teleport="body">
        @include('packages.modal.huytai')
    </template>
</div>
<script>
    const columns_table_package = [{
            data: 'stt'
        },
        {
            data: 'matai'
        },
        {
            data: 'ngaytao'
        },
        {
            data: 'ngayxuat'
        },
        {
            data: 'ops_phutrach'
        },
        {
            data: 'trangthai'
        },
        {
            data: 'cannang'
        },
    ];
    var tableConfigPackage = {
        processing: true,
        serverSide: true,
        "ordering": false,
        "lengthChange": false,
        paging: true,
        searching: false,
        fixedColumns: {
            left: 0,
            right: 0
        },
        scrollCollapse: true,
        scrollX: true,
    };

    function Packages() {
        return {
            statusActive: 0,
            xStatus: @json($statusBillChange),
            CheckAll: false,
            xLength: 12,
            xListSelect: [],
            table: null,
            initDataTable() {
                const root = this;
                tableConfigPackage.language = {
                    url: BASE + 'assets/datatables/vi.json',
                };
                this.$nextTick(() => {
                    tableConfigPackage.ajax = {
                        'url': '{{ url('api.packages', ['method' => 'load-tai']) }}',
                        'type': 'POST',
                        'dataType': 'json',
                        'data': function(d) {
                            d.length = root.xLength;
                            d.fromdate = document.getElementById('chontungay_package').value;
                            d.todate = document.getElementById('toingay_package').value;
                            d.status_package = document.getElementById('status_package').value;
                        },
                        beforeSend: function() {
                            holdonCustomOpen();
                        },
                        "dataSrc": function(json) {
                            root.xStatus = json.statusCounts;
                            return json.data;
                        },
                        complete: function() {
                            holdonClose();
                        }
                    };
                    tableConfigPackage.columns = columns_table_package;
                    tableConfigPackage.pageLength = this.xLength;
                    this.table = new DataTable(this.$refs.DataTable, tableConfigPackage);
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
            },
            format(content) {
                return (
                    '<div class="mb-0 bg-[#F3F4F6]/40 flex items-center justify-between p-[.8125rem]">' +
                    content + '</div>'
                );
            },
            openModal(modal) {
                this.modal = new bootstrap.Modal(document.getElementById(modal));
                this.modal.show();
            },
            async XoaTaiHang() {
                this.modal.hide();
                if (this.xListSelect.length == 0) {
                    ShowErrorMessage('Vui lòng chọn tài hàng để xóa !!');
                    return;
                }
                try {
                    holdonCustomOpen();
                    const response = await fetch('{{ url('api.packages', ['method' => 'xoa-tai-hang']) }}', {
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
                    } else {
                        ShowErrorMessage(result.message);
                    }
                } catch (error) {
                    console.error('Error:', error);
                    ShowErrorMessage('Đã xảy ra lỗi trong quá trình xóa tài hàng.');
                } finally {
                    holdonClose();
                }
            },
            async HuyTaiHang() {
                this.modal.hide();
                if (this.xListSelect.length == 0) {
                    ShowErrorMessage('Vui lòng chọn tài hàng để hủy !!');
                    return;
                }
                try {
                    holdonCustomOpen();
                    const response = await fetch('{{ url('api.packages', ['method' => 'huy-tai-hang']) }}', {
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
                        ShowSuccessMessage('Thành công.', 'Tài hàng đã được hủy thành công.');
                    } else {
                        ShowErrorMessage(result.message);
                    }
                } catch (error) {
                    console.error('Error:', error);
                    ShowErrorMessage('Đã xảy ra lỗi trong quá trình hủy tài hàng.');
                } finally {
                    holdonClose();
                }
            }
        }
    }
</script>
