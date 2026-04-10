<div class="modal fade" id="exampleModalSearch" tabindex="-1" aria-labelledby="exampleModalSearchLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" x-data="boloc()">
        <div class="modal-content" @closemodal.window="$refs.closeButton.click()">
            <div class="modal-body">
                <div class="title-boloc flex items-center justify-between">
                    <h4>Bộ lọc đơn hàng</h4>
                    <button type="button" data-bs-dismiss="modal" x-ref="closeButton" aria-label="Close">
                        <svg xmlns="http://www.w3.org/2000/svg" width="100%" height="100%" viewBox="0 0 24 24" fill="none">
                            <path
                                d="M20.7457 3.32851C20.3552 2.93798 19.722 2.93798 19.3315 3.32851L12.0371 10.6229L4.74275 3.32851C4.35223 2.93798 3.71906 2.93798 3.32854 3.32851C2.93801 3.71903 2.93801 4.3522 3.32854 4.74272L10.6229 12.0371L3.32856 19.3314C2.93803 19.722 2.93803 20.3551 3.32856 20.7457C3.71908 21.1362 4.35225 21.1362 4.74277 20.7457L12.0371 13.4513L19.3315 20.7457C19.722 21.1362 20.3552 21.1362 20.7457 20.7457C21.1362 20.3551 21.1362 19.722 20.7457 19.3315L13.4513 12.0371L20.7457 4.74272C21.1362 4.3522 21.1362 3.71903 20.7457 3.32851Z"
                                fill="black" />
                        </svg>
                    </button>
                </div>
                <div class="body-boloc">
                    <h5>Trạng thái đơn hàng</h5>
                    <div class="grid grid-cols-3 gap-x-[.3125rem] gap-y-[0.813rem]">
                        <div class="box-boloc">
                            <p>Chọn từ ngày:</p>
                            <div>
                                <input type="text" id="chontungay">
                                <span>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="100%" height="100%" viewBox="0 0 10 10" fill="none">
                                        <g clip-path="url(#clip0_37_2487)">
                                            <path fill-rule="evenodd" clip-rule="evenodd"
                                                d="M0 1.3379C0 0.967191 0.299967 0.666667 0.671232 0.666667H8.6621C9.03281 0.666667 9.33333 0.966637 9.33333 1.3379V9.32877C9.33333 9.69948 9.03337 10 8.6621 10H0.671232C0.300521 10 0 9.70003 0 9.32877V1.3379ZM0.666667 3.33333H8.66667V9.33333H0.666667V3.33333ZM2 0.333333C2 0.149239 2.14269 0 2.33646 0H2.99688C3.1827 0 3.33333 0.154623 3.33333 0.333333V0.666667H2V0.333333ZM6 0.333333C6 0.149239 6.14269 0 6.33646 0H6.99688C7.1827 0 7.33333 0.154623 7.33333 0.333333V0.666667H6V0.333333Z"
                                                fill="black" />
                                        </g>
                                        <defs>
                                            <clipPath id="clip0_37_2487">
                                                <rect width="10" height="10" fill="white" />
                                            </clipPath>
                                        </defs>
                                    </svg>
                                </span>
                            </div>
                        </div>
                        <div class="box-boloc">
                            <p>Tới ngày:</p>
                            <div>
                                <input type="text" id="toingay">
                                <span>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="100%" height="100%" viewBox="0 0 10 10" fill="none">
                                        <g clip-path="url(#clip0_37_2487)">
                                            <path fill-rule="evenodd" clip-rule="evenodd"
                                                d="M0 1.3379C0 0.967191 0.299967 0.666667 0.671232 0.666667H8.6621C9.03281 0.666667 9.33333 0.966637 9.33333 1.3379V9.32877C9.33333 9.69948 9.03337 10 8.6621 10H0.671232C0.300521 10 0 9.70003 0 9.32877V1.3379ZM0.666667 3.33333H8.66667V9.33333H0.666667V3.33333ZM2 0.333333C2 0.149239 2.14269 0 2.33646 0H2.99688C3.1827 0 3.33333 0.154623 3.33333 0.333333V0.666667H2V0.333333ZM6 0.333333C6 0.149239 6.14269 0 6.33646 0H6.99688C7.1827 0 7.33333 0.154623 7.33333 0.333333V0.666667H6V0.333333Z"
                                                fill="black" />
                                        </g>
                                        <defs>
                                            <clipPath id="clip0_37_2487">
                                                <rect width="10" height="10" fill="white" />
                                            </clipPath>
                                        </defs>
                                    </svg>
                                </span>
                            </div>
                        </div>
                        <div class="box-boloc">
                            <p>Tình trạng đơn:</p>
                            <div @changestatus.window="status = $event.detail.statusActive">
                                <select x-model="status" id="id_bill">
                                    <option value="0">Tất cả trạng thái</option>
                                    @foreach ($statusBill as $v)
                                        <option value="{{ $v['id'] }}">{{ $v['name'] }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="box-boloc">
                            <p>Tình trạng kiểm hàng:</p>
                            <div>
                                <select id="kiemhang_status">
                                    <option value="">Tất cả trạng thái</option>
                                    <option value="0">Chưa kiểm hàng</option>
                                    <option value="1">Đã kiểm</option>
                                    <option value="2">Đã chốt</option>
                                </select>
                            </div>
                        </div>
                        <div class="box-boloc {{ request()->userLogin()->hasAnyRole([ADMIN, KETOAN, MANAGER, SALE])? '': 'hidden' }}">
                            <p>Cước bán:</p>
                            <div>
                                <select id="payment_khachhang">
                                    <option value="0">Chọn tình trạng</option>
                                    @foreach ($paymentStatus as $v)
                                        <option value="{{ $v['id'] }}">{{ $v['name'] }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="box-boloc {{ request()->userLogin()->hasAnyRole([ADMIN, KETOAN, MANAGER])? '': 'hidden' }}">
                            <p>Cước vốn:</p>
                            <div>
                                <select id="payment_ncc">
                                    <option value="0">Chọn tình trạng</option>
                                    @foreach ($paymentNCCStatus as $v)
                                        <option value="{{ $v['id'] }}">{{ $v['name'] }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-span-full grid grid-cols-12 gap-x-[.3125rem] gap-y-[0.813rem]">
                            @if (request()->userLogin()->hasAnyRole([ADMIN, MANAGER, OPS, CS]))
                                <div class="box-boloc col-span-6">
                                    <p>Chọn mã tải:</p>
                                    <div>
                                        <select id="id_taihang" class="tom-select">
                                            <option value="0">Tất cả mã tải</option>
                                            @foreach ($listTaiHang as $v)
                                                <option value="{{ $v['id'] }}">{{ $v['code'] }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            @endif
                            @if (request()->userLogin()->hasAnyRole([ADMIN, MANAGER, SALE, KETOAN]))
                                <div class="box-boloc col-span-6">
                                    <p>Chọn công nợ:</p>
                                    <div>
                                        <select id="id_congno" class="tom-select">
                                            <option value="0">Tất cả công nợ</option>
                                            @foreach ($listCongNo as $v)
                                                <option value="{{ $v['id'] }}">{{ $v['sohoadon'] }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                    <h5 class="!mt-[.9375rem]">Thông tin phụ trách:</h5>
                    <div class="grid grid-cols-12 gap-x-[.3125rem] gap-y-[0.813rem]">
                        <div class="box-boloc col-span-3">
                            <p>Chi nhánh:</p>
                            <div>
                                <select id="id_chinhanh">
                                    <option value="0">Tất cả</option>
                                    @foreach ($chinhanh as $v)
                                        <option value="{{ $v['id'] }}">{{ $v['name'] }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-span-9 grid grid-cols-2 gap-x-[.3125rem]">
                            <div class="box-boloc">
                                <p>Dịch vụ:</p>
                                <div>
                                    <select id="id_dichvu" class="tom-select">
                                        <option value="0">Tất cả dịch vụ</option>
                                        @foreach ($dichvu as $v)
                                            <option value="{{ $v['id'] }}">{{ $v['name'] }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="box-boloc {{ request()->userLogin()->hasAnyRole([ADMIN, CS, KETOAN, MANAGER, OPS])? '': 'hidden' }}">
                                <p>Sale phụ trách:</p>
                                <div>
                                    <select id="id_sale" @change="loadNguoigui" x-model="id_sale" class="tom-select">
                                        <option value="0">Tất cả nhân sự</option>
                                        @foreach ($listSale as $v)
                                            <option value="{{ $v['id'] }}">{{ $v['fullname'] }} -
                                                {{ $v['code'] }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="box-boloc {{ request()->userLogin()->hasAnyRole([SALE])? 'hidden': '' }} col-span-6">
                            <p>Danh sách Đại lý:</p>
                            <div>
                                <select id="id_daily">
                                    <option value="0">Tất cả Đại lý</option>
                                    @foreach ($daily as $v)
                                        <option value="{{ $v['id'] }}">{{ $v['name'] }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="box-boloc col-span-6">
                            <p>Danh sách người gửi:</p>
                            <div>
                                <select id="id_ctv" class="tom-select">
                                    <option value="0">Tất cả người gửi</option>
                                    @foreach ($listCongtacvien as $v)
                                        <option value="{{ $v['id'] }}">{{ $v['fullname'] }} -
                                            {{ $v['code'] }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-span-full grid grid-cols-12 gap-x-[.3125rem]">
                            <div class="box-boloc col-span-4">
                                <button type="button" @click="search">Áp dụng bộ lọc</button>
                            </div>
                            <div class="box-boloc col-span-4">
                                <button type="reset" @click="resetFilters">Làm mới bộ lọc</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@push('scripts')
    <script>
        function boloc() {
            return {
                fromDate: null,
                toDate: null,
                status: 0,
                id_sale: {{ request()->userLogin()->hasRole('sale') ? request()->userLogin()->id : 0 }},
                init() {
                    const root = this;
                    this.$nextTick(() => {
                        this.fromDate = flatpickr("#chontungay", {
                            dateFormat: "d/m/Y",
                            enableTime: false,
                            enableSeconds: false,
                            defaultDate: '{{ \Carbon\Carbon::now()->subMonth()->format('d/m/Y') }}',
                            maxDate: '{{ \Carbon\Carbon::now()->format('d/m/Y') }}',
                            onClose: function(selectedDates, dateStr, instance) {
                                root.toDate.set('minDate', dateStr);
                            }
                        });
                        this.toDate = flatpickr("#toingay", {
                            dateFormat: "d/m/Y",
                            enableTime: false,
                            enableSeconds: false,
                            defaultDate: '{{ \Carbon\Carbon::now()->format('d/m/Y') }}',
                            minDate: '{{ \Carbon\Carbon::now()->subMonth()->format('d/m/Y') }}',
                            onClose: function(selectedDates, dateStr, instance) {
                                root.fromDate.set('maxDate', dateStr);
                            }
                        });
                    });
                },
                get keyword() {
                    return Alpine.$data(this.$el.parentElement).keywords;
                },
                resetFilters() {
                    this.fromDate.setDate('{{ \Carbon\Carbon::now()->subMonth()->format('d/m/Y') }}');
                    this.fromDate.set('maxDate', '{{ \Carbon\Carbon::now()->format('d/m/Y') }}');
                    this.toDate.setDate('{{ \Carbon\Carbon::now()->format('d/m/Y') }}');
                    this.toDate.set('minDate', '{{ \Carbon\Carbon::now()->subMonth()->format('d/m/Y') }}');
                    this.id_sale = {{ request()->userLogin()->hasRole('sale') ? request()->userLogin()->id : 0 }};
                    $('#kiemhang_status').val('');
                    $('#id_bill').val(0);
                    $('#id_pickup').val(0);
                    $('#payment_khachhang').val(0);
                    $('#payment_ncc').val(0);
                    $('#id_chinhanh').val(0);
                    $('#id_dichvu').val(0);
                    $('#id_daily').val(0);
                    $('#id_ctv').val(0);
                    window.tomSelectInstances['id_sale'].setValue(0);
                },
                async loadNguoigui() {
                    const idSale = this.id_sale;
                    var listCTV = '<option value=0>Tất cả người gửi</option>';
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
                    $('#id_ctv').html(listCTV);
                    window.tomSelectInstances['id_ctv'].clear();
                    window.tomSelectInstances['id_ctv'].clearOptions();
                    window.tomSelectInstances['id_ctv'].sync();
                    window.tomSelectInstances['id_ctv'].setValue(0);
                },

            }
        }
    </script>
@endpush
