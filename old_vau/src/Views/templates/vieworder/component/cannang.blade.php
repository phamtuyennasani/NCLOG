@php
    $tabOpen = 'bandau';
    if (
        request()
            ->userLogin()
            ->hasAnyRole([ADMIN, CS, OPS])
    ) {
        $tabOpen = 'thucte';
    } else {
        $tabOpen = $item->packages_thucte->isNotEmpty() ? 'thucte' : 'bandau';
    }
@endphp
<div class="detail-box" x-data="updateCannang()">
    <div class="title-box-detail flex items-center justify-between">
        <h3>Cân nặng</h3>
        @if (empty($lockUpdate) &&
                !request()->userLogin()->hasAnyRole([KETOAN]))
            <button type="button" @click="openModal('{{ $tabOpen }}')">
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
    <div class="body-cannang">
        <div class="table-responsive">
            <table class="w-full">
                <thead class="bg-[#F7F8FA]/[0.8]">
                    <tr>
                        <th>No.</th>
                        <th>Số lượng</th>
                        <th>Cân nặng</th>
                        <th>Cân nặng quy đổi (Volume)</th>
                        <th>Cân nặng tính phí (Charged)</th>
                        <th>Value kiện</th>
                        <th class="!text-main-1 !text-right">
                            @include('vieworder.component.invoice', [
                                'item' => $item,
                                'lockUpdate' => $lockUpdate,
                            ])
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($item->packageorder as $key => $v)
                        <tr>
                            <td>#{{ $key + 1 }}</td>
                            <td>1</td>
                            <td>{{ $v['g_weight'] }}</td>
                            <td>(({{ $v['length'] }} x {{ $v['width'] }} x
                                {{ $v['height'] }}) /
                                {{ $item->packages_thucte->isNotEmpty() ? $item['dim_thucte'] : $item['dim'] }}) =
                                {{ $v['v_weight'] }}</td>
                            <td>{{ $v['c_weight'] }}</td>
                            <td>
                                <p class="mb-0">
                                    {{ !empty($item->invoices->sum('total') && $key == 0) ? number_format($item->invoices->sum('total'), 2) . ' USD' : '' }}
                                </p>
                            </td>
                            <td class="text-right">
                                <div class="inline-flex gap-x-[.3125rem]">
                                    @if ($key == 0)
                                        <a href="javascript:;" @click="$store.globalFunc.dowloadInvoice({{ $item->id }}, `{{ $item->id_bill }}`, 'export-invoice')" class="xxl:w-vw-[16] xxl:h-vw-[16] h-[16px] w-[16px]">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="100%" height="100%" viewBox="0 0 16 16" fill="none">
                                                <path
                                                    d="M9.00016 2H8.00016H5.3335C4.22893 2 3.3335 2.89543 3.3335 4V12C3.3335 13.1046 4.22893 14 5.3335 14H8.00016M9.00016 2L12.6668 5.75M9.00016 2V5.08333C9.00016 5.45152 9.29863 5.75 9.66683 5.75H12.6668M12.6668 5.75V7.875"
                                                    class="stroke-main-1" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                                <path d="M11.6667 10V14M11.6667 14L10 12.3333M11.6667 14L13.3333 12.3333" class="stroke-main-1" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="footer-cannang grid grid-cols-2 gap-x-[1.563rem] gap-y-[0.938rem]">
            <div class="">
                <hr class="!my-[1.25rem]">
                <ul class="m-0 space-y-[0.938rem] p-0">
                    @if ($item->photos->isNotEmpty() || $item->photos_thucte->isNotEmpty())
                        <li class="flex items-center justify-between">
                            <p>Ảnh đính kèm kiện hàng:</p>
                            <p class="photo_order">
                                @foreach ($item->photos_thucte ?: $item->photos as $photo)
                                    <a href="{{ assets_photo('order', '', $photo->photo) }}" class="" data-fancybox="gallery">
                                        <svg width="100%" height="100%" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M1.5 14C1.36739 14 1.24021 13.9473 1.14645 13.8536C1.05268 13.7598 1 13.6326 1 13.5V2.5C1 2.36739 1.05268 2.24021 1.14645 2.14645C1.24021 2.05268 1.36739 2 1.5 2H14.5C14.6326 2 14.7598 2.05268 14.8536 2.14645C14.9473 2.24021 15 2.36739 15 2.5V13.5C15 13.6326 14.9473 13.7598 14.8536 13.8536C14.7598 13.9473 14.6326 14 14.5 14H1.5ZM6.43 10.43L5.353 9.353C5.25924 9.25926 5.13208 9.20661 4.9995 9.20661C4.86692 9.20661 4.73976 9.25926 4.646 9.353L2 12.001H14.167L10.384 7.461C10.3371 7.40455 10.2783 7.35913 10.2119 7.32796C10.1454 7.29679 10.0729 7.28062 9.9995 7.28062C9.9261 7.28062 9.8536 7.29679 9.78715 7.32796C9.72069 7.35913 9.66192 7.40455 9.615 7.461L7.168 10.397C7.12349 10.4504 7.06833 10.4939 7.00605 10.5248C6.94377 10.5557 6.87573 10.5732 6.80628 10.5763C6.73683 10.5794 6.6675 10.568 6.60271 10.5428C6.53792 10.5176 6.4791 10.4792 6.43 10.43ZM4 6C4.00007 6.19705 4.03894 6.39215 4.11441 6.57418C4.18988 6.7562 4.30046 6.92158 4.43984 7.06087C4.57922 7.20016 4.74467 7.31063 4.92675 7.38597C5.10882 7.46132 5.30395 7.50007 5.501 7.5C5.69805 7.49993 5.89315 7.46106 6.07518 7.38559C6.2572 7.31012 6.42258 7.19954 6.56187 7.06016C6.70116 6.92078 6.81163 6.75533 6.88697 6.57325C6.96232 6.39118 7.00107 6.19605 7.001 5.999C7.00087 5.60104 6.84265 5.21944 6.56116 4.93813C6.27967 4.65683 5.89796 4.49887 5.5 4.499C5.10204 4.49913 4.72044 4.65735 4.43913 4.93884C4.15783 5.22033 3.99987 5.60204 4 6Z"
                                                class="fill-main-1" />
                                        </svg>
                                    </a>
                                @endforeach
                            </p>
                        </li>
                    @endif
                    <li class="flex items-center justify-between">
                        <p>Cân nặng ban đầu:</p>
                        <p>{{ $item->packages->sum('g_weight') }}</p>
                    </li>
                    @if ($item->packages_thucte->isNotEmpty())
                        <li class="flex items-center justify-between">
                            <p>Cân nặng thực tế:</p>
                            <p>{{ $item->cannangg }}</p>
                        </li>
                    @endif
                    <li class="flex items-center justify-between">
                        <p>Cân nặng quy đổi:</p>
                        <p>{{ $item->cannangv }}</p>
                    </li>
                    <li class="text-main-1 flex items-center justify-between">
                        <p>Cân nặng tính phí:</p>
                        <p class="!text-main-1 !font-semibold">{{ $item->cannangc }}</p>
                    </li>
                </ul>

            </div>
            @if (
                !empty($item->cuocbanall['don_gia']) &&
                    !request()->userLogin()->hasRole(OPS))
                <div>
                    <hr class="!my-[1.25rem]">
                    <ul class="m-0 space-y-[0.938rem] p-0">
                        <li class="flex items-center justify-between">
                            <p>Tổng cước lô hàng (VNĐ):</p>
                            <p x-text="$store.globalFunc.format_currency({{ $item->cuocbanall['don_gia'] }})">
                            </p>
                        </li>
                        <li class="flex items-center justify-between">
                            <p>PPXD (<span class="text-main-1">{{ $item->cuocbanall['ppxd'] }}%</span>):</p>
                            <p x-text="$store.globalFunc.format_currency({{ $item->cuocbanall['ppxd_calc'] }})">
                            </p>
                        </li>
                        @if (!empty($item->cuocbanall['chi_phi_khac']))
                            @foreach ($item->cuocbanall['chi_phi_khac'] as $chi_phi)
                                <li class="flex items-center justify-between">
                                    <p>{{ \NINACORE\Models\NewsModel::find($chi_phi['loai_chi_phi'])->name }}:</p>
                                    <p x-text="$store.globalFunc.format_currency({{ $chi_phi['so_tien'] }})">
                                    </p>
                                </li>
                            @endforeach
                        @endif
                        @if (request()->userLogin()->hasAnyRole([CS, KETOAN, MANAGER, ADMIN, SALE]))
                            @if (!empty($item->cuocvonall['phi_chi_ho']))
                                @foreach ($item->cuocvonall['phi_chi_ho'] as $chi_phi)
                                    <li class="flex items-center justify-between">
                                        <p class="text-main-1">
                                            Phí chi hộ
                                            ({{ \NINACORE\Models\NewsModel::find($chi_phi['loai_chi_phi'])->name }})
                                            :
                                        </p>
                                        <p class="!text-main-1" x-text="$store.globalFunc.format_currency({{ $chi_phi['so_tien'] }})">
                                        </p>
                                    </li>
                                @endforeach
                            @endif
                        @endif
                        <li class="flex items-center justify-between">
                            <p>Tổng thuế (VAT):</p>
                            <p x-text="$store.globalFunc.format_currency({{ $item->cuocbanall['tong_vat'] }})">
                            </p>
                        </li>
                        <li class="text-main-1 flex items-center justify-between">
                            <p>Tổng chi phí lô hàng:</p>
                            <p class="!text-main-1 !font-semibold" x-text="$store.globalFunc.format_currency({{ $item->cuocbanall['tong_cuoc'] }})">
                            </p>
                        </li>
                        @if (request()->userLogin()->hasAnyRole([SALE]) && !empty($item->cuocvonall['bonus_sale']))
                            <li class="flex items-center justify-between text-[#008C25]">
                                <p>Bonus đơn hàng:</p>
                                <p class="!font-semibold !text-[#008C25]" x-text="$store.globalFunc.format_currency({{ $item->cuocvonall['bonus_sale'] }})">
                                </p>
                            </li>
                        @endif
                    </ul>
                </div>
            @endif
        </div>
    </div>
    <template x-teleport="body">
        <div class="modal fade parmodal-backdrop" id="UpdateCanNangModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false" aria-labelledby="UpdateCanNangModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="show-tab-cannang">
                        <div class="tab-cannang cangnang-thucte" x-show="tabActive == 'thucte'">
                            <form action="" novalidate id="cannang_thucte" class="create-order-thucte update-form" @submit.prevent="submitForm('cannang_thucte')" enctype="multipart/form-data">
                                <input type="hidden" name="id_order" value="{{ $item->id }}">
                                <div class="title-tab">
                                    <h5>Cập nhật cân nặng thực tế</h5>
                                </div>
                                <div class="body_tab">
                                    <div class="order-info-sender space-y-[1.25rem]" x-data="AddPackageThucTe()" @fetchdatadannangthucte.window="FetchData()">
                                        <input type="hidden" name="type" value="update-cannang-thucte">
                                        <div class="grid grid-cols-12 gap-x-[0.625rem]">
                                            <div class="col-span-9">
                                                <div class="wrap-input-form flex items-center gap-[0.625rem]">
                                                    <p class="xxl:w-vw-[130px] w-[130px]">Tên sản phẩm:</p>
                                                    <div class="wrap-input-form flex-1">
                                                        <input type="text" name="dichvu[tensanpham]" value="{{ $item->dichvu['tensanpham'] }}" id="tensanpham" placeholder="Nhập tên sản phẩm" required
                                                            class="w-full border-[#ffffff] bg-[#ffffff] !text-black" />
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-span-3">
                                                <div class="wrap-input-form flex items-center gap-[0.625rem]">
                                                    <p class="">DIM:</p>
                                                    <div class="wrap-input-form flex-1">
                                                        <input type="text" name="data[dim_thucte]" x-model="dim_thucte" value="{{ !empty($item->dim_thucte) ? $item->dim_thucte : $item->dim }}" id="dim_thucte" placeholder="Nhập DIM" required
                                                            class="w-full border-[#ffffff] bg-[#ffffff] !text-black" />
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="space-y-[1.25rem]">
                                            <template x-for="(packageItem, index) in listPackage.items" :key="index">
                                                <div class="wrap-input-form flex items-center gap-[0.625rem]">
                                                    <input type="hidden" x-bind:name="'package[' + index + '][id]'" x-model="packageItem.id" />
                                                    <input type="hidden" x-bind:name="'package[' + index + '][code]'" x-model="packageItem.code" />
                                                    <p class="xxl:w-vw-[130px] w-[130px]">Kích thước (Cm):</p>
                                                    <div class="wrap-input-form flex flex-1 justify-between gap-[0.625rem]">
                                                        <div class="wrap-input-form w-[3.125rem]">
                                                            <input type="number" x-bind:value="index + 1" readonly disabled class="w-full border-[#D5D5D5] bg-[#D5D5D5] text-center !text-black" />
                                                        </div>
                                                        <div class="wrap-input-form w-[6.25rem]">
                                                            <select x-model="packageItem.package_type" x-bind:name="'package[' + index + '][package_type]'" required class="default w-full border-[#FFFFFF] bg-[#FFFFFF] !text-black">
                                                                @foreach (\NINACORE\Models\NewsModel::whereType('loai-kien')->orderBy('numb', 'asc')->get() as $loaiKien)
                                                                    <option value="{{ $loaiKien->id }}">
                                                                        {{ $loaiKien->namevi }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                        <div class="wrap-input-form w-[6.25rem]">
                                                            <input type="number" x-bind:value="packageItem.length" x-bind:name="'package[' + index + '][length]'" min="0" step="0.1"
                                                                @input.debounce.500ms="
                                                                    packageItem.length = sanitizeNumber($event.target.value);
                                                                    updateTotals();
                                                                "
                                                                placeholder="Dài" required class="mask-kien w-full border-[#FFFFFF] bg-[#FFFFFF] !text-black" />
                                                        </div>
                                                        <div class="wrap-input-form w-[6.25rem]">
                                                            <input type="number" x-model="packageItem.width" x-bind:name="'package[' + index + '][width]'" min="0" step="0.1" placeholder="Rộng" required
                                                                @input.debounce.500ms="
                                                                    packageItem.width = sanitizeNumber($event.target.value);
                                                                    updateTotals();
                                                                "
                                                                class="mask-kien w-full border-[#FFFFFF] bg-[#FFFFFF] !text-black" />
                                                        </div>
                                                        <div class="wrap-input-form w-[6.25rem]">
                                                            <input type="number" x-model="packageItem.height" x-bind:name="'package[' + index + '][height]'" min="0" step="0.1" placeholder="Cao" required
                                                                @input.debounce.500ms="
                                                                    packageItem.height = sanitizeNumber($event.target.value);
                                                                    updateTotals();
                                                                "
                                                                class="mask-kien w-full border-[#FFFFFF] bg-[#FFFFFF] !text-black" />
                                                        </div>
                                                        <div class="wrap-input-form w-[6.25rem]">
                                                            <input type="number" x-model="packageItem.g_weight" x-bind:name="'package[' + index + '][g_weight]'" min="0" step="0.1" placeholder="Cân nặng (Kg)" required
                                                                @input.debounce.500ms="
                                                                    packageItem.g_weight = sanitizeNumber($event.target.value);
                                                                    updateTotals();
                                                                "
                                                                class="mask-kien w-full border-[#FFFFFF] bg-[#FFFFFF] !text-black" />
                                                        </div>
                                                        <div class="wrap-input-form flex w-[1.25rem] items-center">
                                                            <template x-if="index === 0">
                                                                <button type="button" class="flex h-[1.25rem] w-full items-center justify-center" @click.debounce.200ms="add()">
                                                                    <svg xmlns="http://www.w3.org/2000/svg" width="100%" height="100%" viewBox="0 0 20 20" fill="none">
                                                                        <g clip-path="url(#clip0_4129_16719)">
                                                                            <path
                                                                                d="M10.0001 6.66675V13.3334M6.66675 10.0001H13.3334M18.3334 10.0001C18.3334 14.6024 14.6024 18.3334 10.0001 18.3334C5.39771 18.3334 1.66675 14.6024 1.66675 10.0001C1.66675 5.39771 5.39771 1.66675 10.0001 1.66675C14.6024 1.66675 18.3334 5.39771 18.3334 10.0001Z"
                                                                                stroke="#C40C0C" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                                                        </g>
                                                                        <defs>
                                                                            <clipPath id="clip0_4129_16719">
                                                                                <rect width="20" height="20" fill="white" />
                                                                            </clipPath>
                                                                        </defs>
                                                                    </svg>
                                                                </button>
                                                            </template>
                                                            <template x-if="index !== 0">
                                                                <button type="button" class="flex h-[1.25rem] w-full items-center justify-center" @click="remove(index),(packageItem.id ? fileRemoveThucte.push(packageItem.id) : '')">
                                                                    <svg xmlns="http://www.w3.org/2000/svg" width="100%" height="100%" viewBox="0 0 20 20" fill="none">
                                                                        <g clip-path="url(#clip0_4129_16791)">
                                                                            <path
                                                                                d="M10.0001 10.0001H13.3334H6.66675M18.3334 10.0001C18.3334 14.6024 14.6024 18.3334 10.0001 18.3334C5.39771 18.3334 1.66675 14.6024 1.66675 10.0001C1.66675 5.39771 5.39771 1.66675 10.0001 1.66675C14.6024 1.66675 18.3334 5.39771 18.3334 10.0001Z"
                                                                                stroke="#7C7C7C" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                                                        </g>
                                                                        <defs>
                                                                            <clipPath id="clip0_4129_16791">
                                                                                <rect width="20" height="20" fill="white" />
                                                                            </clipPath>
                                                                        </defs>
                                                                    </svg>
                                                                </button>
                                                            </template>
                                                        </div>
                                                    </div>
                                                </div>
                                            </template>
                                            <div class="wrap-input-form flex items-center gap-[0.625rem]">
                                                <p class="xxl:w-vw-[130px] w-[130px]">Tổng số kiện:</p>
                                                <div class="wrap-input-form flex flex-1 justify-between gap-[0.625rem]">
                                                    <div class="wrap-input-form w-[3.125rem]">
                                                        <input type="number" x-bind:value="listPackage.count()" readonly disabled class="w-full border-[#D5D5D5] bg-[#D5D5D5] text-center !text-black/50" />
                                                    </div>
                                                    <div class="wrap-input-form flex flex-1 items-center justify-end gap-[0.625rem]">
                                                        <p class="">Tổng cân nặng Quy đổi / Tính phí (Kg):</p>
                                                        <div class="wrap-input-form w-[6.25rem]">
                                                            <input type="text" value="0" readonly disabled x-model="sumVWeight" class="w-full border-[#D5D5D5] bg-[#D5D5D5] text-center !text-black/50" />
                                                        </div>
                                                        <div class="wrap-input-form w-[6.25rem]">
                                                            <input type="text" value="0" readonly disabled x-model="sumCWeight" class="w-full border-[#D5D5D5] bg-[#D5D5D5] text-center !text-black/50" />
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="photo-package-order" id="photo-package-order-thucte" x-data="PhotoPackageOrderThucTe()"></div>
                                        <div class="flex items-center justify-end">
                                            <div class="flex-1/2 max-w-[23.4375rem] rounded-[.3125rem] bg-white p-[.625rem]">
                                                <div class="flex items-center justify-end gap-x-[.3125rem]">
                                                    <button type="button" class="cus-btn btn-out" @click="myModal.hide()">Thoát</button>
                                                    <button type="submit" :disabled="update" class="cus-btn btn-create !border-[#008C25] !bg-[#008C25]">Cập nhật</button>
                                                </div>
                                                @if (request()->userLogin()->hasAnyRole([ADMIN, MANAGER]))
                                                    <p class="!mb-0 !mt-[.25rem] cursor-pointer text-right text-[.875rem] font-bold text-[#EC1D25]" @click="switchTab('bandau')">
                                                        Điều chỉnh cân nặng Ban đầu (Gross weight)
                                                    </p>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <input type="hidden" name="file_remove_thucte" x-bind:value="fileRemoveThucte.join(',')" />
                            </form>
                        </div>
                        <div class="tab-cannang cangnang-bandau" x-show="tabActive === 'bandau'">
                            <form action="" novalidate id="cannang_bandau" class="create-order-bandau update-form" @submit.prevent="submitForm('cannang_bandau')" enctype="multipart/form-data">
                                <input type="hidden" name="id_order" value="{{ $item->id }}">
                                <input type="hidden" name="type" value="update-cannang-bandau">
                                <div class="title-tab">
                                    <h5>Cập nhật cân nặng ban đầu</h5>
                                </div>
                                <div class="body_tab">
                                    <div class="order-info-sender space-y-[1.25rem]" x-data="AddPackageBanDau()" @fetchdatadannangbandau.window="FetchData()">
                                        <div class="grid grid-cols-12 gap-x-[0.625rem]">
                                            <div class="col-span-9">
                                                <div class="wrap-input-form flex items-center gap-[0.625rem]">
                                                    <p class="xxl:w-vw-[130px] w-[130px]">Tên sản phẩm:</p>
                                                    <div class="wrap-input-form flex-1">
                                                        <input type="text" name="dichvu[tensanpham]" value="{{ $item->dichvu['tensanpham'] }}" id="tensanpham" placeholder="Nhập tên sản phẩm" required
                                                            class="w-full border-[#ffffff] bg-[#ffffff] !text-black" />
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-span-3">
                                                <div class="wrap-input-form flex items-center gap-[0.625rem]">
                                                    <p class="">DIM:</p>
                                                    <div class="wrap-input-form flex-1">
                                                        <input type="text" name="data[dim]" x-model="dim" value="" id="dim" placeholder="Nhập DIM" required class="w-full border-[#ffffff] bg-[#ffffff] !text-black" />
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="space-y-[1.25rem]">
                                            <template x-for="(packageItem, index) in listPackage.items" :key="index">
                                                <div class="wrap-input-form flex items-center gap-[0.625rem]">
                                                    <input type="hidden" x-bind:name="'package[' + index + '][id]'" x-model="packageItem.id" />
                                                    <input type="hidden" x-bind:name="'package[' + index + '][code]'" x-model="packageItem.code" />
                                                    <p class="xxl:w-vw-[130px] w-[130px]">Kích thước (Cm):</p>
                                                    <div class="wrap-input-form flex flex-1 justify-between gap-[0.625rem]">
                                                        <div class="wrap-input-form w-[3.125rem]">
                                                            <input type="number" x-bind:value="index + 1" readonly disabled class="w-full border-[#D5D5D5] bg-[#D5D5D5] text-center !text-black" />
                                                        </div>
                                                        <div class="wrap-input-form w-[6.25rem]">
                                                            <select x-model="packageItem.package_type" x-bind:name="'package[' + index + '][package_type]'" required class="default w-full border-[#FFFFFF] bg-[#FFFFFF] !text-black">
                                                                @foreach (\NINACORE\Models\NewsModel::whereType('loai-kien')->orderBy('numb', 'asc')->get() as $loaiKien)
                                                                    <option value="{{ $loaiKien->id }}">
                                                                        {{ $loaiKien->namevi }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                        <div class="wrap-input-form w-[6.25rem]">
                                                            <input type="number" x-bind:value="packageItem.length" x-bind:name="'package[' + index + '][length]'" min="0" step="0.1"
                                                                @input.debounce.500ms="
                                                                    packageItem.length = sanitizeNumber($event.target.value);
                                                                    updateTotals();
                                                                "
                                                                placeholder="Dài" required class="mask-kien w-full border-[#FFFFFF] bg-[#FFFFFF] !text-black" />
                                                        </div>
                                                        <div class="wrap-input-form w-[6.25rem]">
                                                            <input type="number" x-model="packageItem.width" x-bind:name="'package[' + index + '][width]'" min="0" step="0.1" placeholder="Rộng" required
                                                                @input.debounce.500ms="
                                                                    packageItem.width = sanitizeNumber($event.target.value);
                                                                    updateTotals();
                                                                "
                                                                class="mask-kien w-full border-[#FFFFFF] bg-[#FFFFFF] !text-black" />
                                                        </div>
                                                        <div class="wrap-input-form w-[6.25rem]">
                                                            <input type="number" x-model="packageItem.height" x-bind:name="'package[' + index + '][height]'" min="0" step="0.1" placeholder="Cao" required
                                                                @input.debounce.500ms="
                                                                    packageItem.height = sanitizeNumber($event.target.value);
                                                                    updateTotals();
                                                                "
                                                                class="mask-kien w-full border-[#FFFFFF] bg-[#FFFFFF] !text-black" />
                                                        </div>
                                                        <div class="wrap-input-form w-[6.25rem]">
                                                            <input type="number" x-model="packageItem.g_weight" x-bind:name="'package[' + index + '][g_weight]'" min="0" step="0.1" placeholder="Cân nặng (Kg)" required
                                                                @input.debounce.500ms="
                                                                    packageItem.g_weight = sanitizeNumber($event.target.value);
                                                                    updateTotals();
                                                                "
                                                                class="mask-kien w-full border-[#FFFFFF] bg-[#FFFFFF] !text-black" />
                                                        </div>
                                                        <template x-if="cannangthucte==false">
                                                            <div class="wrap-input-form flex w-[1.25rem] items-center">
                                                                <template x-if="index === 0">
                                                                    <button type="button" class="flex h-[1.25rem] w-full items-center justify-center" @click.debounce.200ms="add()">
                                                                        <svg xmlns="http://www.w3.org/2000/svg" width="100%" height="100%" viewBox="0 0 20 20" fill="none">
                                                                            <g clip-path="url(#clip0_4129_16719)">
                                                                                <path
                                                                                    d="M10.0001 6.66675V13.3334M6.66675 10.0001H13.3334M18.3334 10.0001C18.3334 14.6024 14.6024 18.3334 10.0001 18.3334C5.39771 18.3334 1.66675 14.6024 1.66675 10.0001C1.66675 5.39771 5.39771 1.66675 10.0001 1.66675C14.6024 1.66675 18.3334 5.39771 18.3334 10.0001Z"
                                                                                    stroke="#C40C0C" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                                                            </g>
                                                                            <defs>
                                                                                <clipPath id="clip0_4129_16719">
                                                                                    <rect width="20" height="20" fill="white" />
                                                                                </clipPath>
                                                                            </defs>
                                                                        </svg>
                                                                    </button>
                                                                </template>
                                                                <template x-if="index !== 0">
                                                                    <button type="button" class="flex h-[1.25rem] w-full items-center justify-center" @click="remove(index),(packageItem.id ? fileRemoveBandau.push(packageItem.id) : '')">
                                                                        <svg xmlns="http://www.w3.org/2000/svg" width="100%" height="100%" viewBox="0 0 20 20" fill="none">
                                                                            <g clip-path="url(#clip0_4129_16791)">
                                                                                <path
                                                                                    d="M10.0001 10.0001H13.3334H6.66675M18.3334 10.0001C18.3334 14.6024 14.6024 18.3334 10.0001 18.3334C5.39771 18.3334 1.66675 14.6024 1.66675 10.0001C1.66675 5.39771 5.39771 1.66675 10.0001 1.66675C14.6024 1.66675 18.3334 5.39771 18.3334 10.0001Z"
                                                                                    stroke="#7C7C7C" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                                                            </g>
                                                                            <defs>
                                                                                <clipPath id="clip0_4129_16791">
                                                                                    <rect width="20" height="20" fill="white" />
                                                                                </clipPath>
                                                                            </defs>
                                                                        </svg>
                                                                    </button>
                                                                </template>
                                                            </div>
                                                        </template>
                                                    </div>
                                                </div>
                                            </template>
                                            <div class="wrap-input-form flex items-center gap-[0.625rem]">
                                                <p class="xxl:w-vw-[130px] w-[130px]">Tổng số kiện:</p>
                                                <div class="wrap-input-form flex flex-1 justify-between gap-[0.625rem]">
                                                    <div class="wrap-input-form w-[3.125rem]">
                                                        <input type="number" x-bind:value="listPackage.count()" readonly disabled class="w-full border-[#D5D5D5] bg-[#D5D5D5] text-center !text-black/50" />
                                                    </div>
                                                    <div class="wrap-input-form flex flex-1 items-center justify-end gap-[0.625rem]">
                                                        <p class="">Tổng cân nặng Quy đổi / Tính phí (Kg):</p>
                                                        <div class="wrap-input-form w-[6.25rem]">
                                                            <input type="text" value="0" readonly disabled x-model="sumVWeight" class="w-full border-[#D5D5D5] bg-[#D5D5D5] text-center !text-black/50" />
                                                        </div>
                                                        <div class="wrap-input-form w-[6.25rem]">
                                                            <input type="text" value="0" readonly disabled x-model="sumCWeight" class="w-full border-[#D5D5D5] bg-[#D5D5D5] text-center !text-black/50" />
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="photo-package-order" id="photo-package-order" x-data="PhotoPackageOrder()"></div>
                                        <div class="flex-footer-cannang flex items-center justify-end">
                                            <div class="flex-1/2 max-w-[23.4375rem] rounded-[.3125rem] bg-white p-[.625rem]">
                                                <p style="--color:{{ $item->status->options2['color'] }}">
                                                    {{ $item->status->options2['label'] }}</p>
                                                <div class="flex items-center justify-end gap-x-[.3125rem]">
                                                    <button type="button" class="cus-btn btn-out" @click="myModal.hide()">Thoát</button>
                                                    <button type="submit" :disabled="update" class="cus-btn btn-create !border-[#008C25] !bg-[#008C25]">Cập
                                                        nhật</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <input type="hidden" name="file_remove_bandau" x-bind:value="fileRemoveBandau.join(',')" />
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </template>
</div>
@push('scripts')
    <script>
        function PhotoPackageOrder() {
            return {
                DeletePhoto(id_photo, id_order) {
                    if (confirm('Bạn có chắc chắn muốn xóa ảnh này không?')) {
                        holdonCustomOpen();
                        fetch('{{ url('api.order', ['method' => 'delete-photo']) }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json'
                            },
                            body: JSON.stringify({
                                id_photo: id_photo,
                                id_order: id_order
                            })
                        }).then(res => res.json()).then(res => {
                            holdonClose();
                            $('.fileuploader-item-' + id_photo).remove();
                        }).catch(err => {
                            holdonClose();
                        });
                    }
                }
            }
        }

        function PhotoPackageOrderThucTe() {
            return {
                DeletePhoto(id_photo, id_order) {
                    if (confirm('Bạn có chắc chắn muốn xóa ảnh này không?')) {
                        holdonCustomOpen();
                        fetch('{{ url('api.order', ['method' => 'delete-photo-thucte']) }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json'
                            },
                            body: JSON.stringify({
                                id_photo: id_photo,
                                id_order: id_order
                            })
                        }).then(res => res.json()).then(res => {
                            holdonClose();
                            $('.fileuploader-item-' + id_photo).remove();
                        }).catch(err => {
                            holdonClose();
                        });
                    }
                }
            }
        }

        function updateCannang() {
            return {
                dim: '{{ $item->dim }}',
                myModal: null,
                update:false,
                cannangthucte: {{ $item->packages_thucte->isNotEmpty() ? 'true' : 'false' }},
                tabActive: 'thucte',
                fileRemoveBandau: [],
                fileRemoveThucte: [],
                init() {
                    this.$nextTick(() => {
                        this.myModal = new bootstrap.Modal('#UpdateCanNangModal', {
                            keyboard: false
                        });
                        validateForm("create-order-thucte");
                        validateForm("create-order-bandau");

                    });
                },
                async loadPhotoTemplate() {
                    try {
                        const response = await fetch('{{ url('api.order', ['method' => 'load-photo-template']) }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json'
                            },
                            body: JSON.stringify({
                                id_order: '{{ $item->id }}'
                            })
                        });
                        const html = await response.text();
                        document.getElementById('photo-package-order').innerHTML = html;
                        this.$nextTick(() => {
                            $('input.photo_order[name="files"]').fileuploader({
                                limit: 5,
                                maxSize: 20,
                                addMore: true,
                                changeInput: '<button type="button" class="btn-package add-package"><svg xmlns="http://www.w3.org/2000/svg" width="21" height="20" viewBox="0 0 21 20" fill="none"><path opacity="0.1" d="M3 10C3 3.82375 4.32375 2.5 10.5 2.5C16.6762 2.5 18 3.82375 18 10C18 16.1762 16.6762 17.5 10.5 17.5C4.32375 17.5 3 16.1762 3 10Z" fill="#C40C0C"/><path d="M8 10H13" stroke="#C40C0C" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><path d="M10.5 7.5V12.5" stroke="#C40C0C" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><path d="M3 10C3 3.82375 4.32375 2.5 10.5 2.5C16.6762 2.5 18 3.82375 18 10C18 16.1762 16.6762 17.5 10.5 17.5C4.32375 17.5 3 16.1762 3 10Z" stroke="#C40C0C" stroke-width="2"/></svg></button>',
                                upload: null,
                            });
                        });
                    } catch (err) {
                        console.error(err);
                        return '';
                    }
                },
                async loadPhotoTemplateThucTe() {
                    try {
                        const response = await fetch('{{ url('api.order', ['method' => 'load-photo-template-thucte']) }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json'
                            },
                            body: JSON.stringify({
                                id_order: '{{ $item->id }}'
                            })
                        });
                        const html = await response.text();
                        document.getElementById('photo-package-order-thucte').innerHTML = html;
                        this.$nextTick(() => {
                            $('input.photo_order_thucte[name="files_thucte"]').fileuploader({
                                limit: 5,
                                maxSize: 20,
                                addMore: true,
                                changeInput: '<button type="button" class="btn-package add-package"><svg xmlns="http://www.w3.org/2000/svg" width="21" height="20" viewBox="0 0 21 20" fill="none"><path opacity="0.1" d="M3 10C3 3.82375 4.32375 2.5 10.5 2.5C16.6762 2.5 18 3.82375 18 10C18 16.1762 16.6762 17.5 10.5 17.5C4.32375 17.5 3 16.1762 3 10Z" fill="#C40C0C"/><path d="M8 10H13" stroke="#C40C0C" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><path d="M10.5 7.5V12.5" stroke="#C40C0C" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><path d="M3 10C3 3.82375 4.32375 2.5 10.5 2.5C16.6762 2.5 18 3.82375 18 10C18 16.1762 16.6762 17.5 10.5 17.5C4.32375 17.5 3 16.1762 3 10Z" stroke="#C40C0C" stroke-width="2"/></svg></button>',
                                upload: null,
                            });
                        });
                    } catch (err) {
                        console.error(err);
                        return '';
                    }
                },
                uploadFileInvoice(code) {
                    const input = document.getElementById('file_invoices' + code);
                    if (input.files && input.files[0]) {
                        const formData = new FormData();
                        formData.append('file_invoices', input.files[0]);
                        formData.append('code', code);
                        formData.append('id_order', '{{ $item->id }}');
                        formData.append('type', this.cannangthucte ? 'thucte' : 'bandau');
                        holdonCustomOpen();
                        fetch('{{ url('api.order', ['method' => 'upload-invoice']) }}', {
                            method: 'POST',
                            body: formData
                        }).then(res => res.json()).then(res => {
                            if (res.status == 'success') {
                                holdonClose();
                                Swal.fire({
                                    title: 'Tải file thành công',
                                    text: res.message,
                                    icon: 'success',
                                    showCancelButton: false,
                                    cancelButtonColor: "#d33",
                                    confirmButtonColor: "#5AAE33",
                                    confirmButtonText: "Đồng ý",
                                }).then((result) => {
                                    if (result.isConfirmed) {
                                        input.value = '';
                                        location.reload();
                                    }
                                });
                            } else {
                                holdonClose();
                                input.value = '';
                                Swal.fire({
                                    title: 'Tải file thất bại',
                                    text: res.message,
                                    icon: 'error',
                                    showCancelButton: false,
                                    cancelButtonColor: "#d33",
                                    confirmButtonColor: "#5AAE33",
                                    confirmButtonText: "Đồng ý",
                                });
                            }
                        }).catch(err => {
                            holdonClose();
                            input.value = '';
                            Swal.fire({
                                title: 'Tải file thất bại',
                                text: 'Đã có lỗi xảy ra, vui lòng thử lại sau.',
                                icon: 'error',
                                showCancelButton: false,
                                cancelButtonColor: "#d33",
                                confirmButtonColor: "#5AAE33",
                                confirmButtonText: "Đồng ý",
                            });
                        });
                    }
                },
                openModal(tab) {
                    holdonCustomOpen();
                    this.tabActive = tab;
                    if (tab == 'thucte') {
                        this.loadPhotoTemplateThucTe();
                        this.$dispatch('fetchdatadannangthucte');
                    }
                    if (tab == 'bandau') {
                        this.loadPhotoTemplate();
                        this.$dispatch('fetchdatadannangbandau');
                    }

                    this.$nextTick(() => {
                        this.myModal.show();
                        this.fileRemoveThucte = [];
                        this.fileRemoveBandau = [];
                        holdonClose();
                    });
                },
                renderMask() {
                    $(".mask-kien").mask("ZZZZZZZZZZZZZ", {
                        translation: {
                            'Z': {
                                pattern: /[0-9.,]/
                            }
                        }
                    });
                },
                sanitizeNumber(val) {
                    if (val === null || val === undefined) return '';
                    val = String(val).trim();
                    if (val === '') return '';
                    val = val.replace(/,/g, '.');
                    val = val.replace(/[^0-9.]/g, '');
                    if (val.startsWith('.')) val = '0' + val;
                    const parts = val.split('.');
                    if (parts.length > 1) {
                        val = parts[0] + '.' + parts.slice(1).join('');
                    }
                    if (/^0\.\d+$/.test(val)) return val;
                    if (/^0+$/.test(val)) return '0';
                    val = val.replace(/^0+/, '');
                    if (val === '') return '0';
                    return val;
                },
                switchTab(tab) {
                    if (this.tabActive === tab) return;
                    if (tab == 'bandau') {
                        this.$dispatch('fetchdatadannangbandau');
                        this.loadPhotoTemplate();
                        holdonCustomOpen();
                    }
                    this.$nextTick(() => {
                        this.tabActive = tab;
                        this.fileRemoveThucte = [];
                        this.fileRemoveBandau = [];
                        holdonClose();
                    });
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
                        this.update = true;
                        const formData = new FormData(form);
                        fetch('{{ url('api.order', ['method' => 'update-can-nang-order']) }}', {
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

        function AddPackageThucTe() {
            return {
                listPackage: collect([]),
                dim_thucte: '{{ !empty($item->dim_thucte) ? $item->dim_thucte : $item->dim }}',
                init() {
                    this.$nextTick(() => {
                        this.renderMask();
                    });
                    this.$watch('dim_thucte', (value) => {
                        this.updateTotals();
                    });
                },
                async FetchData() {
                    try {
                        const data = await fetch(
                            '{{ url('api.order', ['method' => 'fetch-data-package-thuc-te']) }}', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                },
                                body: JSON.stringify({
                                    id_order: {{ $item->id }}
                                }),
                            });
                        const result = await data.json();
                        this.dim_thucte = result.data.dim;
                        this.listPackage = collect(result.data.package);
                        if (this.listPackage.count() === 0) {
                            this.add();
                        }
                    } catch (error) {
                        console.error('Error fetching:', error);
                    }
                },
                get sumVWeight() {
                    return Math.round(this.listPackage.sum('v_weight') * 1000) / 1000;
                },
                get sumCWeight() {
                    return Math.round(this.listPackage.sum('c_weight') * 1000) / 1000;
                },
                add() {
                    this.listPackage.push({
                        code: '',
                        package_type: {{ \NINACORE\Models\NewsModel::whereType('loai-kien')->orderBy('numb', 'asc')?->pluck('id')?->first() ?? 0 }},
                        g_weight: 0,
                        v_weight: 0,
                        c_weight: 0,
                        length: 0,
                        width: 0,
                        height: 0,
                    })
                },
                remove(index) {
                    this.listPackage.splice(index, 1);
                },
                updateTotals() {
                    const DIM = parseFloat(this.dim_thucte);
                    const data = this.listPackage.items;
                    data.forEach(item => {
                        const length = parseFloat(item.length) || 0;
                        const width = parseFloat(item.width) || 0;
                        const height = parseFloat(item.height) || 0;
                        const g_weight = parseFloat(item.g_weight) || 0;
                        if (length && width && height && DIM > 0) {
                            item.v_weight = (length * width * height) / DIM;
                        } else {
                            item.v_weight = 0;
                        }
                        item.c_weight = Math.max(item.v_weight, g_weight);
                        item.v_weight = parseFloat(item.v_weight.toFixed(3));
                        if (item.c_weight < 21) {
                            const base = Math.floor(item.c_weight);
                            const decimal = item.c_weight - base;
                            if (decimal === 0) {
                                item.c_weight = base;
                            } else if (decimal <= 0.5) {
                                item.c_weight = base + 0.5;
                            } else {
                                item.c_weight = base + 1;
                            }
                        } else {
                            item.c_weight = Math.ceil(item.c_weight);
                        }
                        item.c_weight = parseFloat(item.c_weight.toFixed(3));
                    });
                },
            }
        }

        function AddPackageBanDau() {
            return {
                listPackage: collect([]),
                cannangthucte: {{ $item->packages_thucte->isNotEmpty() ? 'true' : 'false' }},
                dim: '{{ $item->dim }}',
                init() {
                    this.$nextTick(() => {
                        this.renderMask();
                    });
                    this.$watch('dim', (value) => {
                        this.updateTotals();
                    });
                },
                async FetchData() {
                    try {
                        const data = await fetch(
                            '{{ url('api.order', ['method' => 'fetch-data-package-ban-dau']) }}', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                },
                                body: JSON.stringify({
                                    id_order: {{ $item->id }}
                                }),
                            });
                        const result = await data.json();
                        this.dim = result.data.dim;
                        this.listPackage = collect(result.data.package);
                        if (this.listPackage.count() === 0) {
                            this.add();
                        }
                    } catch (error) {
                        console.error('Error fetching:', error);
                    }
                },
                get sumVWeight() {
                    return Math.round(this.listPackage.sum('v_weight') * 1000) / 1000;
                },
                get sumCWeight() {
                    return Math.round(this.listPackage.sum('c_weight') * 1000) / 1000;
                },
                add() {
                    this.listPackage.push({
                        id: '',
                        code: '',
                        package_type: {{ \NINACORE\Models\NewsModel::whereType('loai-kien')->orderBy('numb', 'asc')?->pluck('id')?->first() ?? 0 }},
                        g_weight: 0,
                        v_weight: 0,
                        c_weight: 0,
                        length: '',
                        width: '',
                        height: '',
                    })
                },
                remove(index) {
                    this.listPackage.splice(index, 1);
                },
                updateTotals() {
                    const DIM = parseFloat(this.dim);
                    const data = this.listPackage.items;
                    data.forEach(item => {
                        const length = (item.length != '') ? parseFloat(item.length) : 0;
                        const width = (item.width != '') ? parseFloat(item.width) : 0;
                        const height = (item.height != '') ? parseFloat(item.height) : 0;
                        const g_weight = (item.g_weight != '') ? parseFloat(item.g_weight) : 0;
                        if (length && width && height && DIM > 0) {
                            item.v_weight = (length * width * height) / DIM;
                        } else {
                            item.v_weight = 0;
                        }
                        item.c_weight = Math.max(item.v_weight, g_weight);
                        item.v_weight = parseFloat(item.v_weight.toFixed(3));
                        if (item.c_weight < 21) {
                            const base = Math.floor(item.c_weight);
                            const decimal = item.c_weight - base;
                            if (decimal === 0) {
                                item.c_weight = base;
                            } else if (decimal <= 0.5) {
                                item.c_weight = base + 0.5;
                            } else {
                                item.c_weight = base + 1;
                            }
                        } else {
                            item.c_weight = Math.ceil(item.c_weight);
                        }
                        item.c_weight = parseFloat(item.c_weight.toFixed(3));
                    });
                },
            }
        }
    </script>
@endpush
