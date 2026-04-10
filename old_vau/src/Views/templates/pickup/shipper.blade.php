@extends('mobile')
@section('content')
<div class="header-man-dashboard !block !w-full" x-data="DashboardShipper()">
    <div class="title-info flex items-center justify-between mb-[13px]">
        <h3 class="!text-[18px] text-[#00B389] !font-bold">Dashboard</h3>
        <p class="mb-0 !text-[14px] text-[#7C7C7C] "><span class="text-[#00B389] !font-bold">Từ:</span> {{ \Carbon\Carbon::now()->subDays(30)->format('d/m/Y') }} - {{ \Carbon\Carbon::now()->format('d/m/Y') }}</p>
    </div>
    <div class="rounded-[10px] mb-[20px] bg-[#00B389] p-[20px]">
        <div class="top-head mb-[20px] flex gap-x-[10px] items-start justify-between">
            <div class="text-box flex-1 text-white font-semibold">
                <p class="!mb-[6px] text-[16px]">Đơn hàng chưa nhận</p>
                <p class="mb-0 text-[30px] leading-[36px]"><span x-text="donchuanhan"></span> đơn hàng</p>
            </div>
            <div class="icon-box w-[48px] h-[48px] ">
                <span class="inline-block">
                    <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 48 48" fill="none">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M24.0001 43.9999C33.6725 43.9999 41.5135 36.2323 41.5135 26.6505C41.5135 17.0688 33.6725 9.30127 24.0001 9.30127C14.3278 9.30127 6.48682 17.0688 6.48682 26.6505C6.48682 36.2323 14.3278 43.9999 24.0001 43.9999ZM24.0001 17.494C24.8061 17.494 25.4595 18.1413 25.4595 18.9398V26.0517L29.8969 30.4475C30.4669 31.0121 30.4669 31.9275 29.8969 32.4921C29.3269 33.0567 28.4029 33.0567 27.8329 32.4921L22.9681 27.6729C22.6945 27.4017 22.5407 27.0341 22.5407 26.6505V18.9398C22.5407 18.1413 23.1941 17.494 24.0001 17.494Z" fill="white"/>
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M16.481 4.67972C16.9082 5.35682 16.7004 6.2488 16.0169 6.67198L8.23314 11.4912C7.54962 11.9144 6.64922 11.7086 6.22204 11.0315C5.79484 10.3544 6.00262 9.4624 6.68614 9.0392L14.4699 4.21996C15.1534 3.79676 16.0538 4.0026 16.481 4.67972Z" fill="white"/>
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M31.5189 4.6797C31.9461 4.0026 32.8465 3.79676 33.5301 4.21996L41.3137 9.0392C41.9973 9.4624 42.2051 10.3544 41.7779 11.0315C41.3507 11.7086 40.4503 11.9144 39.7667 11.4912L31.9831 6.67198C31.2995 6.2488 31.0917 5.35682 31.5189 4.6797Z" fill="white"/>
                    </svg>
                </span>
            </div>
        </div>
        <div class="bottom-head">
            <p x-show="thoigianlayhanggannhat!=null" class="mb-0 text-white text-[14px]">Thời gian lấy hàng gần nhất: <span class="inline-block font-semibold" x-text="thoigianlayhanggannhat">12:00 PM (23/07/2025)</span></p>
        </div>
    </div>
    <div class="wrap-info-text mb-[10px]">
        <h4 class="text-[16px] !mb-[10px] !font-semibold">Danh sách địa chỉ lấy hàng</h4>
        <div class="group-button flex items-center justify-between md:justify-start gap-x-[15px]">
            <button class="!rounded-[5px] p-[8px] font-semibold !text-[14px]" @click="statusActive={{PICKUP_MOI_TAO}}" :style="(statusActive=={{PICKUP_MOI_TAO}}?'background:{{\Func::hexToRgba(\NINACORE\Models\NewsModel::find(PICKUP_MOI_TAO)->options2['color'],'0.2')}};color: #{{\NINACORE\Models\NewsModel::find(PICKUP_MOI_TAO)->options2['color']}}':'color: #{{\NINACORE\Models\NewsModel::find(PICKUP_MOI_TAO)->options2['color']}}')">Chưa nhận</button>
            <button class="!rounded-[5px] p-[8px] font-semibold !text-[14px]" @click="statusActive={{PICKUP_DANG_LAY_HANG}}" :style="(statusActive=={{PICKUP_DANG_LAY_HANG}}?'background:{{\Func::hexToRgba(\NINACORE\Models\NewsModel::find(PICKUP_DANG_LAY_HANG)->options2['color'],'0.2')}};color: #{{\NINACORE\Models\NewsModel::find(PICKUP_DANG_LAY_HANG)->options2['color']}}':'color: #{{\NINACORE\Models\NewsModel::find(PICKUP_DANG_LAY_HANG)->options2['color']}}')">Đang lấy</button>
            <button class="!rounded-[5px] p-[8px] font-semibold !text-[14px]" @click="statusActive={{PICKUP_DA_LAY_HANG}}" :style="(statusActive=={{PICKUP_DA_LAY_HANG}}?'background:{{\Func::hexToRgba(\NINACORE\Models\NewsModel::find(PICKUP_DA_LAY_HANG)->options2['color'],'0.2')}};color: #{{\NINACORE\Models\NewsModel::find(PICKUP_DA_LAY_HANG)->options2['color']}}':'color: #{{\NINACORE\Models\NewsModel::find(PICKUP_DA_LAY_HANG)->options2['color']}}')">Đã nhận</button>
            <button class="!rounded-[5px] p-[8px] font-semibold !text-[14px] text-[#7C7C7C]" :style="(statusActive==0?'background:{{\Func::hexToRgba('7C7C7C','0.2')}};color: #7C7C7C':'color: #7C7C7C')" @click="statusActive=0">Tất cả đơn</button>
        </div>
    </div>
    <div class="main-table main-table-shipper bg-white p-[5px] rounded-[5px]">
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
@push('scripts')
    <script>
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
        function DashboardShipper(){
            return{
                xLength: 40,
                table: null,
                donchuanhan:0,
                thoigianlayhanggannhat:null,
                statusActive:{{PICKUP_MOI_TAO}},
                init(){
                    this.$watch('statusActive', (value)=>{
                        this.table.ajax.reload();
                    });
                },
                initDataTable(){
                    const root = this;
                    tableConfig.language = {
                        url: BASE + 'assets/datatables/vi.json',
                    };
                    this.$nextTick(() => {
                        tableConfig.ajax = {
                            'url': '{{ url('api.pickup', ['method' => 'load-pickup-shipper']) }}',
                            'type': 'POST',
                            'data': function(d) {
                                d.length = root.xLength;
                                d.pickup_status = root.statusActive;
                                d.id_shipper = '{{ request()->userLogin()->id }}';
                            },
                            beforeSend: function() {
                                holdonCustomOpen();
                            },
                            "dataSrc": function(json) {
                                holdonClose();
                                root.donchuanhan = json.donchuanhan;
                                root.thoigianlayhanggannhat = json.thoigianlayhanggannhat;
                                return json.data;
                            }
                        };
                        tableConfig.columns = columns_table;
                        tableConfig.pageLength = this.xLength;
                        this.table = new DataTable(this.$refs.DataTable, tableConfig);
                    });
                },
                async XacNhanPickUp(id){
                    try{
                        holdonCustomOpen();
                        const response = await fetch('{{ url('api.pickup', ['method' => 'xac-nhan-pickup']) }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                            },
                            body: JSON.stringify({
                                id_pickup: id,
                            }),
                        });
                        const data = await response.json();
                        if(data.status=='success'){
                            this.table.ajax.reload();
                        } else{
                            ShowErrorMessage('Đã xảy ra lỗi trong quá trình xác nhận pickup.');
                        }
                    } catch(err){

                    } finally{
                        holdonClose();
                    }
                },
                async HuyNhanPickUp(id){
                    try{
                        holdonCustomOpen();
                        const response = await fetch('{{ url('api.pickup', ['method' => 'huy-nhan-pickup']) }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                            },
                            body: JSON.stringify({
                                id_pickup: id,
                            }),
                        });
                        const data = await response.json();
                        if(data.status=='success'){
                            this.table.ajax.reload();
                        } else{
                            ShowErrorMessage('Đã xảy ra lỗi trong quá trình hủy nhận pickup.');
                        }
                    } catch(err){

                    } finally{
                        holdonClose();
                    }
                },
                
            }
        }
    </script>
@endpush
@endsection