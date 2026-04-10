@php
    $listCity = \NINACORE\Models\ProvinceModel::select('id', 'namevi')->orderBy('id', 'asc')->get()->toArray();
    $listCountry = \NINACORE\Models\NewsModel::select('id', 'namevi', 'options2')->whereType('country')->orderBy('namevi', 'asc')->get()->toArray();
@endphp
<div x-data="updateThongTinNguoiGui_Nhan()">
    <div class="title-box-detail flex items-center justify-between" :class="{ 'mb-0': openDetail }">
        <div class="title-box-detail-gap flex items-center">
            <h3 class="!text-main-1" x-text="!openDetail ? 'Người gửi' : 'SHIPPER:'">NGƯỜI GỬI</h3>
            <p x-cloak x-show="openDetail">
                <span>{{ $item->info_sender['company'] }} / </span>
                {{ $item->info_sender['fullname'] }}
            </p>
        </div>
        @if (empty($lockUpdate) &&
                !request()->userLogin()->hasAnyRole([OPS, KETOAN]))
            <button type="button" @click="FetchData();" x-show="!openDetail">
                <svg width="100%" height="100%" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path opacity="0.1" d="M1 11C1 2.765 2.765 1 11 1C19.235 1 21 2.765 21 11C21 19.235 19.235 21 11 21C2.765 21 1 19.235 1 11Z" class="fill-main-1" />
                    <path d="M1 11C1 2.765 2.765 1 11 1C19.235 1 21 2.765 21 11C21 19.235 19.235 21 11 21C2.765 21 1 19.235 1 11Z" class="stroke-main-1" stroke-width="2" />
                    <path
                        d="M14.6436 8.18345L9.35497 13.4728C8.8827 13.9495 7.47033 14.1678 7.14954 13.8515C6.82875 13.5351 7.05598 12.1226 7.52825 11.6458L12.8168 6.35649C13.061 6.12389 13.3865 5.99599 13.7237 6.0001C14.0609 6.00421 14.3831 6.14001 14.6216 6.3785C14.86 6.61698 14.9958 6.93926 14.9999 7.2765C15.004 7.61374 14.8761 7.93922 14.6436 8.18345Z"
                        class="stroke-main-1" stroke-linecap="round" stroke-linejoin="round" />
                    <path d="M7 16H13.6667" class="stroke-main-1" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </button>
        @endif
    </div>
    <div x-show="!openDetail">
        <div class="info-box-header">
            <ul>
                <li>
                    <p><span>{{ $item->info_sender['company'] }} / </span> {{ $item->info_sender['fullname'] }}
                    </p>
                    <p class="!mb-0 !font-normal !text-black">{{ $item->info_sender['address'] }}</p>
                    @if(!empty($item->info_sender['phone']) || !empty($item->info_sender['email']))
                        <p class="!mb-0 !font-normal">
                            {{ $item->info_sender['phone'] ?? '' }}@if(!empty($item->info_sender['phone']) && !empty($item->info_sender['email'])) / @endif{{ $item->info_sender['email'] ?? '' }}
                        </p>
                    @endif
                </li>
            </ul>
        </div>
        <hr>
        <div class="title-box-detail flex items-center justify-between">
            <h3 class="!text-main-1">Người nhận</h3>
        </div>
        <div class="info-box-header">
            <ul>
                <li>
                    <p><span>{{ $item->info_receiver['company'] }} / </span>
                        {{ $item->info_receiver['tenlienhe'] }}
                    </p>
                    <p class="!mb-0 !font-normal italic !text-black">
                        @php
                            $parts = [];
                            if (!empty($item->info_receiver['address'])) $parts[] = $item->info_receiver['address'];
                            if (!empty($item->info_receiver['city'])) $parts[] = $item->info_receiver['city'];
                            if (!empty($item->info_receiver['state'])) $parts[] = $item->info_receiver['state'];
                            if (isset($item->country->options2['code']) && $item->country->options2['code'] !== '') $parts[] = $item->country->options2['code'];
                            echo !empty($parts) ? implode(', ', $parts).', ' : '';
                        @endphp
                        <i class="{{ !empty($item->info_receiver['vsvx']) ? 'text-red-500' : '' }} not-italic">{{ $item->info_receiver['postcode'] }}
                            @if (!empty($item->info_receiver['vsvx']))
                                (VSVX)
                            @endif
                        </i>
                    </p>
                    @if(!empty($item->info_receiver['phone']) || !empty($item->info_receiver['email']))
                        <p class="!mb-0 !font-normal">
                            {{ $item->info_receiver['phone'] ?? '' }}@if(!empty($item->info_receiver['phone']) && !empty($item->info_receiver['email'])) / @endif{{ $item->info_receiver['email'] ?? '' }}
                        </p>
                    @endif
                </li>
            </ul>
        </div>

    </div>
    <template x-teleport="body">
        <form action="" novalidate class="create-order update-form" @submit.prevent="submitForm">
            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
            <input type="hidden" name="id_order" value="{{ $item->id }}" />
            <input type="hidden" name="sender[sender_id]" value="{{ $item->info_sender['sender_id'] }}" />
            <input type="hidden" name="sender[type]" value="{{ $item->info_sender['type'] }}" />
            <div class="modal fade" id="modalUpdateThongTin" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="edit-info-modal grid grid-cols-2">
                            <div>
                                <div class="col-modal-title">
                                    <h4>Người gửi (Shipper)</h4>
                                </div>
                                <div class="edit-sender grid grid-cols-3">
                                    <div class="wrap-input-form col-span-full">
                                        <p>Tên khách hàng <span>*</span></p>
                                        <div class="wrap-input-form relative">
                                            <input type="text" name="sender[company]" id="sender_company" placeholder="Nhập tên khách hàng" x-model="sender.company" required class="w-full" />
                                        </div>
                                    </div>
                                    <div class="wrap-input-form">
                                        <p>Tên người gửi <span>*</span></p>
                                        <div class="wrap-input-form relative">
                                            <input type="text" name="sender[fullname]" id="sender_fullname" placeholder="Nhập tên người gửi" x-model="sender.fullname" required class="w-full" />
                                        </div>
                                    </div>
                                    <div class="wrap-input-form">
                                        <p>Số điện thoại <span>*</span></p>
                                        <div class="wrap-input-form relative">
                                            <input type="text" name="sender[phone]" id="sender_phone" placeholder="Nhập số điện thoại" x-model="sender.phone" required class="w-full" />
                                        </div>
                                    </div>
                                    <div class="wrap-input-form">
                                        <p>Email</p>
                                        <div class="wrap-input-form relative">
                                            <input type="text" name="sender[email]" id="sender_email" placeholder="Nhập email" x-model="sender.email" class="w-full" />
                                        </div>
                                    </div>
                                    <div class="wrap-input-form">
                                        <p>Quốc gia</p>
                                        <input type="text" value="VIET NAM" name="sender[country]" id="sender_country" placeholder="Nhập quốc gia" readonly class="w-full !bg-[#D5D5D5]/50" />
                                    </div>
                                    <div class="wrap-input-form col-span-2">
                                        <p>Địa chỉ <span>*</span></p>
                                        <input type="text" name="sender[address]" x-model="sender.address" id="sender_address" placeholder="Nhập địa chỉ" required class="w-full" />
                                    </div>
                                    <div class="wrap-input-form wrap-block-step">
                                        <p>Tỉnh / Thành phố</p>
                                        @component('component.tom.selectTemplate', [
                                            'name' => 'sender[province_id]',
                                            'id' => 'province_id',
                                            'required' => '',
                                            'class' => 'w-full',
                                            'placeholder' => 'Chọn tỉnh / thành phố',
                                            'attr' => 'x-model="sender.province_id" x-on:change="loadWard()" data-template="0"',
                                            'options' => !empty($listCity)
                                                ? array_merge(
                                                    [['value' => '', 'text' => 'Chọn tỉnh / thành phố']],
                                                    array_map(function ($province) {
                                                        return ['value' => $province['id'], 'text' => $province['namevi']];
                                                    }, $listCity))
                                                : [['value' => '', 'text' => 'Chọn tỉnh / thành phố']],
                                        ])
                                        @endcomponent
                                    </div>
                                    <div class="wrap-input-form wrap-block-step">
                                        <p>Phường / Xã</p>
                                        @component('component.tom.selectTemplate', [
                                            'name' => 'sender[ward_id]',
                                            'id' => 'ward_id',
                                            'required' => '',
                                            'class' => 'w-full',
                                            'placeholder' => 'Phường / Xã',
                                            'attr' => ' x-model="sender.ward_id" data-template="0"',
                                            'options' => !empty($listWard)
                                                ? array_merge(
                                                    [['value' => '', 'text' => 'Chọn phường / xã']],
                                                    array_map(function ($ward) {
                                                        return ['value' => $ward['id'], 'text' => $ward['namevi']];
                                                    }, $listWard))
                                                : [['value' => '', 'text' => 'Chọn phường / xã']],
                                        ])
                                        @endcomponent
                                    </div>
                                </div>
                            </div>
                            <div>
                                <div class="col-modal-title">
                                    <h4>Người nhận (Receiver)</h4>
                                </div>
                                <div class="edit-sender grid grid-cols-3">
                                    <div class="wrap-input-form col-span-full">
                                        <p>Tên công ty nhận <span>*</span></p>
                                        <input type="text" x-model="receiver.company" name="receiver[company]" id="receiver_company" placeholder="Nhập tên công ty nhận" required class="w-full" />
                                    </div>
                                    <div class="wrap-input-form">
                                        <p>Tên người nhận <span>*</span></p>
                                        <input type="text" x-model="receiver.tenlienhe" name="receiver[tenlienhe]" id="receiver_fullname" placeholder="Nhập tên người nhận" required class="w-full" />
                                    </div>
                                    <div class="wrap-input-form">
                                        <p>Số điện thoại <span>*</span></p>
                                        <div class="grid grid-cols-12 gap-x-[0.75rem]">
                                            <div class="wrap-input-form col-span-3">
                                                <input type="text" x-model="receiver.mavung" placeholder="+84" id="mavung" name="receiver[mavung]" id="receiver_mavung" class="w-full" />
                                            </div>
                                            <div class="wrap-input-form col-span-9">
                                                <input type="text" x-model="receiver.phone" name="receiver[phone]" id="receiver_phone" placeholder="Nhập số điện thoại" required class="w-full" />
                                            </div>
                                        </div>
                                    </div>
                                    <div class="wrap-input-form">
                                        <p>Email </p>
                                        <input type="email" x-model="receiver.email" name="receiver[email]" id="receiver_email" placeholder="Nhập email" class="w-full" />
                                    </div>
                                    <div class="wrap-input-form wrap-block-step">
                                        <p>Quốc gia</p>
                                        @component('component.tom.selectTemplate', [
                                            'name' => 'receiver[country_id]',
                                            'id' => 'country_id',
                                            'required' => '',
                                            'class' => 'w-full',
                                            'placeholder' => 'CHỌN QUỐC GIA',
                                            'attr' => ' x-model="receiver.country_id" x-on:change="countryChange()" data-template="0"',
                                            'options' => array_merge(
                                                [['value' => '', 'text' => 'CHỌN QUỐC GIA']],
                                                array_map(function ($province) {
                                                    return [
                                                        'value' => $province['id'],
                                                        'text' => $province['namevi'],
                                                        'mavung' => $province['options2']['mavung'],
                                                    ];
                                                }, $listCountry)),
                                        ])
                                        @endcomponent
                                    </div>
                                    <div class="wrap-input-form col-span-2">
                                        <p>Địa chỉ <span>*</span></p>
                                        <input type="text" x-model="receiver.address" name="receiver[address]" id="receiver_address" placeholder="Nhập địa chỉ" required class="w-full" />
                                    </div>
                                    <div class="wrap-input-form">
                                        <p>Tỉnh / Bang </p>
                                        <input type="text" x-model="receiver.state" name="receiver[state]" id="receiver_state" placeholder="Nhập tỉnh / bang" class="w-full" />
                                    </div>
                                    <div class="wrap-input-form">
                                        <p>Thành phố </p>
                                        <input type="text" x-model="receiver.city" name="receiver[city]" id="receiver_city" placeholder="Nhập thành phố" class="w-full" />
                                    </div>
                                    <div class="wrap-input-form">
                                        <p>Postcode <span>*</span></p>
                                        <div class="wrap-input-form relative">
                                            <input type="text" x-model="receiver.postcode" @keyup.debounce.500ms="checkPostcode" name="receiver[postcode]" id="receiver_postcode" placeholder="Nhập postcode" required class="w-full"
                                                :class="{ '!border-red-500': isVSVX }" />
                                            <template x-if="isVSVX">
                                                <div class="box-show-vsvx">
                                                    <i>VSVX</i>
                                                    <span>
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="100%" height="100%" viewBox="0 0 20 20" fill="none">
                                                            <path
                                                                d="M10 6V10M10 14H10.01M5.8 19H14.2C15.8802 19 16.7202 19 17.362 18.673C17.9265 18.3854 18.3854 17.9265 18.673 17.362C19 16.7202 19 15.8802 19 14.2V5.8C19 4.11984 19 3.27976 18.673 2.63803C18.3854 2.07354 17.9265 1.6146 17.362 1.32698C16.7202 1 15.8802 1 14.2 1H5.8C4.11984 1 3.27976 1 2.63803 1.32698C2.07354 1.6146 1.6146 2.07354 1.32698 2.63803C1 3.27976 1 4.11984 1 5.8V14.2C1 15.8802 1 16.7202 1.32698 17.362C1.6146 17.9265 2.07354 18.3854 2.63803 18.673C3.27976 19 4.11984 19 5.8 19Z"
                                                                stroke="#FF0000" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                                        </svg>
                                                    </span>
                                                </div>
                                            </template>
                                        </div>
                                    </div>
                                    <input type="hidden" name="receiver[vsvx]" x-bind:value="(isVSVX ? '1' : '0')" />
                                </div>
                            </div>
                        </div>
                        <div class="line"></div>
                        <div class="form-action-footer flex items-center justify-start">
                            <button type="submit" class="cus-btn btn-create !border-main-1 !bg-main-1">Cập
                                nhật lại</button>
                            <button type="button" class="cus-btn btn-out" @click="myModal.hide()">Thoát</button>
                            @if (!empty($item->lastupdateUser['user']))
                                <p class="note-capnhat mb-0">Last updated:
                                    {{ \Carbon\Carbon::parse($item->lastupdateUser['time'])->timezone('Asia/Ho_Chi_Minh')->format('H:i:s') }}
                                    - Date:
                                    {{ \Carbon\Carbon::parse($item->lastupdateUser['time'])->timezone('Asia/Ho_Chi_Minh')->format('d-m-Y') }}
                                    by
                                    {{ $item->lastupdateUser['user']->fullname }}
                                    {{ !empty($item->lastupdateUser['user']->code) ? ' - MNV: ' . $item->lastupdateUser['user']->code : '' }}
                                </p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </template>
