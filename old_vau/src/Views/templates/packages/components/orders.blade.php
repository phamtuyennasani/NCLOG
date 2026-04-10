<div x-data="Orders()" class="space-y-[1.25rem]">
    <div class="box-wrapper-packages wrap-manager space-y-[1.25rem]">
        <div class="header-package flex items-center justify-between">
            <p class="title-dashboard">DANH SÁCH ĐƠN HÀNG</p>
            <div class="search-table">
                <div>
                    <input type="text" x-model="keywords" placeholder="Tìm kiếm đơn hàng" class="placeholder:text-black/50">
                    <button type="button" @click="table.ajax.reload()">
                        <svg xmlns="http://www.w3.org/2000/svg" width="100%" height="100%" viewBox="0 0 24 24" fill="none">
                            <path d="M16.6725 16.6412L21 21M19 11C19 15.4183 15.4183 19 11 19C6.58172 19 3 15.4183 3 11C3 6.58172 6.58172 3 11 3C15.4183 3 19 6.58172 19 11Z" class="stroke-black/50" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
        <div class="header-status flex items-center justify-between">
            <button type="button" class="!rounded-[0.625rem] text-[1rem] !font-medium" :class="{ 'active': statusActive == 0 }" @click="$dispatch('changestatusorder', { statusActive: 0 }),statusActive=0">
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
            @foreach ($statusOrder as $key => $v)
                <button type="button" class="!rounded-[0.625rem] text-[1rem] !font-medium" @click="$dispatch('changestatusorder', { statusActive: {{ $v->id }} }),statusActive={{ $v->id }}"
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
        <div class="show-table-packages show-table-orders !mb-0">
            <div class="wrap-table-manager">
                <div class="table-data" x-init="initDataTable">
                    <table class="order-column table !border-[0] border-l-[0] border-solid !border-[#8C8C8C]/10 bg-[#F9FAFB]/50" id="DataTable" x-ref="DataTable">
                        <thead class="text-white">
                            <th class="th-first saveinfosender !bg-[#F9FAFB] !px-[0.3vw] text-center text-[0.875rem] font-normal !text-[#7C7C7C]">
                                <label for="order-check-bill-all" class="inline-flex cursor-pointer text-[0.875rem]" :class="statusActive != {{ DA_NHAN_HANG }} ? 'pointer-events-none opacity-50' : ''">
                                    <input x-model="CheckAll" type="checkbox" name="" id="order-check-bill-all">
                                    <i class="!border-main-2 bg-main-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="12" height="10" viewBox="0 0 12 10" fill="none" preserveAspectRatio="none">
                                            <path d="M1.75 4.9999L4.58 7.8299L10.25 2.16992" class="stroke-[#8C8C8C]" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"></path>
                                        </svg>
                                    </i>
                                </label>
                            </th>
                            <th class="!bg-[#F9FAFB] !px-[0.3vw] text-left text-[0.875rem] font-normal !text-[#7C7C7C]">
                                Mã đơn hàng</th>
                            <th class="!bg-[#F9FAFB] !px-[0.3vw] text-left text-[0.875rem] font-normal !text-[#7C7C7C]">
                                Ngày tạo</th>
                            <th class="!bg-[#F9FAFB] !px-[0.3vw] text-left text-[0.875rem] font-normal !text-[#7C7C7C]">
                                Cân nặng</th>
                            <th class="!bg-[#F9FAFB] !px-[0.3vw] text-center text-[0.875rem] font-normal !text-[#7C7C7C]">
                                <div class="flex items-center justify-between">
                                    Trạng thái
                                    <p class="mb-0 flex items-center justify-end gap-x-[.375rem]">
                                        <button type="button" @click="keywords='',$dispatch('resetfiltersorder')" class="group flex h-[1.5rem] w-[1.5rem] items-center justify-center">
                                            <svg width="100%" height="100%" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path
                                                    d="M7.37757 12.5556L6.8161 13.0528C6.95138 13.2056 7.14307 13.2966 7.34696 13.3049C7.55085 13.3133 7.74933 13.2382 7.89663 13.0969L7.37757 12.5556ZM9.51906 11.5414C9.81806 11.2547 9.82805 10.7799 9.54138 10.4809C9.25471 10.182 8.77995 10.172 8.48096 10.4586L9.51906 11.5414ZM6.56149 10.5028C6.28687 10.1927 5.81287 10.1639 5.50278 10.4385C5.19268 10.7131 5.16392 11.1871 5.43853 11.4972L6.56149 10.5028ZM14.9317 9.0093C15.213 9.31337 15.6875 9.33184 15.9915 9.05055C16.2956 8.76927 16.3141 8.29476 16.0328 7.9907L14.9317 9.0093ZM12.0437 6.25C9.05803 6.25 6.62757 8.653 6.62757 11.6296H8.12757C8.12757 9.49251 9.87532 7.75 12.0437 7.75V6.25ZM6.62757 11.6296V12.5556H8.12757V11.6296H6.62757ZM7.89663 13.0969L9.51906 11.5414L8.48096 10.4586L6.85852 12.0142L7.89663 13.0969ZM7.93905 12.0583L6.56149 10.5028L5.43853 11.4972L6.8161 13.0528L7.93905 12.0583ZM16.0328 7.9907C15.0431 6.9209 13.6212 6.25 12.0437 6.25V7.75C13.1879 7.75 14.2154 8.23504 14.9317 9.0093L16.0328 7.9907Z"
                                                    class="group-active:fill-main-1 fill-[#8C8C8C]" />
                                                <path
                                                    d="M16.6188 11.4443L17.1795 10.9462C17.044 10.7937 16.8523 10.703 16.6485 10.6949C16.4447 10.6868 16.2464 10.7621 16.0993 10.9034L16.6188 11.4443ZM14.4805 12.4581C14.1817 12.745 14.1722 13.2198 14.4591 13.5185C14.746 13.8173 15.2208 13.8269 15.5195 13.54L14.4805 12.4581ZM17.4393 13.4972C17.7144 13.8068 18.1885 13.8348 18.4981 13.5597C18.8078 13.2846 18.8358 12.8106 18.5607 12.5009L17.4393 13.4972ZM9.04688 15.0047C8.76342 14.7027 8.28879 14.6876 7.98675 14.9711C7.68472 15.2545 7.66966 15.7292 7.95312 16.0312L9.04688 15.0047ZM11.9348 17.7499C14.9276 17.7499 17.3688 15.3496 17.3688 12.3703H15.8688C15.8688 14.5047 14.1158 16.2499 11.9348 16.2499V17.7499ZM17.3688 12.3703V11.4443H15.8688V12.3703H17.3688ZM16.0993 10.9034L14.4805 12.4581L15.5195 13.54L17.1383 11.9853L16.0993 10.9034ZM16.0581 11.9425L17.4393 13.4972L18.5607 12.5009L17.1795 10.9462L16.0581 11.9425ZM7.95312 16.0312C8.94543 17.0885 10.3635 17.7499 11.9348 17.7499V16.2499C10.792 16.2499 9.76546 15.7704 9.04688 15.0047L7.95312 16.0312Z"
                                                    class="group-active:fill-main-1 fill-[#8C8C8C]" />
                                                <path
                                                    d="M22 12C22 16.714 22 19.0711 20.5355 20.5355C19.0711 22 16.714 22 12 22C7.28595 22 4.92893 22 3.46447 20.5355C2 19.0711 2 16.714 2 12C2 7.28595 2 4.92893 3.46447 3.46447C4.92893 2 7.28595 2 12 2C16.714 2 19.0711 2 20.5355 3.46447C21.5093 4.43821 21.8356 5.80655 21.9449 8"
                                                    class="group-active:stroke-main-1 stroke-[#8C8C8C]" stroke-width="1.5" stroke-linecap="round" />
                                            </svg>
                                        </button>
                                        <button type="button" data-bs-toggle="modal" data-bs-target="#exampleModalSearch" class="flex h-[1.5rem] w-[1.5rem] items-center justify-center">
                                            <svg width="100%" height="100%" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M8.4 24H15.6C21.6 24 24 21.6 24 15.6V8.4C24 2.4 21.6 0 15.6 0H8.4C2.4 0 0 2.4 0 8.4V15.6C0 21.6 2.4 24 8.4 24Z" class="fill-main-2" />
                                                <path
                                                    d="M18.2222 4H5.77778C4.79594 4 4 4.79594 4 5.77778V6.81917C4 7.29068 4.1873 7.74285 4.5207 8.07626L9.70152 13.2571C10.0349 13.5905 10.2222 14.0427 10.2222 14.5141V19.1111V19.3651C10.2222 19.9274 10.9021 20.209 11.2997 19.8114L12 19.1111L13.2571 17.854C13.5905 17.5206 13.7778 17.0684 13.7778 16.597V14.5141C13.7778 14.0427 13.9651 13.5905 14.2985 13.2571L19.4793 8.07626C19.8127 7.74285 20 7.29068 20 6.81917V5.77778C20 4.79594 19.2041 4 18.2222 4Z"
                                                    stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                        </button>
                                    </p>
                                </div>
                            </th>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="cong-no-info box-wrapper-packages col-span-full">
        <div class="box-item-detail p-[.8125rem]">
            <div class="detail-box detail-box-action-btn">
                <div class="flex items-center justify-end gap-x-[0.313rem]">
                    <button type="button" :disabled="!(dieukhoan == true && xListSelect.length > 0)" @click="openModal('ModalThemDonHangVaoTai')" :class="!(dieukhoan == true && xListSelect.length > 0) ? 'cursor-not-allowed opacity-75' : ''"
                        class="cus-btn btn-out !bg-main-1 !border-main-1 active:!bg-update active:!border-update">
                        Thêm vào tải
                    </button>
                </div>
                <div class="mt-2 flex w-full items-center justify-end gap-[0.625rem]">
                    <div class="saveinfosender col-span-full">
                        <label for="dieukhoan">
                            <input type="checkbox" @change="dieukhoan = $event.target.checked" name="dieukhoan" id="dieukhoan" class="peer hidden">
                            <i class="!border-[#0D57A4] !bg-[#0D57A4]">
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="10" viewBox="0 0 12 10" fill="none" preserveAspectRatio="none">
                                    <path d="M1.75 4.9999L4.58 7.8299L10.25 2.16992" stroke="#ffffff" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"></path>
                                </svg>
                            </i>
                            <span>Tôi đã đọc
                                và đồng ý với <strong data-bs-toggle="modal" data-bs-target="#quydinhTaoDon" class="text-[#0D57A4]">Quy định thêm tải</strong></span>
                        </label>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <template x-teleport="body">
        @include('packages.modal.bolocdonhang')
    </template>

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
    <div class="modal fade" id="quydinhTaoDon" tabindex="-1" aria-labelledby="quydinhTaoDonLabel" aria-hidden="true">
        <div class="modal-dialog xxl:!max-w-vw-[1200] modal-dialog-centered modal-dialog-scrollable modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-main-3 text-white">
                    <p class="modal-title fs-6 font-semibold uppercase" id="quydinhTaoDonLabel">Quy Định Thêm Tải</p>
                    <button type="button" class="btn-close text-white !opacity-100 brightness-0 invert saturate-100 sepia-0" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="content-post">
                        {!! \NINACORE\Models\StaticModel::getContent('quy-dinh-them-tai') !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade ModalCreateCongNo" id="ModalThemDonHangVaoTai" tabindex="-1" aria-labelledby="ModalThemDonHangVaoTaiLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form action="" id="add-order-to-package" novalidate class="add-order-to-package update-form" @submit.prevent="submitForm()">
                    <div class="modal-body">
                        <div class="header-modal flex items-center justify-between">
                            <p>Chọn tải để thêm</p>
                            <button type="button" data-bs-dismiss="modal">
                                <svg width="100%" height="100%" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                        d="M5.29289 5.29289C5.68342 4.90237 6.31658 4.90237 6.70711 5.29289L12 10.5858L17.2929 5.29289C17.6834 4.90237 18.3166 4.90237 18.7071 5.29289C19.0976 5.68342 19.0976 6.31658 18.7071 6.70711L13.4142 12L18.7071 17.2929C19.0976 17.6834 19.0976 18.3166 18.7071 18.7071C18.3166 19.0976 17.6834 19.0976 17.2929 18.7071L12 13.4142L6.70711 18.7071C6.31658 19.0976 5.68342 19.0976 5.29289 18.7071C4.90237 18.3166 4.90237 17.6834 5.29289 17.2929L10.5858 12L5.29289 6.70711C4.90237 6.31658 4.90237 5.68342 5.29289 5.29289Z"
                                        fill="black" />
                                </svg>
                            </button>
                        </div>

                        <div class="body-create-congno space-y-[.9375rem]">
                            <div class="wrap-input-form wrap-block-step">
                                <p>Chọn tải hàng <span class="text-red-500">*</span></p>
                                <select class="tom-select" required name="id_package" id="id_package_create">
                                    <option value="">Chọn Tải Hàng</option>
                                    @foreach ($listPackages as $package)
                                        <option value="{{ $package['id'] }}">
                                            {{ $package['code'] }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <hr class="!my-[1.25rem]">
                        <div class="form-action-footer flex items-center justify-start gap-x-[.3125rem]">
                            <button type="submit" class="cus-btn btn-create !border-update !bg-update">Thêm vào
                                tải</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<script>
    const columns_table_order = [{
            data: 'stt'
        },
        {
            data: 'madonhang'
        },
        {
            data: 'ngaytao'
        },
        {
            data: 'cannang'
        },
        {
            data: 'trangthai'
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
        scrollY: 'calc(100vh - 28rem)',
    };

    function Orders() {
        return {
            statusActive: 0,
            xStatus: @json($statusOrderChange),
            CheckAll: false,
            xLength: 20,
            xListSelect: [],
            keywords: '',
            table: null,
            dieukhoan: false,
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
                });
                this.$watch('CheckAll', value => {
                    if (value) {
                        document.querySelectorAll('input.check_all_input_order').forEach((el) => {
                            el.checked = true;
                            this.xListSelect = Array.from(document.querySelectorAll(
                                'input.check_all_input_order:checked')).map((el) => el.value);
                        });
                    } else {
                        document.querySelectorAll('input.check_all_input_order').forEach((el) => {
                            el.checked = false;
                            this.xListSelect = [];
                        });
                    }
                });
            },
            confirmCVCK(cvck = false) {
                const idBill = this.xListSelect[0];
                const newUrl = this.baseUrl + '/print/bill/' + idBill + '?cvck=' + (cvck ? 1 : 0);
                this.xListSelect = [];
                this.modal.hide();
                this.$store.globalFunc.printBtn(newUrl);
            },
            submitForm() {
                const form = document.querySelector('.add-order-to-package');
                if (!form) return;
                if (!form.checkValidity()) {
                    form.classList.add("was-validated");
                    return;
                }
                if (form.checkValidity() === true) {
                    holdonCustomOpen();
                    const formData = new FormData(form);
                    formData.append('list_orders', JSON.stringify(this.xListSelect));
                    fetch('{{ url('api.packages', ['method' => 'add-order-to-package']) }}', {
                        method: 'POST',
                        body: formData
                    }).then(res => res.json()).then(res => {
                        holdonClose();
                        ShowSuccessMessage('Thành công', res.message);
                    }).catch(err => {
                        holdonClose();
                    });
                }
            }
        }
    }
</script>
