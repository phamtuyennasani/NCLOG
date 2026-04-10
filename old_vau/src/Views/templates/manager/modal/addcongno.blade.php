<div class="modal fade ModalCreateCongNo" id="AddDebitModal" tabindex="-1" aria-labelledby="AddDebitModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" x-data="AddCongNo()">
        <div class="modal-content">
            <form action="" id="add-cong-no" novalidate class="add-congno update-form"
                @submit.prevent="submitForm()">
                <div class="modal-body">
                    <div class="header-modal flex items-center justify-between">
                        <p>Thêm vào công nợ</p>
                        <button type="button" data-bs-dismiss="modal">
                            <svg width="100%" height="100%" viewBox="0 0 24 24" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" clip-rule="evenodd"
                                    d="M5.29289 5.29289C5.68342 4.90237 6.31658 4.90237 6.70711 5.29289L12 10.5858L17.2929 5.29289C17.6834 4.90237 18.3166 4.90237 18.7071 5.29289C19.0976 5.68342 19.0976 6.31658 18.7071 6.70711L13.4142 12L18.7071 17.2929C19.0976 17.6834 19.0976 18.3166 18.7071 18.7071C18.3166 19.0976 17.6834 19.0976 17.2929 18.7071L12 13.4142L6.70711 18.7071C6.31658 19.0976 5.68342 19.0976 5.29289 18.7071C4.90237 18.3166 4.90237 17.6834 5.29289 17.2929L10.5858 12L5.29289 6.70711C4.90237 6.31658 4.90237 5.68342 5.29289 5.29289Z"
                                    fill="black" />
                            </svg>
                        </button>
                    </div>
                    <div class="body-create-congno space-y-[.9375rem]">
                        <div class="wrap-input-form wrap-block-step">
                            <p>Chọn Sale phụ trách <span class="text-red-500">*</span></p>
                            <select class="tom-select" required id="id_sale_add" @change="loadNguoigui()">
                                <option value="">Chọn Sale Phụ Trách</option>
                                @foreach ($listSale as $sale)
                                    <option value="{{ $sale['id'] }}">{{ $sale['fullname'] . ' - ' . $sale['code'] }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="wrap-input-form wrap-block-step">
                            <p>Chọn Khách hàng <span class="text-red-500">*</span></p>
                            <select class="tom-select" required id="id_khach_hang_add" @change="loadCongNoByCTV()">
                                <option value="">Chọn Khách Hàng</option>
                            </select>
                        </div>
                        <div class="wrap-input-form wrap-block-step">
                            <p>Chọn công nợ <span class="text-red-500">*</span></p>
                            <select class="tom-select" name="id_cong_no" required id="id_cong_no_add">
                                <option value="">Chọn Công Nợ</option>
                            </select>
                        </div>
                    </div>
                    <hr class="!my-[1.25rem]">
                    <div class="form-action-footer flex items-center justify-start gap-x-[.3125rem]">
                        <button type="submit" class="cus-btn btn-create !border-update !bg-update">Thêm vào công
                            nợ</button>
                        <button type="button" class="cus-btn btn-out" data-bs-dismiss="modal">Thoát</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@push('scripts')
    <script>
        function AddCongNo() {
            return {
                async loadNguoigui() {
                    const idSale = window.tomSelectInstances['id_sale_add'].getValue();
                    var listCTV = '<option value="">Chọn Khách Hàng</option>';
                    const data = await fetch('{{ url('api.order', ['method' => 'get-ctv-by-sale']) }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({
                            id_sale: idSale
                        }),
                    });
                    const result = await data.json();
                    if (result.status == 'success' && result.data.length > 0) {
                        result.data.forEach(item => {
                            listCTV +=
                                `<option value="${item.id}">${decodeHtmlEntities(item.fullname + ' - ' + item.code)}</option>`;
                        });
                    }
                    $('#id_khach_hang_add').html(listCTV);
                    window.tomSelectInstances['id_khach_hang_add'].clear();
                    window.tomSelectInstances['id_khach_hang_add'].clearOptions();
                    window.tomSelectInstances['id_khach_hang_add'].sync();
                    window.tomSelectInstances['id_khach_hang_add'].setValue(0);
                },
                loadCongNoByCTV() {
                    const idCTV = window.tomSelectInstances['id_khach_hang_add'].getValue();
                    var listCongNo = '<option value="">Chọn Công Nợ</option>';
                    fetch('{{ url('api.congno', ['method' => 'get-cong-no-by-ctv']) }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({
                            id_ctv: idCTV,
                        }),
                    }).then(res => res.json()).then(res => {
                        if (res.status == 'success' && res.data.length > 0) {
                            res.data.forEach(item => {
                                listCongNo +=
                                    `<option value="${item.id}">${item.sohoadon}</option>`;
                            });
                        }
                        $('#id_cong_no_add').html(listCongNo);
                        window.tomSelectInstances['id_cong_no_add'].clear();
                        window.tomSelectInstances['id_cong_no_add'].clearOptions();
                        window.tomSelectInstances['id_cong_no_add'].sync();
                        window.tomSelectInstances['id_cong_no_add'].setValue(0);
                    }).catch(err => {
                        console.log(err);
                    });
                },
                submitForm() {
                    const form = document.querySelector('.add-congno');
                    if (form.checkValidity() === false) {
                        event.preventDefault();
                        event.stopPropagation();
                    }
                    form.classList.add("was-validated");
                    if (form.checkValidity() === true) {
                        holdonCustomOpen();
                        const formData = new FormData(form);
                        console.log(Alpine.$data(this.$el.parentElement).xListSelect);
                        formData.append('id_orders', Alpine.$data(this.$el.parentElement).xListSelect);
                        fetch('{{ url('api.congno', ['method' => 'add-order-to-debit']) }}', {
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
                                Toastify({
                                    text: response.message,
                                    duration: 2500,
                                    newWindow: false,
                                    close: true,
                                    gravity: "top",
                                    position: "right",
                                    className: "!flex items-center gap-x-[0.5rem]",
                                    stopOnFocus: true,
                                    style: {
                                        background: "var(--color-alert)",
                                    },
                                    offset: {
                                        x: 8,
                                        y: 1,
                                    },
                                }).showToast();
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
