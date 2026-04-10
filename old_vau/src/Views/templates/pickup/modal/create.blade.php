<div class="modal fade ModalCreateCongNo" id="ModalCreateCongNo" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false" aria-labelledby="ModalCreateCongNoLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered !max-w-[50rem]" x-data="CreatePickUp()">
        <div class="modal-content" @openmodalcreatepickup.window="idpickupEdit = $event.detail.idpickupEdit; " @createpickup.window="ngayhen.setDate(new Date(), true, 'd/m/Y H:i'); idpickupEdit = null;updateUser();photo = null;idPickupEdit = null;">
            <form action="" id="create-pick-up" novalidate class="create-pickup update-form" @submit.prevent="submitForm()">
                <input type="hidden" name="data[id]" :value="idpickupEdit">
                <div class="modal-body">
                    <div class="header-modal flex items-center justify-between">
                        <p x-text="idpickupEdit ? 'Cập nhật pickup' : 'Tạo pickup mới'"></p>
                        <button type="button" data-bs-dismiss="modal">
                            <svg width="100%" height="100%" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" clip-rule="evenodd"
                                    d="M5.29289 5.29289C5.68342 4.90237 6.31658 4.90237 6.70711 5.29289L12 10.5858L17.2929 5.29289C17.6834 4.90237 18.3166 4.90237 18.7071 5.29289C19.0976 5.68342 19.0976 6.31658 18.7071 6.70711L13.4142 12L18.7071 17.2929C19.0976 17.6834 19.0976 18.3166 18.7071 18.7071C18.3166 19.0976 17.6834 19.0976 17.2929 18.7071L12 13.4142L6.70711 18.7071C6.31658 19.0976 5.68342 19.0976 5.29289 18.7071C4.90237 18.3166 4.90237 17.6834 5.29289 17.2929L10.5858 12L5.29289 6.70711C4.90237 6.31658 4.90237 5.68342 5.29289 5.29289Z"
                                    fill="black" />
                            </svg>
                        </button>
                    </div>
                    <div class="body-create-congno space-y-[.9375rem]">
                        @if (request()->userLogin()->hasAnyRole([ADMIN, SALE, CS, MANAGER]))
                            <div class="wrap-input-form wrap-block-step">
                                <p>Chọn khách hàng </p>
                                <select x-bind:readonly="disableButton" class="tom-select" :class="(disableButton) ? 'disabled_select pointer-events-none' : ''" name="data[id_ctv]" x-model="data_pickup.id_ctv" @change="getInfoUser()" id="id_ctv">
                                    <option value="0">Chọn khách hàng</option>
                                    @foreach ($listCongtacvien as $v)
                                        <option value="{{ $v['id'] }}">{{ $v['fullname'] . ' - ' . $v['code'] }}</option>
                                    @endforeach
                                </select>
                            </div>
                        @endif
                        <div class="order-info-sender grid grid-cols-3 gap-x-[0.75rem] gap-y-[.9375rem]">
                            <div class="wrap-input-form col-span-full">
                                <p>Tên công ty <span>*</span></p>
                                <div class="wrap-input-form relative">
                                    <input :readonly="disableButton" type="text" x-model="data_pickup.company" name="data[info_khachhang][company]" id="sender_company" placeholder="Nhập tên công ty" required class="w-full"
                                        :class="(disableButton) ? 'bg-gray-300/30' : ''" />
                                </div>
                            </div>
                            <div class="wrap-input-form">
                                <p>Tên người gửi <span>*</span></p>
                                <input :readonly="disableButton" type="text" x-model="data_pickup.fullname" name="data[info_khachhang][fullname]" id="sender_fullname" placeholder="Nhập tên người gửi" required class="w-full"
                                    :class="(disableButton) ? 'bg-gray-300/30' : ''" />
                            </div>
                            <div class="wrap-input-form">
                                <p>Số điện thoại <span>*</span></p>
                                <input x-bind:readonly="disableButton" type="text" x-model="data_pickup.phone" name="data[info_khachhang][phone]" id="sender_phone" placeholder="Nhập số điện thoại" required class="w-full"
                                    :class="(disableButton) ? 'bg-gray-300/30' : ''" />
                            </div>
                            <div class="wrap-input-form">
                                <p>Email </p>
                                <input x-bind:readonly="disableButton" type="email" x-model="data_pickup.email" name="data[info_khachhang][email]" id="sender_email" placeholder="Nhập email" class="w-full"
                                    :class="(disableButton) ? 'bg-gray-300/30' : ''" />
                            </div>
                            <div class="wrap-input-form">
                                <p>Quốc gia</p>
                                <input x-bind:readonly="disableButton" type="text" value="VIET NAM" name="data[info_khachhang][country]" id="sender_country" placeholder="Nhập quốc gia" readonly class="w-full bg-[#D5D5D5]" />
                            </div>
                            <div class="wrap-input-form wrap-block-step">
                                <p>Tỉnh / Thành phố</p>
                                @component('component.tom.selectTemplate', [
                                    'name' => 'data[info_khachhang][province_id]',
                                    'id' => 'province_id',
                                    'required' => '',
                                    'class' => 'w-full ',
                                    'placeholder' => 'Chọn Tỉnh / Thành Phố',
                                    'attr' => 'x-model="data_pickup.province_id" x-on:change="loadWard()" :class="(disableButton)?\'disabled_select pointer-events-none\' : \'\'" data-template="0" x-bind:readonly="disableButton"',
                                    'options' => !empty($listCity)
                                        ? array_merge(
                                            [['value' => '', 'text' => 'Chọn Tỉnh / Thành Phố']],
                                            array_map(function ($province) {
                                                return ['value' => $province['id'], 'text' => $province['namevi']];
                                            }, $listCity))
                                        : [['value' => '', 'text' => 'Chọn Tỉnh / Thành Phố']],
                                ])
                                @endcomponent
                            </div>
                            <div class="wrap-input-form wrap-block-step">
                                <p>Phường / Xã</p>
                                @component('component.tom.selectTemplate', [
                                    'name' => 'data[info_khachhang][ward_id]',
                                    'id' => 'ward_id',
                                    'required' => '',
                                    'class' => 'w-full ',
                                    'placeholder' => 'Phường / Xã',
                                    'attr' => 'x-model="data_pickup.ward_id" :class="(disableButton)?\'disabled_select pointer-events-none\' : \'\'" data-template="0" x-bind:readonly="disableButton"',
                                    'options' => !empty($listWard)
                                        ? array_merge(
                                            [['value' => '', 'text' => 'Chọn Phường / Xã']],
                                            array_map(function ($ward) {
                                                return ['value' => $ward['id'], 'text' => $ward['namevi']];
                                            }, $listWard))
                                        : [['value' => '', 'text' => 'Chọn Phường / Xã']],
                                ])
                                @endcomponent
                            </div>
                            <div class="wrap-input-form col-span-full">
                                <p>Địa chỉ <span>*</span></p>
                                <input x-bind:readonly="disableButton" type="text" x-model="data_pickup.address" name="data[info_khachhang][address]" id="sender_address" placeholder="Nhập địa chỉ" required class="w-full"
                                    :class="(disableButton) ? 'bg-gray-300/30' : ''" />
                            </div>
                        </div>
                        <div class="order-info-sender grid grid-cols-2 gap-x-[0.75rem] gap-y-[.9375rem]">
                            <div class="wrap-input-form wrap-block-step">
                                <p>Chọn phương tiện <span class="text-red-500">*</span></p>
                                <select x-bind:readonly="disableButton" class="tom-select" :class="(disableButton) ? 'disabled_select pointer-events-none' : ''" x-model="data_pickup.id_phuongtien" name="data[info_pickup][id_phuongtien]" required
                                    id="phuong_tien">
                                    <option value="">Chọn Phương Tiện</option>
                                    @foreach ($phuongtien as $v)
                                        <option value="{{ $v['id'] }}">{{ $v['namevi'] }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="wrap-input-form">
                                <p>Ngày hẹn:</p>
                                <div class="wrap-input-form relative">
                                    <input x-bind:readonly="disableButton" type="text" class="w-full !text-[0.8rem]" :class="(disableButton) ? 'bg-gray-300/30 pointer-events-none' : ''" name="data[ngayhen]" id="ngayhen"
                                        placeholder="Chọn ngày hẹn">
                                    <span class="absolute right-[0.5rem] top-1/2 inline-flex h-[1rem] w-[1rem] -translate-y-1/2 items-center justify-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="100%" height="100%" viewBox="0 0 16 16" fill="none">
                                            <path fill-rule="evenodd" clip-rule="evenodd"
                                                d="M0 2.14064C0 1.54751 0.479947 1.06667 1.07397 1.06667H13.8594C14.4525 1.06667 14.9333 1.54662 14.9333 2.14064V14.926C14.9333 15.5192 14.4534 16 13.8594 16H1.07397C0.480834 16 0 15.52 0 14.926V2.14064ZM1.06667 5.33333H13.8667V14.9333H1.06667V5.33333ZM3.2 0.533333C3.2 0.238782 3.4283 0 3.73833 0H4.795C5.09232 0 5.33333 0.247396 5.33333 0.533333V1.06667H3.2V0.533333ZM9.6 0.533333C9.6 0.238782 9.8283 0 10.1383 0H11.195C11.4923 0 11.7333 0.247396 11.7333 0.533333V1.06667H9.6V0.533333Z"
                                                fill="black" />
                                        </svg>
                                    </span>
                                </div>
                            </div>
                            <div class="wrap-input-form">
                                <p>Số lượng kiện:</p>
                                <div class="detail-congno wrap-input-form relative">
                                    <input x-bind:readonly="disableButton" type="text" x-model="data_pickup.soluong_kien" name="data[info_pickup][soluong_kien]" placeholder="Nhập số lượng kiện"
                                        :class="(disableButton) ? 'bg-gray-300/30' : ''" class="w-full" />
                                    <div class="upload-photo">
                                        <template x-if="photo!=null">
                                            <img :src="photo" style="position: absolute;right: 19px;top: 3px;" alt="Photo Preview" class="max-h-[4rem] max-w-full object-contain">
                                        </template>
                                        <span x-show="!file" class="cursor-pointer" @click="$refs.filephoto.click()">
                                            <svg width="100%" height="100%" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none">
                                                <path
                                                    d="M8.66699 2.66663H5.86699C4.74689 2.66663 4.18683 2.66663 3.75901 2.88461C3.38269 3.07636 3.07673 3.38232 2.88498 3.75865C2.66699 4.18647 2.66699 4.74652 2.66699 5.86663V10.1333C2.66699 11.2534 2.66699 11.8134 2.88498 12.2413C3.07673 12.6176 3.38269 12.9236 3.75901 13.1153C4.18683 13.3333 4.74689 13.3333 5.86699 13.3333H10.1337C11.2538 13.3333 11.8138 13.3333 12.2417 13.1153C12.618 12.9236 12.9239 12.6176 13.1157 12.2413C13.3337 11.8134 13.3337 11.2534 13.3337 10.1333V7.33329"
                                                    stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                                <path
                                                    d="M2.66699 10.6667L5.52892 7.80475C5.78927 7.54441 6.21138 7.54441 6.47173 7.80475L8.66699 10M8.66699 10L10.5289 8.13808C10.7893 7.87775 11.2114 7.87775 11.4717 8.13808L13.3337 10M8.66699 10L10.167 11.5"
                                                    stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                                <path d="M12.0003 5.33333V2M12.0003 2L10.667 3.33333M12.0003 2L13.3337 3.33333" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                            </svg>
                                        </span>
                                        <span @click="removeFile()" class="cursor-pointer" x-show="file" style="display: none;">
                                            <i>x</i>
                                            <svg width="100%" height="100%" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none">
                                                <path
                                                    d="M2.25 21C2.05109 21 1.86032 20.921 1.71967 20.7803C1.57902 20.6397 1.5 20.4489 1.5 20.25V3.75C1.5 3.55109 1.57902 3.36032 1.71967 3.21967C1.86032 3.07902 2.05109 3 2.25 3H21.75C21.9489 3 22.1397 3.07902 22.2803 3.21967C22.421 3.36032 22.5 3.55109 22.5 3.75V20.25C22.5 20.4489 22.421 20.6397 22.2803 20.7803C22.1397 20.921 21.9489 21 21.75 21H2.25ZM9.645 15.645L8.0295 14.0295C7.88885 13.8889 7.69812 13.8099 7.49925 13.8099C7.30038 13.8099 7.10965 13.8889 6.969 14.0295L3 18.0015H21.2505L15.576 11.1915C15.5056 11.1068 15.4175 11.0387 15.3178 10.9919C15.2181 10.9452 15.1094 10.9209 14.9993 10.9209C14.8891 10.9209 14.7804 10.9452 14.6807 10.9919C14.581 11.0387 14.4929 11.1068 14.4225 11.1915L10.752 15.5955C10.6852 15.6756 10.6025 15.7409 10.5091 15.7872C10.4156 15.8335 10.3136 15.8599 10.2094 15.8645C10.1053 15.8692 10.0013 15.8521 9.90407 15.8143C9.80689 15.7765 9.71865 15.7188 9.645 15.645ZM6 9C6.0001 9.29557 6.05841 9.58823 6.17161 9.86127C6.28482 10.1343 6.45069 10.3824 6.65976 10.5913C6.86883 10.8002 7.11701 10.9659 7.39012 11.079C7.66323 11.192 7.95593 11.2501 8.2515 11.25C8.54707 11.2499 8.83973 11.1916 9.11277 11.0784C9.3858 10.9652 9.63387 10.7993 9.8428 10.5902C10.0517 10.3812 10.2174 10.133 10.3305 9.85988C10.4435 9.58677 10.5016 9.29407 10.5015 8.9985C10.5013 8.40156 10.264 7.82916 9.84174 7.4072C9.4195 6.98524 8.84694 6.7483 8.25 6.7485C7.65306 6.7487 7.08066 6.98602 6.6587 7.40826C6.23674 7.8305 5.9998 8.40306 6 9Z"
                                                    fill="#00B389"></path>
                                            </svg>
                                        </span>

                                        <input type="file" name="photo" accept="image/*" class="hidden" x-ref="filephoto" @change="ChangeFile()">
                                    </div>
                                </div>
                            </div>
                            <div class="wrap-input-form">
                                <p>Cân nặng:</p>
                                <input x-bind:readonly="disableButton" type="text" x-model="data_pickup.can_nang" name="data[info_pickup][can_nang]" placeholder="Nhập cân nặng" :class="(disableButton) ? 'bg-gray-300/30' : ''"
                                    class="w-full" />

                            </div>
                            @if (request()->userLogin()->hasAnyRole([ADMIN, MANAGER, KETOAN]))
                                <div class="wrap-input-form col-span-full">
                                    <p>Chi phí công:</p>
                                    <input type="text" x-model="data_pickup.price" name="data[info_pickup][price]" placeholder="Nhập chi phí công" class="format-price1 w-full" />
                                </div>
                            @endif
                            <div class="wrap-input-form wrap-block-step">
                                <p>Chi nhánh nhận hàng</p>
                                @component('component.tom.selectTemplate', [
                                    'name' => 'data[info_khachhang][chinhanhnhanhang]',
                                    'id' => 'chinhanhnhanhang',
                                    'required' => '',
                                    'class' => 'w-full ',
                                    'placeholder' => 'Chi nhánh nhận hàng',
                                    'attr' => 'x-model="data_pickup.chinhanhnhanhang" :class="(disableButton)?\'disabled_select pointer-events-none\' : \'\'" data-template="0" x-bind:readonly="disableButton"',
                                    'options' => !empty($chinhanhnhanhang)
                                        ? array_merge(
                                            [['value' => '', 'text' => 'Chọn Chi nhánh nhận hàng']],
                                            array_map(function ($v) {
                                                return ['value' => $v['id'], 'text' => $v['namevi']];
                                            }, $chinhanhnhanhang))
                                        : [['value' => '', 'text' => 'Chọn Chi nhánh nhận hàng']],
                                ])
                                @endcomponent
                            </div>
                            <div class="wrap-input-form">
                                <p>Ghi chú:</p>
                                <input x-bind:readonly="disableButton" type="text" x-model="data_pickup.ghichu" name="data[ghichu]" placeholder="Nhập ghi chú" :class="(disableButton) ? 'bg-gray-300/30' : ''" class="w-full" />
                            </div>
                        </div>
                    </div>
                    <hr class="!my-[1.25rem]">
                    <div class="form-action-footer flex items-center justify-start gap-x-[.3125rem]">
                        <button type="submit" class="cus-btn btn-create !border-update !bg-update" x-text="idpickupEdit ? 'Cập nhật pickup' : 'Tạo pickup'"></button>
                        <button type="button" class="cus-btn btn-out" data-bs-dismiss="modal">Thoát</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@push('scripts')
    <script>
        function CreatePickUp() {
            return {
                ngayhen: null,
                data_pickup: {},
                idpickupEdit: null,
                disableButton: false,
                file: false,
                photo: null,
                idPickupEdit: null,
                infoCTV: {!! $infoUser !!},
                init() {
                    const root = this;
                    this.$nextTick(() => {
                        validateForm("create-pickup");
                        this.ngayhen = flatpickr("#ngayhen", {
                            dateFormat: "d/m/Y H:i",
                            time_24hr: true,
                            enableTime: true,
                            defaultDate: "{{ \Carbon\Carbon::now()->format('d/m/Y H:i') }}",
                        });

                    });
                    this.$watch('idpickupEdit', function(value) {
                        if (value != null) {
                            root.fetchEditpickup();
                        }
                    })
                },
                ChangeFile() {
                    const fileInput = this.$refs.filephoto;
                    const filePath = fileInput.value;
                    const allowedExtensions = /(\.jpg|\.jpeg|\.png|\.gif)$/i;
                    if (!allowedExtensions.exec(filePath)) {
                        fileInput.value = '';
                        this.file = false;
                        ShowErrorMessage("Vui lòng chọn file hình ảnh (jpg - jpeg - png)");
                        return false;
                    } else {
                        this.file = true;
                    }
                },
                removeFile() {
                    this.file = null;
                    this.$refs.filephoto.value = '';
                },
                decodeHtml(html) {
                    const txt = document.createElement('textarea')
                    txt.innerHTML = html
                    return txt.value
                },
                updateUser() {
                    this.data_pickup = this.infoCTV;
                    this.data_pickup.company = this.decodeHtml(this.infoCTV.company || '');
                    window.tomSelectInstances['province_id'].setValue(this.infoCTV.province_id);
                },
                async fetchEditpickup() {
                    const id = this.idpickupEdit || null;
                    const response = await fetch('{{ url('api.pickup', ['method' => 'fetch-edit-pickup']) }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({
                            id: id
                        }),
                    });
                    const res = await response.json();
                    if (res.status == 'success' && res.data) {
                        this.data_pickup = res.data;
                        window.tomSelectInstances['province_id'].setValue(this.data_pickup.province_id);
                        if (window.tomSelectInstances['id_ctv']) {
                            window.tomSelectInstances['id_ctv'].setValue(this.data_pickup.id_ctv);
                        }
                        if (window.tomSelectInstances['chinhanhnhanhang']) {
                            window.tomSelectInstances['chinhanhnhanhang'].setValue(this.data_pickup.chinhanhnhanhang);
                        }
                        window.tomSelectInstances['phuong_tien'].setValue(this.data_pickup.id_phuongtien);
                        if (res.data.photo1 != '') {
                            this.photo = res.data.photo1;
                        } else {
                            this.photo = null;
                        }
                        this.$nextTick(() => {
                            this.ngayhen.set('minDate', "");
                            const now = new Date();
                            this.ngayhen.setDate(this.data_pickup.ngayhen, true, "d/m/Y H:i");
                            const ngayhenDate = this.ngayhen.selectedDates[0];
                            if (ngayhenDate < now) {
                                this.ngayhen.set('minDate', ngayhenDate);
                            }
                            this.ngayhen.setDate(this.data_pickup.ngayhen, true, "d/m/Y H:i");

                            const modal = new bootstrap.Modal(document.getElementById('ModalCreateCongNo'));
                            modal.show();
                        });
                    } else {
                        ShowErrorMessage('Đã xảy ra lỗi trong quá trình cập nhật pickup.');
                    }
                },
                async getInfoUser() {
                    const id_ctv = this.data_pickup.id_ctv || 0;
                    if (this.idpickupEdit != null) {
                        return;
                    }
                    if (id_ctv == 0) {
                        this.data_pickup = {};
                        return;
                    }
                    const response = await fetch('{{ url('api.pickup', ['method' => 'get-info-user']) }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({
                            id_ctv: id_ctv
                        }),
                    });
                    const res = await response.json();
                    if (res.status == 'success' && res.data) {
                        this.data_pickup.company = res.data.company || '';
                        this.data_pickup.fullname = res.data.fullname || '';
                        this.data_pickup.phone = res.data.phone || '';
                        this.data_pickup.email = res.data.email || '';
                        this.data_pickup.address = res.data.address || '';
                        this.data_pickup.province_id = res.data.province_id || 0;
                        this.data_pickup.ward_id = res.data.ward_id || 0;
                        window.tomSelectInstances['province_id'].setValue(this.data_pickup.province_id);
                    }
                },
                async loadWard() {
                    const root = this;
                    const idProvince = this.data_pickup.province_id || 0;
                    const oldWard = this.data_pickup.ward_id || 0;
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
                submitForm() {
                    const form = document.querySelector('.create-pickup');
                    if (form.checkValidity() === false) {
                        event.preventDefault();
                        event.stopPropagation();
                    }
                    form.classList.add("was-validated");
                    if (form.checkValidity() === true) {
                        holdonCustomOpen();
                        const formData = new FormData(form);
                        fetch('{{ url('api.pickup', ['method' => 'create-pickup']) }}', {
                            method: 'POST',
                            body: formData
                        }).then(res => res.json()).then(res => {
                            if (res.status == 'success') {
                                holdonClose();
                                Swal.fire({
                                    title: 'Thành công !',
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
            };
        }
    </script>
@endpush
