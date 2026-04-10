@extends('layout')
@section('content')
    <div x-data="createOrder()" class="w-full">
        <form action="{{ url('order.submit') }}" method="post" novalidate id="create-order-form"
            class="create-order update-form min-h-full w-full" enctype="multipart/form-data" @submit.prevent="submitForm">
            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
            <div class="wraper-create-order">
                <h1
                    class="xxl:!text-vw-[20] xxl:!mb-vw-[15] !mb-[.9375rem] !text-[1.25rem] !font-[600] uppercase !leading-[normal]">
                    Tạo đơn hàng
                </h1>
                <div class="wrap-create xxl:gap-x-vw-[9] xxl:gap-vw-[10] grid grid-cols-2 gap-[0.625rem]">
                    <div></div>
                    <div class="wrap-selected-sale {{ !request()->userLogin()->hasAnyRole([ADMIN, CS])? 'hidden': '' }}">
                        <div class="wrap-eml-select xxl:max-w-vw-[375] max-w-[23.4375rem] rounded-[.3125rem] bg-white">
                            <select name="data[id_sale]" id="id_sale" x-on:change="loadCongTacVien()"
                                placeholder="Chọn nhân viên Sale" required x-model="idSale">
                                <option value="">Chọn nhân viên Sale</option>
                                @if (!empty($listSale))
                                    @foreach ($listSale as $sale)
                                        <option value="{{ $sale->id }}">{{ $sale->fullname }} - MNV:{{ $sale->code }}
                                        </option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
                    </div>
                    <div class="col-span-full">
                        <div class="grid grid-cols-2 gap-[0.625rem]">
                            <div class="space-y-[0.625rem]">
                                <div class="wrap-receiver">
                                    @component('order.dichvu')
                                    @endcomponent
                                </div>
                                <div class="wrap-receiver">
                                    @component('order.hinhthucguihang')
                                    @endcomponent
                                </div>
                                <div class="wrap-sender">
                                    @component('order.package')
                                    @endcomponent
                                </div>
                                @if (!request()->userLogin()->hasAnyRole([CTV,SALE]))
                                    <div class="wrap-receiver">
                                        @component('order.yeucauguihang')
                                        @endcomponent
                                    </div>
                                @endif
                            </div>
                            <div class="space-y-[0.625rem]">
                                <div class="wrap-sender">
                                    @component('order.sender')
                                    @endcomponent
                                </div>
                                <div class="wrap-receiver">
                                    @component('order.receiver')
                                    @endcomponent
                                </div>


                                <div class="wrap-sender">
                                    @component('order.noidungdinhkem')
                                    @endcomponent
                                </div>
                                <div
                                    class="wrap-receiver wrap-sender-create xxl:rounded-vw-[5] rounded-[5px] bg-white p-[.625rem] py-[0.8rem]">
                                    <div class="flex w-full items-center justify-end gap-[0.625rem]">
                                        <a href=""
                                            class="cus-btn btn-out !bg-alert/90 hover:!bg-alert active:!bg-alert">Thoát</a>
                                        <button :disabled="!dieukhoan"
                                            :class="{ 'opacity-70 cursor-not-allowed': !dieukhoan }" type="submit"
                                            class="cus-btn btn-create !border-main-1 hover:!border-update active:!border-update !bg-main-1 hover:!bg-update active:!bg-update">Tạo
                                            đơn</button>
                                    </div>
                                    <div class="mt-2 flex w-full items-center justify-end gap-[0.625rem]">
                                        <div class="saveinfosender col-span-full">
                                            <label for="dieukhoan">
                                                <input type="checkbox" @change="dieukhoan = $event.target.checked"
                                                    name="dieukhoan" id="dieukhoan" class="peer hidden" />
                                                <i class="!border-main-1 !bg-main-1">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="10"
                                                        viewBox="0 0 12 10" fill="none">
                                                        <path d="M1.75 4.9999L4.58 7.8299L10.25 2.16992" stroke="#ffffff"
                                                            stroke-width="3" stroke-linecap="round"
                                                            stroke-linejoin="round" />
                                                    </svg>
                                                </i>
                                                <span>Tôi đã đọc
                                                    và đồng ý với <strong data-bs-toggle="modal"
                                                        data-bs-target="#quydinhTaoDon" class="text-main-1">Quy định tạo
                                                        đơn</strong></span>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>

        <div class="modal fade" id="quydinhTaoDon" tabindex="-1" aria-labelledby="quydinhTaoDonLabel" aria-hidden="true">
            <div class="modal-dialog xxl:!max-w-vw-[1200] modal-dialog-centered modal-dialog-scrollable modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-main-3 text-white">
                        <p class="modal-title fs-6 font-semibold uppercase" id="quydinhTaoDonLabel">Quy Định Tạo Đơn</p>
                        <button type="button"
                            class="btn-close text-white !opacity-100 brightness-0 invert saturate-100 sepia-0"
                            data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="content-post">
                            {!! \NINACORE\Models\StaticModel::getContent('quy-dinh-tao-don') !!}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @push('scripts')
        <script>
            function createOrder() {
                return {
                    idSale: {{ !empty(@$item)? @$item->id_sale: (request()->userLogin()->hasRole(SALE)? request()->userLogin()->id: (request()->userLogin()->hasRole(CTV)? request()->userLogin()->id_sale: 0)) }},
                    idCtv: null,
                    sender: {},
                    receiver: {},
                    dieukhoan: false,
                    listCustomer: [],
                    OldSender: {},
                    SelectSale: null,
                    isVSVX: false,
                    async init() {
                        this.SelectSale = new TomSelect('#id_sale', {
                            plugins: ['dropdown_input'],
                        });
                        $("#mavung").mask("+000", {
                            translation: {
                                '0': {
                                    pattern: /[0-9]/
                                }
                            }
                        });

                        this.$nextTick(async () => {
                            @if (request()->userLogin()->hasRole(SALE))
                                this.SelectSale.setValue({{ request()->userLogin()->id }});
                                await this.loadCongTacVien();
                            @endif
                            @if (request()->userLogin()->hasRole(CTV))
                                this.SelectSale.setValue({{ request()->userLogin()->id_sale }});
                            @endif
                        });
                    },
                    async loadCongTacVien() {
                        this.sender = {};
                        var listCTV = '<option value=0>NGƯỜI GỬI MỚI</option>';
                        const data = await fetch('{{ url('api.order', ['method' => 'get-ctv-by-sale']) }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                            },
                            body: JSON.stringify({
                                id_sale: this.idSale
                            }),
                        });
                        const result = await data.json();
                        window.tomSelectInstances['province_id'].clear();
                        window.tomSelectInstances['ward_id'].clear();
                        window.tomSelectInstances['ward_id'].clearOptions();
                        window.tomSelectInstances['ward_id'].addOptions([{
                            value: 0,
                            text: 'Chọn phường xã'
                        }]);
                        if (result.status == 'success' && result.data.length > 0) {
                            result.data.forEach(item => {
                                listCTV +=
                                    `<option data-attr='${encodeURIComponent(JSON.stringify(item))}' value="${item.id}">${decodeHtmlEntities(item.fullname + ' - MNV:' + item.code)}</option>`;
                            });
                            $('#id_ctv').html(listCTV);
                            window.tomSelectInstances['id_ctv'].clear();
                            window.tomSelectInstances['id_ctv'].clearOptions();
                            window.tomSelectInstances['id_ctv'].sync();
                        }
                        this.$nextTick(async () => {
                            @if (request()->userLogin()->hasRole(CTV))
                                window.tomSelectInstances['id_ctv'].setValue({{ request()->userLogin()->id }});
                                window.tomSelectInstances['id_ctv'].disable();
                            @endif
                        });
                        await this.loadReceiver();
                    },
                    async loadReceiver() {
                        const root = this;
                        root.receiver = {};
                        window.tomSelectInstances['country_id'].clear();
                        window.tomSelectInstances['id_receiver'].clear();
                        window.tomSelectInstances['id_receiver'].clearOptions();
                        window.tomSelectInstances['id_receiver'].addOptions([{
                            value: 0,
                            text: 'NGƯỜI NHẬN MỚI'
                        }]);
                        const id_sale = this.idSale || 0;
                        const id_ctv = this.idCtv || 0;
                        var id_customer = this.sender.id || 0;
                        if (this.sender.type && this.sender.type == 'ctv') {
                            id_customer = 0;
                        }
                        const response = await fetch('{{ url('api.order', ['method' => 'get-receiver']) }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                            },
                            body: JSON.stringify({
                                id_sale: id_sale,
                                id_ctv: id_ctv,
                                id_customer: id_customer
                            }),
                        });
                        const result = await response.json();
                        var listReceiver = '<option value=0>NGƯỜI NHẬN MỚI</option>';
                        if (result.status == 'success' && result.data.length > 0) {
                            result.data.forEach(item => {
                                listReceiver +=
                                    `<option data-attr='${encodeURIComponent(JSON.stringify(item))}' value="${item.id}">${decodeHtmlEntities(item.fullname + ' - MNV:' + item.code)}</option>`;
                            });
                        }
                        $('#id_receiver').html(listReceiver);
                        window.tomSelectInstances['id_receiver'].clear();
                        window.tomSelectInstances['id_receiver'].clearOptions();
                        window.tomSelectInstances['id_receiver'].sync();
                        window.tomSelectInstances['id_receiver'].setValue(0);
                    },
                    async CustomerChange(flag = false) {
                        const data = window.tomSelectInstances['id_customer'];
                        const selected = data.options[data.getValue()];
                        const value = data.getValue() || 0;
                        const attr = selected ? selected.attr : null;
                        if (flag) {
                            this.OldSender = this.sender;
                            window.tomSelectInstances['id_customer'].clear();
                            window.tomSelectInstances['id_customer'].clearOptions();
                            window.tomSelectInstances['id_customer'].sync();
                            return;
                        }
                        if (!attr || attr == undefined) {
                            this.sender = {};
                            window.tomSelectInstances['province_id'].clear();
                            window.tomSelectInstances['ward_id'].clear();
                            window.tomSelectInstances['ward_id'].clearOptions();
                            window.tomSelectInstances['ward_id'].addOptions([{
                                value: 0,
                                text: 'Chọn phường xã'
                            }]);
                            if (window.tomSelectInstances['id_customer'].getValue() == '') {
                                this.sender = this.OldSender;
                                window.tomSelectInstances['province_id'].setValue(this.OldSender.province_id);
                            }
                            return;
                        }
                        const rawData = JSON.parse(decodeURIComponent(selected.attr));
                        const type = rawData.type || 'ctv';
                        const id = rawData.id || 0;
                        const response = await fetch('{{ url('api.order', ['method' => 'getInfoCTV']) }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                            },
                            body: JSON.stringify({
                                id_ctv: id,
                                loaitaikhoan: type
                            }),
                        });
                        const result = await response.json();
                        if (result.status == 'success' && result.data) {
                            const decoded = {};
                            Object.keys(result.data).forEach(key => {
                                const v = result.data[key];
                                decoded[key] = (typeof v === 'string') ? decodeHtmlEntities(v) : v;
                            });
                            this.sender = decoded;
                            window.tomSelectInstances['province_id'].setValue(decoded.province_id);
                        } else {
                            this.sender = {};
                        }
                        await this.loadReceiver();
                    },
                    async changeCTV(loaitaikhoan = 'ctv') {
                        const idCTv = this.idCtv || 0;
                        if (idCTv == 0) {
                            this.sender = {};
                            this.listCustomer = [];
                            return;
                        }
                        const response = await fetch('{{ url('api.order', ['method' => 'getInfoCTV']) }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                            },
                            body: JSON.stringify({
                                id_ctv: idCTv,
                                loaitaikhoan: loaitaikhoan || 'ctv'
                            }),
                        });
                        const result = await response.json();
                        if (result.status == 'success' && result.data) {
                            const decoded = {};
                            Object.keys(result.data).forEach(key => {
                                const v = result.data[key];
                                decoded[key] = (typeof v === 'string') ? decodeHtmlEntities(v) : v;
                            });
                            this.sender = decoded;
                            window.tomSelectInstances['province_id'].setValue(decoded.province_id);
                            this.$dispatch('setdim', result.data.dim);
                        } else {
                            this.sender = {};
                        }
                        await this.loadCustomer();
                        await this.loadReceiver();
                    },
                    async loadCustomer() {
                        const id = this.idCtv;
                        const response = await fetch('{{ url('api.order', ['method' => 'get-khachhang-by-ctv']) }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                            },
                            body: JSON.stringify({
                                id_ctv: id
                            }),
                        }).then(res => res.json()).then(res => {
                            let listCus = '<option value="0">NGƯỜI GỬI MỚI</option>';
                            if (res.status == 'success' && res.data.length > 1) {
                                const decoded = {};
                                Object.keys(res.data).forEach(key => {
                                    const v = res.data[key];
                                    decoded[key] = (typeof v === 'string') ? decodeHtmlEntities(v) : v;
                                });
                                this.listCustomer = decoded
                                res.data.forEach(item => {
                                    listCus +=
                                        `<option data-attr='${encodeURIComponent(JSON.stringify(item))}' value="${item.uuid}">${item.fullname}</option>`;
                                });
                                $('#id_customer').html(listCus);
                                window.tomSelectInstances['id_customer'].clear();
                                window.tomSelectInstances['id_customer'].clearOptions();
                                window.tomSelectInstances['id_customer'].sync();
                                window.tomSelectInstances['id_customer'].setValue(res.uuid || 0);
                            } else {
                                this.listCustomer = [];
                                $('#id_customer').html('');
                                this.CustomerChange(true);
                            }
                        });
                    },
                    async receiverChange() {
                        if (this.receiver.id == 0) {
                            this.receiver = {};
                            window.tomSelectInstances['country_id'].clear();
                            return;
                        }
                        const data = window.tomSelectInstances['id_receiver'];
                        const selected = data.options[this.receiver.id];
                        const rawData = JSON.parse(decodeURIComponent(selected.attr));
                        const decoded = {};
                        Object.keys(rawData).forEach(key => {
                            const v = rawData[key];
                            decoded[key] = (typeof v === 'string') ? decodeHtmlEntities(v) : v;
                        });
                        this.receiver = decoded;
                        window.tomSelectInstances['country_id'].setValue(decoded.id_country);
                    },
                    async loadWard() {
                        const root = this;
                        const idProvince = this.sender.province_id || 0;
                        const oldWard = this.sender.ward_id || 0;
                        if (idProvince > 0) {
                            const response = await fetch(
                                '{{ url('api.order', ['method' => 'get-ward-by-province']) }}', {
                                    method: 'POST',
                                    headers: {
                                        'Content-Type': 'application/json',
                                    },
                                    body: JSON.stringify({
                                        id_province: idProvince
                                    }),
                                }).then(res => res.json()).then(res => {
                                if (res.status == 'success' && res.data.length > 0) {
                                    let listWard = '<option value="0">Chọn Phường / Xã</option>';
                                    res.data.forEach(ward => {
                                        listWard +=
                                            `<option value="${ward.id}">${ward.namevi}</option>`;
                                    });
                                    $('#ward_id').html(listWard);
                                    window.tomSelectInstances['ward_id'].clear();
                                    window.tomSelectInstances['ward_id'].clearOptions();
                                    window.tomSelectInstances['ward_id'].sync();
                                    window.tomSelectInstances['ward_id'].setValue(oldWard);
                                }
                            });
                        }
                    },
                    countryChange() {
                        if (this.receiver.mavung && this.receiver.mavung != '') {
                            return false;
                        }
                        const data = window.tomSelectInstances['country_id'];
                        const selected = data.options[this.receiver.country_id];
                        this.receiver.mavung = selected ? selected.mavung : '';
                    },
                    checkPostcode() {
                        const root = this;
                        const code = this.receiver.postcode || '';
                        const id_dichvu = window.tomSelectInstances['id_dichvu'].getValue() || 0;
                        if (code.length == 0 || id_dichvu == 0) {
                            return;
                        }
                        const data = fetch('{{ url('api.order', ['method' => 'check-vsvx']) }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                            },
                            body: JSON.stringify({
                                code: code,
                                id_dichvu: id_dichvu
                            }),
                        }).then(res => res.json()).then(res => {
                            if (res.status == 'success' && res.code == 1) {
                                root.isVSVX = true;
                            } else {
                                root.isVSVX = false;
                            }
                        });
                    },
                    submitForm() {
                        const form = document.getElementById('create-order-form');
                        if (form.checkValidity() === false) {
                            event.preventDefault();
                            event.stopPropagation();
                        }
                        form.classList.add("was-validated");
                        if (form.checkValidity() === true) {
                            holdonCustomOpen();
                            form.submit();
                        }
                    },
                }
            }
        </script>
    @endpush
@endsection
