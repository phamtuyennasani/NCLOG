<div class="modal fade ModalCreateCongNo" id="ModalCreateTaiHang" tabindex="-1" aria-labelledby="ModalCreateTaiHangLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" x-data="CreateTaiHang()">
        <div class="modal-content">
            <form action="" id="create-tai-hang" novalidate class="create-taihang update-form" @submit.prevent="submitForm()">
                <div class="modal-body">
                    <div class="header-modal flex items-center justify-between">
                        <p>Tạo tải mới</p>
                        <button type="button" data-bs-dismiss="modal">
                            <svg width="100%" height="100%" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" clip-rule="evenodd"
                                    d="M5.29289 5.29289C5.68342 4.90237 6.31658 4.90237 6.70711 5.29289L12 10.5858L17.2929 5.29289C17.6834 4.90237 18.3166 4.90237 18.7071 5.29289C19.0976 5.68342 19.0976 6.31658 18.7071 6.70711L13.4142 12L18.7071 17.2929C19.0976 17.6834 19.0976 18.3166 18.7071 18.7071C18.3166 19.0976 17.6834 19.0976 17.2929 18.7071L12 13.4142L6.70711 18.7071C6.31658 19.0976 5.68342 19.0976 5.29289 18.7071C4.90237 18.3166 4.90237 17.6834 5.29289 17.2929L10.5858 12L5.29289 6.70711C4.90237 6.31658 4.90237 5.68342 5.29289 5.29289Z"
                                    fill="black" />
                            </svg>
                        </button>
                    </div>

                    <div class="body-create-congno space-y-[.9375rem]">
                        @if (request()->userLogin()->hasAnyRole([ADMIN, MANAGER, CS]))
                            <div class="wrap-input-form wrap-block-step">
                                <p>Chọn OPS phụ trách <span class="text-red-500">*</span></p>
                                <select class="tom-select" required name="id_ops" id="id_ops_create">
                                    <option value="">Chọn OPS Phụ Trách</option>
                                    @foreach ($listOps as $ops)
                                        <option value="{{ $ops['id'] }}">
                                            {{ $ops['fullname'] . ' - ' . $ops['code'] }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        @else
                            <input type="hidden" name="id_ops" value="{{ request()->userLogin()->id }}">
                        @endif
                        <div class="wrap-input-form wrap-block-step">
                            <p>Nhập mã tải <span class="text-red-500">*</span></p>
                            <input type="text" required name="ma_tai" id="ma_tai" class="w-full" placeholder="Nhập mã tải">
                        </div>
                    </div>
                    <hr class="!my-[1.25rem]">
                    <div class="form-action-footer flex items-center justify-start gap-x-[.3125rem]">
                        <button type="submit" class="cus-btn btn-create !border-update !bg-update">Tạo tải mới</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@push('scripts')
    <script>
        function CreateTaiHang() {
            return {
                init() {
                    const root = this;
                },
                async submitForm() {
                    const form = document.querySelector('.create-taihang');
                    if (!form) return;
                    if (!form.checkValidity()) {
                        form.classList.add("was-validated");
                        return;
                    }
                    if (form.checkValidity() === true) {
                        holdonCustomOpen();
                        const formData = new FormData(form);
                        try {
                            const data = await fetch('{{ url('api.packages', ['method' => 'tao-tai']) }}', {
                                method: 'POST',
                                body: formData
                            });
                            const res = await data.json();
                            if (res.status === 'success') {
                                holdonClose();
                                ToastifySuccess('Tạo tải thành công');
                                window.location.reload();
                                return;
                            } else {
                                ShowErrorMessage(res.message || 'Có lỗi xảy ra, vui lòng thử lại');
                            }
                        } catch (error) {
                            console.log(error);
                            ShowErrorMessage(error.message);
                        } finally {
                            holdonClose();
                        }
                    }
                }
            };
        }
    </script>
@endpush