</div>
@push('scripts')
    <script>
        function updateThongTinNguoiGui_Nhan() {
            return {
                myModal: null,
                sender: {},
                receiver: {},
                isVSVX: {{ @$item->info_receiver['vsvx'] == 1 ? 'true' : 'false' }},
                init() {
                    this.$nextTick(() => {
                        this.myModal = new bootstrap.Modal('#modalUpdateThongTin', {
                            keyboard: false
                        });
                        validateForm("create-order");
                    })
                },
                async FetchData() {
                    holdonCustomOpen();
                    const data = await fetch(
                        '{{ url('api.order', ['method' => 'fetch-data-edit-thong-tin-nguoi-gui']) }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                            },
                            body: JSON.stringify({
                                id_order: {{ $item->id }}
                            }),
                        });
                    const result = await data.json();
                    this.sender = result.data.info_sender;
                    this.receiver = result.data.info_receiver;
                    this.$nextTick(() => {
                        window.tomSelectInstances['province_id'].setValue(this.sender.province_id || 0);
                        window.tomSelectInstances['country_id'].setValue(
                            this.receiver.country_id || 0);
                        this.myModal.show();
                        holdonClose();
                    })
                },
                async loadWard() {
                    const root = this;
                    const idProvince = window.tomSelectInstances['province_id'].getValue();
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
                checkPostcode() {
                    const root = this;
                    const code = this.receiver.postcode || '';
                    const id_dichvu = '{{ $item->dichvu['id_dichvu'] }}' || 0;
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
                countryChange() {
                    const mavung = this.receiver.mavung || '';
                    const dataID = window.tomSelectInstances['country_id'].getValue();
                    const data = window.tomSelectInstances['country_id'];
                    const selected = data.options[dataID];
                    if (selected && selected.mavung) {
                        document.getElementById('mavung').value = selected.mavung;
                    }
                },
                submitForm() {
                    const form = document.querySelector('.create-order');
                    if (!form) return;
                    if (!form.checkValidity()) {
                        form.classList.add("was-validated");
                        return;
                    }
                    if (form.checkValidity() === true) {
                        holdonCustomOpen();
                        const formData = new FormData(form);
                        fetch('{{ url('api.order', ['method' => 'update-thong-tin-nguoi-gui-nhan']) }}', {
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
