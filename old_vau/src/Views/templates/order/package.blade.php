<div class="wrap-sender-create xxl:rounded-vw-[5] bg-main-2/30 rounded-[5px] p-[.625rem] py-[1.25rem]"
    x-data="{ open: true }">
    <div class="title-step xxl:mb-vw-[15] mb-[15px] flex items-center justify-between" :class="{ '!mb-0': !open }">
        <h2 class="text-main-1 !mb-0 !font-medium">Thông tin kiện hàng</h2>
        <button type="button" class="xxl:w-vw-[30] xxl:h-vw-[30] flex h-[30px] w-[30px] items-center justify-center"
            @click="open=!open">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-full" width="100%" height="100%" viewBox="0 0 30 30"
                fill="none">
                <path opacity="0.1"
                    d="M5 15C5 6.765 6.765 5 15 5C23.235 5 25 6.765 25 15C25 23.235 23.235 25 15 25C6.765 25 5 23.235 5 15Z"
                    class="fill-main-1" />
                <path d="M11.6667 15H18.3334" class="stroke-main-1" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round" />
                <path d="M15 11.6667V18.3334" class="stroke-main-1" stroke-width="2" stroke-linecap="round"
                    :class="{ 'hidden': open }" stroke-linejoin="round" />
                <path
                    d="M5 15C5 6.765 6.765 5 15 5C23.235 5 25 6.765 25 15C25 23.235 23.235 25 15 25C6.765 25 5 23.235 5 15Z"
                    class="stroke-main-1" stroke-width="2" />
            </svg>
        </button>
    </div>
    <div class="body-step" x-show="open">
        <div class="order-info-sender space-y-[1.25rem]">
            <div class="wrap-input-form flex items-center gap-[0.625rem]">
                <p class="xxl:w-vw-[130px] w-[130px]">Tên sản phẩm:</p>
                <div class="wrap-input-form flex-1">
                    <input type="text" name="dichvu[tensanpham]" id="tensanpham" placeholder="Nhập tên sản phẩm"
                        required class="w-full !border-[#F7F8FA] !bg-[#F7F8FA] !text-black/50" />
                </div>
            </div>
            <div class="space-y-[1.25rem]" x-data="AddPackage()" @setdim.window="DIM = $event.detail;">
                <template x-for="(packageItem, index) in listPackage.items" :key="index">
                    <div class="wrap-input-form flex items-center gap-[0.625rem]" x-init="let timer
                    let isUpdating = false
                    $watch('packageItem', () => {
                        if (isUpdating) return
                        clearTimeout(timer)
                        timer = setTimeout(() => {
                            isUpdating = true
                            updateTotals()
                            // chờ 1 tick rồi mở lại
                            setTimeout(() => isUpdating = false, 0)
                        }, 500)
                    }, { deep: true })">
                        <p class="xxl:w-vw-[130px] w-[130px]">Kích thước (Cm):</p>
                        <div class="wrap-input-form flex flex-1 justify-between gap-[0.625rem]">
                            <div class="wrap-input-form wrap-input-form-package w-[3.125rem]">
                                <input type="number" x-bind:value="index + 1" readonly disabled
                                    class="w-full !border-[#D5D5D5] bg-[#D5D5D5] text-center !text-black/50" />
                            </div>
                            <div class="wrap-input-form wrap-input-form-package w-[6.25rem]">
                                <select x-model="packageItem.package_type"
                                    x-bind:name="'package[' + index + '][package_type]'" required
                                    class="default w-full !border-[#F7F8FA] !bg-[#F7F8FA] !text-black/50">
                                    @foreach (\NINACORE\Models\NewsModel::whereType('loai-kien')->orderBy('numb', 'asc')->get() as $loaiKien)
                                        <option value="{{ $loaiKien->id }}">{{ $loaiKien->namevi }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="wrap-input-form wrap-input-form-package w-[6.25rem]">
                                <input type="number" x-bind:value="packageItem.length"
                                    x-bind:name="'package[' + index + '][length]'" min="0" step="0.1"
                                    @input="packageItem.length = sanitizeNumber($event.target.value)" placeholder="Dài"
                                    required class="mask-kien w-full !border-[#F7F8FA] bg-[#F7F8FA] !text-black/50" />
                            </div>
                            <div class="wrap-input-form wrap-input-form-package w-[6.25rem]">
                                <input type="number" x-model="packageItem.width"
                                    x-bind:name="'package[' + index + '][width]'" min="0" step="0.1"
                                    placeholder="Rộng" required
                                    class="mask-kien w-full !border-[#F7F8FA] bg-[#F7F8FA] !text-black/50" />
                            </div>
                            <div class="wrap-input-form wrap-input-form-package w-[6.25rem]">
                                <input type="number" x-model="packageItem.height"
                                    x-bind:name="'package[' + index + '][height]'" min="0" step="0.1"
                                    placeholder="Cao" required
                                    class="mask-kien w-full !border-[#F7F8FA] bg-[#F7F8FA] !text-black/50" />
                            </div>
                            <div class="wrap-input-form wrap-input-form-package w-[6.25rem]">
                                <input type="number" x-model="packageItem.g_weight"
                                    x-bind:name="'package[' + index + '][g_weight]'" min="0" step="0.1"
                                    placeholder="Cân nặng (Kg)" required
                                    class="mask-kien w-full !border-[#F7F8FA] bg-[#F7F8FA] !text-black/50" />
                            </div>
                            <div class="wrap-input-form flex w-[1.25rem] items-center">
                                <template x-if="index === 0">
                                    <button type="button" class="flex h-[1.25rem] w-full items-center justify-center"
                                        @click.debounce.200ms="add()">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="100%" height="100%"
                                            viewBox="0 0 20 20" fill="none">
                                            <g clip-path="url(#clip0_4129_16719)">
                                                <path
                                                    d="M10.0001 6.66675V13.3334M6.66675 10.0001H13.3334M18.3334 10.0001C18.3334 14.6024 14.6024 18.3334 10.0001 18.3334C5.39771 18.3334 1.66675 14.6024 1.66675 10.0001C1.66675 5.39771 5.39771 1.66675 10.0001 1.66675C14.6024 1.66675 18.3334 5.39771 18.3334 10.0001Z"
                                                    class="stroke-main-1" stroke-width="2" stroke-linecap="round"
                                                    stroke-linejoin="round" />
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
                                    <button type="button" class="flex h-[1.25rem] w-full items-center justify-center"
                                        @click="remove(index)">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="100%" height="100%"
                                            viewBox="0 0 20 20" fill="none">
                                            <g clip-path="url(#clip0_4129_16791)">
                                                <path
                                                    d="M10.0001 10.0001H13.3334H6.66675M18.3334 10.0001C18.3334 14.6024 14.6024 18.3334 10.0001 18.3334C5.39771 18.3334 1.66675 14.6024 1.66675 10.0001C1.66675 5.39771 5.39771 1.66675 10.0001 1.66675C14.6024 1.66675 18.3334 5.39771 18.3334 10.0001Z"
                                                    stroke="#7C7C7C" stroke-width="2" stroke-linecap="round"
                                                    stroke-linejoin="round" />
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
                            <input type="number" x-bind:value="listPackage.count()" readonly disabled
                                class="w-full !border-[#D5D5D5] bg-[#D5D5D5] text-center !text-black/50" />
                        </div>
                        <div class="wrap-input-form flex flex-1 items-center justify-end gap-[0.625rem]">
                            <p class="">Tổng cân nặng Quy đổi / Tính phí (Kg):</p>
                            <div class="wrap-input-form w-[6.25rem]">
                                <input type="text" value="0" readonly disabled
                                    x-bind:value="listPackage.sum('v_weight')"
                                    class="w-full !border-[#D5D5D5] bg-[#D5D5D5] text-center !text-black/50" />
                            </div>
                            <div class="wrap-input-form w-[6.25rem]">
                                <input type="text" value="0" readonly disabled
                                    x-bind:value="listPackage.sum('c_weight')"
                                    class="w-full !border-[#D5D5D5] bg-[#D5D5D5] text-center !text-black/50" />
                            </div>
                        </div>
                        <div class="wrap-input-form flex w-[1.25rem] items-center"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@push('scripts')
    <script>
        function AddPackage() {
            return {
                DIM: 0,
                listPackage: collect([]),
                init() {
                    if (this.listPackage.count() === 0) {
                        this.add();
                    }
                    this.$nextTick(() => {
                        this.renderMask();
                    });
                },
                add() {
                    this.listPackage.push({
                        package_type: {{ \NINACORE\Models\NewsModel::whereType('loai-kien')->orderBy('numb', 'asc')?->pluck('id')?->first() ?? 0 }},
                        g_weight: '',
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
                    const data = this.listPackage.items;
                    const DIM = parseFloat(this.DIM) || 0;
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
                        item.v_weight = parseFloat(item.v_weight.toFixed(2));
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
                        item.c_weight = parseFloat(item.c_weight.toFixed(2));
                        item.v_weight = parseFloat(item.v_weight.toFixed(2));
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
                renderMask() {
                    $(".mask-kien").mask("ZZZZZZZZZZZZZ", {
                        translation: {
                            'Z': {
                                pattern: /[0-9.,]/
                            }
                        }
                    });
                }
            }
        }
    </script>
@endpush
