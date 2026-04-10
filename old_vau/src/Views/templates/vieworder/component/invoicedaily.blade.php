<div class="inline-flex items-center gap-x-[0.188rem]" x-data="KhaiInVoicesDaiLy()">
    Khai hàng
    @if (request()->userLogin()->hasAnyRole([ADMIN, CS, OPS]) && $item->packages_daily->isNotEmpty())
        <button type="button" class="ml-[0.188rem]" @click="fetchInvoice()">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                <path
                    d="M14.4773 8.07203L14.8573 7.93672V4.57141H13.7145V7.17078C13.0174 7.57391 12.5717 8.32281 12.5717 9.14281C12.5717 9.96281 13.0176 10.7117 13.7145 11.1148V13.1428H2.28588V11.115C2.98291 10.7119 3.42869 9.96297 3.42869 9.14297C3.42869 8.32297 2.98275 7.57406 2.28588 7.17094V5.14281H6.85729V4H1.14307V7.93672L1.52307 8.07203C1.97932 8.23422 2.28588 8.66469 2.28588 9.14297C2.28588 9.62125 1.97932 10.0517 1.52307 10.2139L1.14307 10.3492V14.2859H14.8573V10.3491L14.4773 10.2137C14.021 10.0516 13.7145 9.62109 13.7145 9.14281C13.7145 8.66469 14.0212 8.23406 14.4773 8.07203Z"
                    class="fill-main-1" />
                <path
                    d="M5.71434 9.70611L8.14684 9.71423L13.3996 4.46142L10.9753 2.0372L5.72246 7.29001L5.71434 9.70611ZM6.86105 8.5672L6.86371 7.76501L6.94277 7.68595L7.7509 8.49408L7.67512 8.56986L6.86105 8.5672ZM7.7509 6.87783L9.76996 4.85876L10.5781 5.66689L8.55887 7.68595L7.7509 6.87783ZM11.7834 4.46158L11.3861 4.85892L10.5779 4.05079L10.9753 3.65345L11.7834 4.46158ZM3.42871 10.8572H12.5715V12H3.42871V10.8572Z"
                    class="fill-main-1" />
            </svg>
        </button>
    @endif
    <template x-teleport="body">
        <div class="modal fade parmodal-backdrop" id="UpdateInvoiceDaiLyModal" tabindex="-1" aria-labelledby="UpdateInvoiceDaiLyModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="bangkhai_invoice">
                        <div class="title-tab">
                            <h5>Cập nhập chi tiết hàng hóa nhà cung ứng</h5>
                        </div>
                        <form action="" id="khai_invoce_daily" @submit.prevent="submitForm('khai_invoce_daily')">
                            <input type="hidden" name="invoice" x-bind:value="JSON.stringify(invoices)" />
                            <input type="hidden" name="order_id" value="{{ $item['id'] }}" />
                            <div class="body-khaihang">
                                <div class="title-bang-khai flex items-end justify-between gap-x-[1.25rem]">
                                    <div class="text-title flex flex-1 items-center gap-x-[.5625rem]">
                                        <span class="inline-flex h-[1.3125rem] w-[1.375rem] items-center justify-center">
                                            <svg width="100%" height="100%" viewBox="0 0 22 21" fill="none" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                                                <rect width="21.5" height="20.672" fill="url(#pattern0_2037_149381)" />
                                                <defs>
                                                    <pattern id="pattern0_2037_149381" patternContentUnits="objectBoundingBox" width="1" height="1">
                                                        <use xlink:href="#image0_2037_14938" transform="matrix(0.00195312 0 0 0.00203136 0 -0.0200271)" />
                                                    </pattern>
                                                    <image id="image0_2037_14938" width="512" height="512" preserveAspectRatio="none"
                                                        xlink:href="data:image/png;base64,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" />
                                                </defs>
                                            </svg>
                                        </span>
                                        <p class="mb-0">Chi tiết hàng hóa (Shipment Details)
                                        </p>
                                    </div>
                                    
                                </div>
                                <div class="box-ke-khai pt-0">
                                    <datalist id="xuatxu">
                                        @foreach (\NINACORE\Models\NewsModel::select('id', 'namevi', 'options2')->whereType('country')->orderBy('namevi', 'asc')->get()->toArray() as $v)
                                            <option value="{{ $v['namevi'] }}">
                                            </option>
                                        @endforeach
                                    </datalist>
                                    <div class="table-invoice-package">
                                        <table width="100%" class="table-bordered table-sm mb-0 table bg-white">
                                            <thead class="">
                                                <tr class="flex !border-none bg-[#808080]/[.15]">
                                                    <th class="flex w-[2.292vw] items-center justify-center !border-0 text-center">
                                                        <button @click="addPackageInvoceDefault(tabActive)" type="button" class="border-main-1 text-main-1 h-[1.302vw] w-[1.302vw] border-[0.052vw] bg-white text-[0.7vw]">
                                                            <i class="fa-light fa-circle-plus"></i>
                                                        </button>
                                                    </th>
                                                    <th class="text-title flex-1 !border-0 !px-[0.3vw] !py-[0.33vw] text-center text-[0.7vw] font-bold">
                                                        Tên hàng hóa</th>
                                                    <th class="text-title w-[7vw] !border-0 !px-[0.3vw] !py-[0.33vw] text-center text-[0.7vw] font-bold">
                                                        Chất liệu</th>
                                                    <th class="text-title w-[7vw] !border-0 !px-[0.3vw] !py-[0.33vw] text-center text-[0.7vw] font-bold">
                                                        Xuất xứ</th>
                                                    <th class="text-title w-[7vw] !border-0 !px-[0.3vw] !py-[0.33vw] text-center text-[0.7vw] font-bold">
                                                        HS Code</th>
                                                    <th class="text-title w-[5vw] !border-0 !px-[0.3vw] !py-[0.33vw] text-center text-[0.7vw] font-bold">
                                                        Số lượng</th>
                                                    <th class="text-title w-[6vw] !border-0 !px-[0.3vw] !py-[0.33vw] text-center text-[0.7vw] font-bold">
                                                        Loại</th>
                                                    <th class="text-title w-[6vw] !border-0 !px-[0.3vw] !py-[0.33vw] text-center text-[0.7vw] font-bold">
                                                        Đơn giá (USD)</th>
                                                    <th class="text-title w-[5vw] !border-0 !px-[0.3vw] !py-[0.33vw] text-center text-[0.7vw] font-bold">
                                                        Tổng giá</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <template x-for="(item, index) in invoices" :key="index">
                                                    <tr class="relative flex !border-t-0">
                                                        <td class="w-[2.292vw] !border-r-0 align-middle">
                                                            <p class="mb-0 text-center">
                                                                <button @click="removeInvoce(index)" type="button" class="border-main-1 text-main-1 h-[1.302vw] w-[1.302vw] border-[0.052vw] bg-white text-[0.7vw]"><i
                                                                        class="fa-solid fa-trash-can"></i></button>
                                                            </p>
                                                        </td>
                                                        <td class="flex-1 !border-r-0">
                                                            <div class="wrap-input-step !w-full">
                                                                <textarea x-model="item.tenhang" class="border-[0.052vw] border-solid border-black/[0.15] text-[0.729vw] !leading-[1.146vw] text-black" :id="`invoices_${index}`"></textarea>
                                                            </div>
                                                        </td>
                                                        <td class="w-[7vw] !border-r-0">
                                                            <div class="wrap-input-step !w-full">
                                                                <input type="text" x-model="item.chatlieu" class="!w-full border-[0.052vw] border-solid border-black/[0.15] text-black" placeholder="">
                                                            </div>
                                                        </td>
                                                        <td class="w-[7vw] !border-r-0">
                                                            <div class="wrap-input-step !w-full">
                                                                <input list="xuatxu" type="text" x-model="item.xuatxu" class="!w-full border-[0.052vw] border-solid border-black/[0.15] text-black" placeholder="">
                                                            </div>
                                                        </td>
                                                        <td class="w-[7vw] !border-r-0">
                                                            <div class="wrap-input-step !w-full">
                                                                <input type="text" x-model="item.hscode" class="!w-full border-[0.052vw] border-solid border-black/[0.15] text-black" placeholder="">
                                                            </div>
                                                        </td>
                                                        <td class="w-[5vw] !border-r-0">
                                                            <div class="wrap-input-step !w-full">
                                                                <input type="number" step="any" x-model="item.soluong"
                                                                    @input.debounce.500ms="
                                                                        item.soluong = sanitizeNumber($event.target.value);
                                                                        calculator();
                                                                    "
                                                                    class="input_number !w-full border-[0.052vw] border-solid border-black/[0.15] text-black" placeholder="">
                                                            </div>
                                                        </td>
                                                        <td class="w-[6vw] !border-r-0">
                                                            <div class="input-package">
                                                                <div class="wrap-input-step !w-full">
                                                                    <div class="wrap-select-step !max-w-full">
                                                                        <select x-model="item.loai" class="select_package_type !w-full !min-w-[auto] border-[1px] border-solid border-black/[0.15] bg-right !text-black">
                                                                            @foreach (\NINACORE\Models\NewsModel::select('id', 'namevi')->whereType('hang-hoa')->orderBy('namevi', 'asc')->get()->toArray() as $v)
                                                                                <option value="{{ $v['id'] }}">
                                                                                    {{ $v['namevi'] }}
                                                                                </option>
                                                                            @endforeach
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td class="w-[6vw] !border-r-0">
                                                            <div class="wrap-input-step !w-full">
                                                                <input type="number" step="any" x-model="item.dongia"
                                                                    @input.debounce.500ms="
                                                                            item.dongia = sanitizeNumber($event.target.value);
                                                                            calculator();
                                                                        "
                                                                    class="input_number !w-full border-[0.052vw] border-solid border-black/[0.15] text-black" placeholder="">
                                                            </div>
                                                        </td>
                                                        <td class="w-[5vw]">
                                                            <div class="wrap-input-step !w-full">
                                                                <input type="number" disabled step="any" x-model="item.total"
                                                                    class="input_number input_number_price !w-full !border-0 border-solid border-black/[0.15] !p-0 text-center text-[0.729vw] text-black" placeholder="">
                                                            </div>
                                                        </td>
                                                    </tr>
                                                </template>
                                                <tr class="flex !border-t-0">
                                                    <td colspan="8" class="flex-1 !border-r-0">
                                                        <p class="mb-0 px-[0.3vw] text-right text-[0.729vw] font-bold text-black/50">
                                                            Tổng trị giá đơn hàng:</p>
                                                    </td>
                                                    <td class="w-[5vw]">
                                                        <p x-text="totalvalue.toFixed(2)" class="total-price-invoice mb-0 text-center text-[0.729vw] text-black">
                                                            0</p>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <div class="flex-footer-cannang flex items-center justify-end">
                                <div class="flex-1/2 max-w-[23.4375rem] rounded-[.3125rem] bg-white p-[.625rem]">
                                    <div class="flex items-center justify-end gap-x-[.3125rem]">
                                        <button type="button" class="cus-btn btn-out" @click="myModal.hide()">Thoát</button>
                                        <button type="submit" :disabled="!dieukhoan" :class="{ 'opacity-70 cursor-not-allowed': !dieukhoan }" class="cus-btn btn-create !border-[#008C25] !bg-[#008C25]">Cập
                                            nhật</button>
                                    </div>
                                    <div class="saveinfosender !mt-[0.2rem] inline-flex w-full justify-end">
                                        <label for="dieukhoan">
                                            <input type="checkbox" x-model="dieukhoan" name="dieukhoan" id="dieukhoan" @change="dieukhoan = $event.target.checked" class="peer hidden" />
                                            <i class="!border-[#0D57A4] !bg-[#0D57A4]">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="10" viewBox="0 0 12 10" fill="none">
                                                    <path d="M1.75 4.9999L4.58 7.8299L10.25 2.16992" stroke="#ffffff" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" />
                                                </svg>
                                            </i>
                                            <span class="inline-block text-[.875rem]">Tôi đã đọc
                                                và đồng ý với <strong data-bs-toggle="modal" data-bs-target="#quydinhTaoDonDaiLy" class="text-[#EC1D25]">Quy
                                                    định
                                                    khai hàng hóa</strong></span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </template>

    <template x-teleport="body">
        <div class="modal fade" id="quydinhTaoDonDaiLy" tabindex="-1" aria-labelledby="quydinhTaoDonDaiLyLabel" aria-hidden="true">
            <div class="modal-dialog xxl:!max-w-vw-[1200] modal-dialog-centered modal-dialog-scrollable modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-main-3 text-white">
                        <p class="modal-title fs-6 font-semibold uppercase" id="quydinhTaoDonDaiLyLabel">Quy Định Khai
                            Hàng
                        </p>
                        <button type="button" class="btn-close text-white !opacity-100 brightness-0 invert saturate-100 sepia-0" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="content-post">
                            {!! \NINACORE\Models\StaticModel::getContent('quy-dinh-khai-hang') !!}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </template>
