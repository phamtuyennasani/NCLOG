<div class="modal fade ModalCreateCongNo" id="ModalCreateCongNo" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false" aria-labelledby="ModalCreateCongNoLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" x-data="CreateCongNo()">
        <div class="modal-content">
            <form action="" id="create-cong-no" novalidate class="create-congno update-form"
                @submit.prevent="submitForm()">
                <div class="modal-body">
                    <div class="header-modal flex items-center justify-between">
                        <p>Tạo ghi nợ mới</p>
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
                            <select class="tom-select" required name="data[id_sale]" id="id_sale_create"
                                @change="loadNguoigui()">
                                <option value="">Chọn Sale Phụ Trách</option>
                                @foreach ($listSale as $sale)
                                    <option value="{{ $sale['id'] }}">{{ $sale['fullname'] . ' - ' . $sale['code'] }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="wrap-input-form wrap-block-step">
                            <p>Chọn Khách hàng <span class="text-red-500">*</span></p>
                            <select class="tom-select" name="data[id_ctv]" required id="id_khach_hang_create">
                                <option value="">Chọn Khách Hàng</option>
                            </select>
                        </div>
                        <div class="grid grid-cols-2 gap-[.625rem]">
                            <div class="wrap-input-form">
                                <p>Từ ngày:</p>
                                <div class="wrap-input-form relative">
                                    <input type="text" class="w-full !text-[0.8rem]" name="data[tungay]" id="tungay"
                                        placeholder="Chọn từ ngày">
                                    <span
                                        class="absolute right-[0.5rem] top-1/2 inline-flex h-[1rem] w-[1rem] -translate-y-1/2 items-center justify-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="100%" height="100%"
                                            viewBox="0 0 16 16" fill="none">
                                            <path fill-rule="evenodd" clip-rule="evenodd"
                                                d="M0 2.14064C0 1.54751 0.479947 1.06667 1.07397 1.06667H13.8594C14.4525 1.06667 14.9333 1.54662 14.9333 2.14064V14.926C14.9333 15.5192 14.4534 16 13.8594 16H1.07397C0.480834 16 0 15.52 0 14.926V2.14064ZM1.06667 5.33333H13.8667V14.9333H1.06667V5.33333ZM3.2 0.533333C3.2 0.238782 3.4283 0 3.73833 0H4.795C5.09232 0 5.33333 0.247396 5.33333 0.533333V1.06667H3.2V0.533333ZM9.6 0.533333C9.6 0.238782 9.8283 0 10.1383 0H11.195C11.4923 0 11.7333 0.247396 11.7333 0.533333V1.06667H9.6V0.533333Z"
                                                fill="black" />
                                        </svg>
                                    </span>
                                </div>
                            </div>
                            <div class="wrap-input-form">
                                <p>Đến ngày:</p>
                                <div class="wrap-input-form relative">
                                    <input type="text" class="w-full !text-[0.8rem]" name="data[denngay]" id="denngay"
                                        placeholder="Chọn đến ngày">
                                    <span
                                        class="absolute right-[0.5rem] top-1/2 inline-flex h-[1rem] w-[1rem] -translate-y-1/2 items-center justify-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="100%" height="100%"
                                            viewBox="0 0 16 16" fill="none">
                                            <path fill-rule="evenodd" clip-rule="evenodd"
                                                d="M0 2.14064C0 1.54751 0.479947 1.06667 1.07397 1.06667H13.8594C14.4525 1.06667 14.9333 1.54662 14.9333 2.14064V14.926C14.9333 15.5192 14.4534 16 13.8594 16H1.07397C0.480834 16 0 15.52 0 14.926V2.14064ZM1.06667 5.33333H13.8667V14.9333H1.06667V5.33333ZM3.2 0.533333C3.2 0.238782 3.4283 0 3.73833 0H4.795C5.09232 0 5.33333 0.247396 5.33333 0.533333V1.06667H3.2V0.533333ZM9.6 0.533333C9.6 0.238782 9.8283 0 10.1383 0H11.195C11.4923 0 11.7333 0.247396 11.7333 0.533333V1.06667H9.6V0.533333Z"
                                                fill="black" />
                                        </svg>
                                    </span>
                                </div>
                            </div>
                            <div class="wrap-input-form col-span-2">
                                <p>Hạn ghi nợ:</p>
                                <div class="wrap-input-form relative">
                                    <input type="number" class="w-full !text-[0.8rem]" value="{{request()->hanthanhtoan()}}" name="data[hanthanhtoan]" id="hanthanhtoan"
                                        placeholder="Hạn ghi nợ">
                                </div>
                            </div>
                        </div>
                    </div>
                    <hr class="!my-[1.25rem]">
                    <div class="form-action-footer flex items-center justify-start gap-x-[.3125rem]">
                        <button type="submit" class="cus-btn btn-create !border-update !bg-update">Tạo ghi nợ</button>
                        <button type="button" class="cus-btn btn-out" data-bs-dismiss="modal">Thoát</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@push('scripts')
    <script>
        function CreateCongNo() {
            return {
                tungay: null,
                denngay: null,
                init() {
                    const root = this;
                    this.$nextTick(() => {
                        validateForm("create-congno");
                        this.tungay = flatpickr("#tungay", {
                            dateFormat: "d/m/Y",
                            defaultDate: "{{ \Carbon\Carbon::now()->subDays(30)->format('d/m/Y') }}",
                            maxDate: "{{ \Carbon\Carbon::now()->format('d/m/Y') }}",
                            onClose: function(selectedDates, dateStr, instance) {
                                root.denngay.set('minDate', dateStr);
                            }
                        });
                        this.denngay = flatpickr("#denngay", {
                            dateFormat: "d/m/Y",
                            defaultDate: "{{ \Carbon\Carbon::now()->format('d/m/Y') }}",
                            minDate: "{{ \Carbon\Carbon::now()->subDays(30)->format('d/m/Y') }}",
                            onClose: function(selectedDates, dateStr, instance) {
                                root.tungay.set('maxDate', dateStr);
                            }
                        });
                    });
                },
                async loadNguoigui() {
                    const idSale = window.tomSelectInstances['id_sale_create'].getValue();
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
                    $('#id_khach_hang_create').html(listCTV);
                    window.tomSelectInstances['id_khach_hang_create'].clear();
                    window.tomSelectInstances['id_khach_hang_create'].clearOptions();
                    window.tomSelectInstances['id_khach_hang_create'].sync();
                    window.tomSelectInstances['id_khach_hang_create'].setValue(0);
                },
                submitForm() {
                    const form = document.querySelector('.create-congno');
                    if (form.checkValidity() === false) {
                        event.preventDefault();
                        event.stopPropagation();
                    }
                    form.classList.add("was-validated");
                    if (form.checkValidity() === true) {
                        holdonCustomOpen();
                        const formData = new FormData(form);
                        fetch('{{ url('api.congno', ['method' => 'create-cong-no']) }}', {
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
