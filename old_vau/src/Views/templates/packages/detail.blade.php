@extends('layout')
@section('content')
    <div class="page-package w-full">
        <h1 class="xxl:!text-vw-[20] xxl:!mb-vw-[15] !mb-[.9375rem] !text-[1.25rem] !font-[600] !leading-[normal]">
            MÃ TẢI: <span class="text-main-1">{{ $package->code }}</span>
        </h1>
        <div class="dashboard-package grid grid-cols-12 gap-x-[.625rem]" x-data="DetaiTaiHang()">
            <div class="list-packages col-span-7">
                <div class="box-wrapper-packages wrap-manager space-y-[1.25rem]">
                    <div class="header-package flex items-center justify-between">
                        <p class="title-dashboard">DANH SÁCH ĐƠN HÀNG</p>
                        <div class="search-table flex items-center justify-end gap-x-[0.7rem]">
                            <div>
                                <input type="text" x-model="keywords" placeholder="Tìm kiếm đơn hàng"
                                    class="placeholder:text-black/50">
                                <button type="button" @click="table.ajax.reload()">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="100%" height="100%"
                                        viewBox="0 0 24 24" fill="none">
                                        <path
                                            d="M16.6725 16.6412L21 21M19 11C19 15.4183 15.4183 19 11 19C6.58172 19 3 15.4183 3 11C3 6.58172 6.58172 3 11 3C15.4183 3 19 6.58172 19 11Z"
                                            class="stroke-black/50" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" />
                                    </svg>
                                </button>
                            </div>
                            <a href="javascript:;" data-bs-toggle="modal" data-bs-target="#exampleModalSearch"
                                class="xxl:gap-x-vw-[6] flex items-center gap-x-[6px] !text-black no-underline">
                                <button type="button"
                                    class="xxl:w-vw-[30] xxl:!rounded-vw-[8] xxl:p-vw-[5] xxl:h-vw-[30] bg-main-2 flex h-[30px] w-[30px] items-center justify-center !rounded-[8px] p-[5px]">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="100%" height="100%"
                                        viewBox="0 0 24 24" fill="none">
                                        <path
                                            d="M19 3H5C3.89543 3 3 3.89543 3 5V6.17157C3 6.70201 3.21071 7.21071 3.58579 7.58579L9.41421 13.4142C9.78929 13.7893 10 14.298 10 14.8284V20V20.2857C10 20.9183 10.7649 21.2351 11.2122 20.7878L12 20L13.4142 18.5858C13.7893 18.2107 14 17.702 14 17.1716V14.8284C14 14.298 14.2107 13.7893 14.5858 13.4142L20.4142 7.58579C20.7893 7.21071 21 6.70201 21 6.17157V5C21 3.89543 20.1046 3 19 3Z"
                                            stroke="black" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" />
                                    </svg>
                                </button>
                            </a>
                        </div>
                    </div>
                    <div class="header-status flex items-center justify-between">
                        <button type="button" class="!rounded-[0.625rem] text-[1rem] !font-medium"
                            :class="{ 'active': statusActive == 0 }"
                            @click="$dispatch('changestatusorder', { statusActive: 0 }),statusActive=0">
                            Tất cả <span x-text="`(${xStatus.all})`"></span>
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
                        @foreach ($statusOrder as $key => $v)
                            <button type="button" class="!rounded-[0.625rem] text-[1rem] !font-medium"
                                @click="$dispatch('changestatusorder', { statusActive: {{ $v->id }} }),statusActive={{ $v->id }}"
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
                    <div class="show-table-packages show-table-orders !mb-0">
                        <div class="wrap-table-manager">
                            <div class="table-data" x-init="initDataTable">
                                <table
                                    class="order-column table !border-[0] border-l-[0] border-solid !border-[#8C8C8C]/10 bg-[#F9FAFB]/50"
                                    id="DataTable" x-ref="DataTable">
                                    <thead class="text-white">
                                        <th
                                            class="th-first saveinfosender !justify-center !bg-[#F9FAFB] !px-[0.3vw] text-center text-[0.875rem] font-normal !text-[#7C7C7C] [&>.dt-column-title]:justify-center">
                                            STT
                                        </th>
                                        <th
                                            class="!bg-[#F9FAFB] !px-[0.3vw] text-left text-[0.875rem] font-normal !text-[#7C7C7C]">
                                            Mã đơn hàng</th>
                                        <th
                                            class="!bg-[#F9FAFB] !px-[0.3vw] text-left text-[0.875rem] font-normal !text-[#7C7C7C]">
                                            Ngày tạo</th>
                                        <th
                                            class="!bg-[#F9FAFB] !px-[0.3vw] text-left text-[0.875rem] font-normal !text-[#7C7C7C]">
                                            Ngày xuất</th>
                                        <th
                                            class="!bg-[#F9FAFB] !px-[0.3vw] text-left text-[0.875rem] font-normal !text-[#7C7C7C]">
                                            Tên Khách hàng</th>
                                        <th
                                            class="!bg-[#F9FAFB] !px-[0.3vw] text-left text-[0.875rem] font-normal !text-[#7C7C7C]">
                                            Cân nặng</th>
                                        <th
                                            class="!bg-[#F9FAFB] !px-[0.3vw] text-left text-[0.875rem] font-normal !text-[#7C7C7C]">
                                        </th>
                                    </thead>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
            <div class="list-packages col-span-5 space-y-[1.25rem]">
                <div class="block-detail-package">
                    <div class="box-wrapper-packages">
                        <p class="title-detail-package">Chi tiết hiển thị</p>
                        <div class="content-detail-package">
                            <div class="photo-qr-code w-[43%] text-center">
                                <p class="!border-main-1 mb-0 border">
                                    <img class="w-full" src="{{ assets_photo('package', '', $package->photo_qr) }}"
                                        alt="{{ $package->code }}">
                                </p>
                            </div>
                            <div class="content-info-package !space-y-[1rem]">
                                <p class="text-main-1 text-[1rem] font-semibold">Thông số cân nặng</p>
                                <ul class="m-0 space-y-[1rem] p-0">
                                    <li class="flex items-center justify-between">
                                        <p class="mb-0 text-black">Cân nặng ban đầu:</p>
                                        <p class="mb-0">{{ $package->tongcannangbandau }}</p>
                                    </li>
                                    <li class="flex items-center justify-between">
                                        <p class="mb-0 text-black">Cân nặng quy đổi:</p>
                                        <p class="mb-0">{{ $package->tongcannangquydoi }}</p>
                                    </li>
                                    <li class="flex items-center justify-between">
                                        <p class="text-main-1 mb-0">Cân nặng tính phí:</p>
                                        <p class="text-main-1 mb-0 !font-semibold">{{ $package->tongcannang }}</p>
                                    </li>
                                    <li class="flex items-center justify-between">
                                        <p class="text-update mb-0">Cân nặng Xuất kho:</p>
                                        <p class="text-update mb-0 !font-semibold">{{ $package->tongcannangxuatkho }}</p>
                                    </li>
                                    <li class="flex items-center justify-between">
                                        <p class="text-alert mb-0">Cân nặng Re-weight:</p>
                                        <p class="text-alert mb-0 !font-semibold">{{ $package->tongcannangrw }}</p>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="box-wrapper-packages">
                    <div class="flex items-center justify-end gap-x-[0.313rem]">
                        @empty(@$package->ngaychottai)
                            <button type="button" @click="UpdateTaiHang({{ TAIHANG_DA_CAP_NHAT }})"
                                class="cus-btn btn-out !bg-main-1 !border-main-1 hover:!bg-update hover:!border-update flex items-center justify-center gap-x-[0.4rem]">
                                <span class="inline-flex h-[1.25rem] w-[1.25rem]">
                                    <svg width="100%" height="100%" viewBox="0 0 20 20" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M5.83301 8.35733C6.22586 8.33333 6.71017 8.33333 7.33301 8.33333H12.6663C13.2892 8.33333 13.7735 8.33333 14.1663 8.35733M5.83301 8.35733C5.34274 8.38725 4.99492 8.45458 4.69803 8.60583C4.22762 8.8455 3.84517 9.22792 3.60549 9.69833C3.33301 10.2332 3.33301 10.9332 3.33301 12.3333V13.5C3.33301 14.9002 3.33301 15.6002 3.60549 16.135C3.84517 16.6054 4.22762 16.9878 4.69803 17.2275C5.23281 17.5 5.93287 17.5 7.33301 17.5H12.6663C14.0665 17.5 14.7665 17.5 15.3013 17.2275C15.7718 16.9878 16.1542 16.6054 16.3938 16.135C16.6663 15.6002 16.6663 14.9002 16.6663 13.5V12.3333C16.6663 10.9332 16.6663 10.2332 16.3938 9.69833C16.1542 9.22792 15.7718 8.8455 15.3013 8.60583C15.0044 8.45458 14.6566 8.38725 14.1663 8.35733M5.83301 8.35733V6.66667C5.83301 4.36548 7.69849 2.5 9.99967 2.5C12.3008 2.5 14.1663 4.36548 14.1663 6.66667V8.35733"
                                            stroke="white" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" />
                                    </svg>
                                </span>
                                Hoàn tất cập nhật tải hàng
                            </button>
                        @endempty
                        @if ($package->status == TAIHANG_DA_CAP_NHAT)
                            <button type="button" @click="UpdateTaiHang({{ TAIHANG_DA_XUAT_KHO }})"
                                class="cus-btn btn-out !bg-warn/80 !border-warn/80 hover:!bg-warn hover:!border-warn flex items-center justify-center gap-x-[0.4rem]">
                                Duyệt xuất kho
                            </button>
                        @endif
                        @if ($package->status == TAIHANG_DA_XUAT_KHO)
                            <button type="button" @click="UpdateTaiHang({{ TAIHANG_DANG_PHAT_HANG }})"
                                class="cus-btn btn-out !bg-main-1 !border-main-1 hover:!bg-update hover:!border-update flex items-center justify-center gap-x-[0.4rem]">
                                Duyệt phát hàng
                            </button>
                        @endif
                        <a href="{{ url('taihang.index') }}" class="cus-btn btn-out">Thoát</a>
                    </div>
                </div>
            </div>
            <template x-teleport="body">
                @include('packages.modal.xoadonhang')
            </template>
            <template x-teleport="body">
                @include('packages.modal.bolocdonhang')
            </template>
            <template x-teleport="body">
                <div class="modal fade" id="ModalCVCK" tabindex="-1" aria-labelledby="ModalCVCKLabel"
                    aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-body">
                                <div class="title-cvck flex items-center justify-between">
                                    <h5 class="text-main-1">Vui lòng chọn</h5>
                                    <button type="button" class="xxl:w-vw-[24] xxl:h-vw-[24] h-[24px] w-[24px]"
                                        data-bs-toggle="modal" data-bs-target="#ModalCVCK">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="100%" height="100%"
                                            viewBox="0 0 14 14" fill="none">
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
    </div>
    <script>
        const columns_table_order = [{
                data: 'stt2'
            },
            {
                data: 'madonhang'
            },
            {
                data: 'ngaytao'
            },
            {
                data: 'ngayxuat'
            },
            {
                data: 'salephutrach'
            },
            {
                data: 'cannang'
            },
            {
                data: 'thaotac'
            },
        ];
        var tableConfigOrder = {
            processing: false,
            serverSide: false,
            "ordering": false,
            "lengthChange": false,
            paging: false,
            searching: false,
            fixedColumns: {
                left: 0,
                right: 0
            },
            scrollCollapse: true,
            scrollX: true,
        };

        function DetaiTaiHang() {
            return {
                table: null,
                keywords: '',
                xListSelect: [],
                statusActive: 0,
                xStatus: @json($statusOrderChange),
                baseUrl: '{{ request()->root() }}',
                openModal(modal) {
                    this.modal = new bootstrap.Modal(document.getElementById(modal));
                    this.modal.show();
                },
                initDataTable() {
                    const root = this;
                    tableConfigOrder.language = {
                        url: BASE + 'assets/datatables/vi.json',
                    };
                    this.$nextTick(() => {
                        tableConfigOrder.ajax = {
                            'url': '{{ url('api.packages', ['method' => 'load-orders']) }}',
                            'type': 'POST',
                            'dataType': 'json',
                            'data': function(d) {
                                d.keywords = root.keywords;
                                d.id_package = '{{ $package->id }}';
                                d.fromdate = document.getElementById('chontungay_order').value;
                                d.todate = document.getElementById('toingay_order').value;
                                d.idbillstatus = document.getElementById('id_bill').value;
                                d.payment_khachhang = document.getElementById('payment_khachhang').value;
                                d.id_sale = document.getElementById('id_sale').value;
                                d.id_ctv = document.getElementById('id_ctv').value;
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
                        tableConfigOrder.columns = columns_table_order;
                        this.table = new DataTable(this.$refs.DataTable, tableConfigOrder);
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
                confirmCVCK(cvck = false) {
                    const idBill = this.xListSelect[0];
                    const newUrl = this.baseUrl + '/print/bill/' + idBill + '?cvck=' + (cvck ? 1 : 0);
                    this.xListSelect = [];
                    this.modal.hide();
                    this.$store.globalFunc.printBtn(newUrl);
                },
                async XoaDonHangKhoiTai() {
                    const root = this;
                    try {
                        holdonCustomOpen();
                        const response = await fetch(
                            '{{ url('api.packages', ['method' => 'remove-orders-from-package']) }}', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                },
                                body: JSON.stringify({
                                    list_id: this.xListSelect,
                                    id_package: '{{ $package->id }}',
                                })
                            });
                        const data = await response.json();
                        if (data.status == 'success') {
                            root.modal.hide();
                            ToastifySuccess(data.message);
                            window.location.reload();
                        } else {
                            root.xListSelect = [];
                            root.modal.hide();
                            ShowErrorMessage(data.message);
                        }
                    } catch (error) {
                        ShowErrorMessage('Đã có lỗi xảy ra, vui lòng thử lại sau!');
                    } finally {
                        holdonClose();
                    }
                },
                async UpdateTaiHang(status) {
                    const root = this;
                    try {
                        holdonCustomOpen();
                        const response = await fetch(
                            '{{ url('api.packages', ['method' => 'update-package-status']) }}', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                },
                                body: JSON.stringify({
                                    id_package: '{{ $package->id }}',
                                    status: status,
                                })
                            });
                        const data = await response.json();
                        if (data.status == 'success') {
                            ToastifySuccess(data.message);
                            window.location.reload();
                        } else {
                            ShowErrorMessage(data.message);
                        }
                    } catch (error) {
                        ShowErrorMessage('Đã có lỗi xảy ra, vui lòng thử lại sau!');
                    } finally {
                        holdonClose();
                    }
                }
            }
        }
    </script>
@endsection