</div>

@push('scripts')
    <script>
        function KhaiInVoicesDaiLy() {
            return {
                invoices: [],
                myModal: null,
                dieukhoan: true,
                totalvalue: 0,
                init() {
                    this.$nextTick(() => {
                        this.myModal = new bootstrap.Modal('#UpdateInvoiceDaiLyModal', {
                            keyboard: false
                        });
                    });
                },
                caculator() {
                    this.totalvalue = 0;
                    this.invoices.forEach((item) => {
                        if (item.soluong && item.dongia) {
                            item.total = (parseFloat(item.soluong) * parseFloat(item.dongia))
                                .toFixed(2);
                        } else {
                            item.total = 0;
                        }
                        this.totalvalue += parseFloat(item.total);
                    });
                },
                async fetchInvoice() {
                    if (this.package.count() == 0) return;
                    const data = await fetch(
                        '{{ url('api.order', ['method' => 'fetch-invoice-package-daily']) }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                            },
                            body: JSON.stringify({
                                id_order: {{ $item->id }}
                            }),
                        });
                    const result = await data.json();
                    this.invoices = result.data;
                    this.calculator();
                    this.myModal.show();
                },
                addPackageInvoceDefault(tabActive) {
                    this.invoices.push({
                        package_code: '',
                        tenhang: '',
                        chatlieu: '',
                        xuatxu: '',
                        hscode: '',
                        soluong: 0,
                        loai: {{ \NINACORE\Models\NewsModel::select('id', 'namevi')->whereType('hang-hoa')->orderBy('namevi', 'asc')->first()->id }},
                        dongia: 0,
                        total: 0,
                    });
                },
                removeInvoce(tabActive, index) {
                    this.invoices.splice(index, 1);
                },
                submitForm(eml) {
                    const form = document.getElementById(eml);
                    if (!form) return;
                    if (!form.checkValidity()) {
                        form.classList.add("was-validated");
                        return;
                    }
                    if (form.checkValidity() === true) {
                        holdonCustomOpen();
                        const formData = new FormData(form);
                        fetch('{{ url('api.order', ['method' => 'khai-invoice-daily']) }}', {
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
