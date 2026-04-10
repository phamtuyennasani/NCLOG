@extends('layout')
@section('content')
    <div class="header-man-dashboard !block !w-full" x-data="DashboardShipper()">
        <div class="title-info flex items-center justify-between">
            <h3>Dashboard</h3>
            <p class="mb-0"><span>Từ:</span> {{ \Carbon\Carbon::now()->format('d/m/Y') }}</p>
        </div>
        <div class="box-info-nhanhang">
            <div class="title flex items-center justify-between">
                <div>
                    <p>Số đơn hàng chưa nhận</p>
                    <p><span x-text="sodonhangcanlay">{{ $sodonhangchuanhan->count() }}</span> đơn hàng</p>
                </div>
                <div>
                    <span>
                        <svg width="100%" height="100%" viewBox="0 0 48 48" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd" clip-rule="evenodd"
                                d="M24.0001 43.9999C33.6725 43.9999 41.5135 36.2323 41.5135 26.6505C41.5135 17.0688 33.6725 9.30127 24.0001 9.30127C14.3278 9.30127 6.48682 17.0688 6.48682 26.6505C6.48682 36.2323 14.3278 43.9999 24.0001 43.9999ZM24.0001 17.494C24.8061 17.494 25.4595 18.1413 25.4595 18.9398V26.0517L29.8969 30.4475C30.4669 31.0121 30.4669 31.9275 29.8969 32.4921C29.3269 33.0567 28.4029 33.0567 27.8329 32.4921L22.9681 27.6729C22.6945 27.4017 22.5407 27.0341 22.5407 26.6505V18.9398C22.5407 18.1413 23.1941 17.494 24.0001 17.494Z"
                                fill="white" />
                            <path fill-rule="evenodd" clip-rule="evenodd"
                                d="M16.481 4.67972C16.9082 5.35682 16.7004 6.2488 16.0169 6.67198L8.23314 11.4912C7.54962 11.9144 6.64922 11.7086 6.22204 11.0315C5.79484 10.3544 6.00262 9.4624 6.68614 9.0392L14.4699 4.21996C15.1534 3.79676 16.0538 4.0026 16.481 4.67972Z"
                                fill="white" />
                            <path fill-rule="evenodd" clip-rule="evenodd"
                                d="M31.5189 4.6797C31.9461 4.0026 32.8465 3.79676 33.5301 4.21996L41.3137 9.0392C41.9973 9.4624 42.2051 10.3544 41.7779 11.0315C41.3507 11.7086 40.4503 11.9144 39.7667 11.4912L31.9831 6.67198C31.2995 6.2488 31.0917 5.35682 31.5189 4.6797Z"
                                fill="white" />
                        </svg>

                    </span>
                </div>
            </div>
            <div class="time-nhanhang">
                <p class="mb-0">Thời gian lấy hàng gần nhất:
                    <span x-text="thoigianlayhanggannhat">{{ $latestTime }}</span>
                </p>
            </div>
        </div>
        <div class="body-shipper-main">
            <p class="!mb-[11px] text-[16px] font-semibold">Danh sách địa chỉ lấy hàng</p>
            <ul class="pickup_status justify-between gap-x-[5px] md:justify-center md:gap-x-[10px]">
                <li>
                    <button type="button" @click="pickup_status = {{ CHUA_NHAN_HANG_PICKUP }},table.ajax.reload()"
                        class="" :class="pickup_status == {{ CHUA_NHAN_HANG_PICKUP }} ? 'btn-active' : ''"
                        style="--color:{{ \NINACORE\Models\NewsModel::find(CHUA_NHAN_HANG_PICKUP)->options2['color'] }};--bg:{{ \Func::hexToRgba(\NINACORE\Models\NewsModel::find(CHUA_NHAN_HANG_PICKUP)->options2['color'], 0.2) }}">Chưa
                        nhận</button>
                </li>
                <li>
                    <button type="button" @click="pickup_status = {{ DANG_LAY_HANG_PICKUP }},table.ajax.reload()"
                        class="" :class="pickup_status == {{ DANG_LAY_HANG_PICKUP }} ? 'btn-active' : ''"
                        style="--color:{{ \NINACORE\Models\NewsModel::find(DANG_LAY_HANG_PICKUP)->options2['color'] }};--bg:{{ \Func::hexToRgba(\NINACORE\Models\NewsModel::find(DANG_LAY_HANG_PICKUP)->options2['color'], 0.2) }}">Đang
                        lấy</button>
                </li>
                <li>
                    <button type="button" @click="pickup_status = {{ DA_NHAN_HANG_PICKUP }},table.ajax.reload()"
                        class="" :class="pickup_status == {{ DA_NHAN_HANG_PICKUP }} ? 'btn-active' : ''"
                        style="--color:{{ \NINACORE\Models\NewsModel::find(DA_NHAN_HANG_PICKUP)->options2['color'] }};--bg:{{ \Func::hexToRgba(\NINACORE\Models\NewsModel::find(DA_NHAN_HANG_PICKUP)->options2['color'], 0.2) }}">Đã
                        nhận</button>
                </li>
                <li>
                    <button type="button" @click="pickup_status = 'tatcadon',table.ajax.reload()" class=""
                        :class="pickup_status == 'tatcadon' ? 'btn-active' : ''"
                        style="--color:#7C7C7C;--bg:rgba(124, 124, 124, 0.20)">Tất cả
                        đơn</button>
                </li>
            </ul>
            <div class="main-table">
                <div class="table-data" x-init="initDataTable">
                    <table class="!border-0 !border-none" width="100%" style="width:100%" id="DataTable"
                        x-ref="DataTable">
                        <thead class="hidden text-white">
                            <tr>
                                <td>Tên Đơn Hàng</td>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('scripts')
    <script>
        $('document').ready(function() {
            const header = $('header').outerHeight();
            const footer = $('footer').outerHeight();
            $('.main-content-page').css('min-height', `calc(100vh - ${header + footer}px)`);
        });
        const columns_table = [{
            data: 'main_info'
        }, ];
        var tableConfig = {
            processing: true,
            serverSide: false,
            "ordering": false,
            "lengthChange": false,
            scrollCollapse: false,
            scrollX: false
        };

        function DashboardShipper() {
            return {
                xLength: 20,
                sodonhangcanlay: {{ $sodonhangchuanhan->count() }},
                thoigianlayhanggannhat: '{{ $latestTime }}',
                table: null,
                pickup_status: {{ CHUA_NHAN_HANG_PICKUP }},
                initDataTable() {
                    const root = this;
                    tableConfig.language = {
                        url: BASE + 'assets/datatables/vi.json',
                    };
                    this.$nextTick(() => {
                        tableConfig.ajax = {
                            'url': '{{ url('api.order', ['method' => 'load-manager-sipper']) }}',
                            'type': 'POST',
                            'data': function(d) {
                                d.length = root.xLength;
                                d.pickup_status = root.pickup_status;
                                d.id_shipper = '{{ request()->userLogin()->id }}';
                            },
                            beforeSend: function() {
                                holdonCustomOpen();
                            },
                            "dataSrc": function(json) {
                                holdonClose();
                                root.thoigianlayhanggannhat = json.thoigianlayhanggannhat;
                                root.sodonhangcanlay = json.sodonhangcanlay;
                                return json.data;
                            }
                        };
                        tableConfig.columns = columns_table;
                        tableConfig.pageLength = this.xLength;
                        this.table = new DataTable(this.$refs.DataTable, tableConfig);
                    });
                },
                async changePickupStatus(status, id_order) {
                    holdonCustomOpen();
                    const data = await fetch(
                        '{{ url('api.order', ['method' => 'change-pickup-status-by-shipper']) }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                            },
                            body: JSON.stringify({
                                id_order: id_order,
                                pickup_status: status
                            })
                        });
                    const result = await data.json();
                    holdonClose();
                    this.pickup_status = status;
                    this.table.ajax.reload();
                }
            }
        }
    </script>
@endpush
