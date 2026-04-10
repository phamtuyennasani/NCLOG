@php
    $dataDichvu = \NINACORE\Models\NewsModel::whereIn('type', [
        'dich-vu',
        'chi-nhanh-nhan-hang',
        'dich-vu-chi-tiet',
        'tinh-trang-don',
        'loai-buu-gui',
        'ly-do-gui-hang',
        'hinh-thuc-gui-hang',
        'delivery-term',
        'hinh-thuc-van-chuyen',
        'nha-cung-ung',
        'hang-bay',
        'tinh-trang-don',
        'dai-ly',
        'doi-tac-chung-chuyen',
    ])
        ->orderBy('numb', 'asc')
        ->get();
    $listDichVu = $dataDichvu->where('type', 'dich-vu')->toArray();
    $dichvuChitiet = $dataDichvu->where('type', 'dich-vu-chi-tiet')->toArray();
    $chinhanhNhanhang = $dataDichvu->where('type', 'chi-nhanh-nhan-hang')->toArray();
    $daily = $dataDichvu->where('type', 'dai-ly')->toArray();
    $hangbay = $dataDichvu->where('type', 'hang-bay')->toArray();
    $doitacchungchuyen = $dataDichvu->where('type', 'doi-tac-chung-chuyen')->toArray();
@endphp
<div x-data="ChangeDichVu()">
    <div class="title-box-detail flex items-center justify-between" :class="{ 'mb-0': openDetail }">
        <div class="title-box-detail-gap flex items-center" :class="{ 'mb-0': openDetail }">
            <h3 x-text="!openDetail ? 'Dịch vụ' : 'Consignee:'">Dịch vụ</h3>
            <p x-cloak x-show="openDetail">
                <span>{{ $item->info_receiver['tenlienhe'] }}, {{ $item->country->name }},</span>
                <i class="{{ !empty($item->info_receiver['vsvx']) ? 'text-red-500' : '' }} not-italic">{{ $item->info_receiver['postcode'] }}
                    @if (!empty($item->info_receiver['vsvx']))
                        (VSVX)
                    @endif
                </i>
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
                    <p><span>{{ $item->getdichvu->name }} / {{ $item->chitietdichvu->name }}</span>
                    </p>
                    <p class="!text-[#8C8C8C]">{{ $item->dichvudikem }}</p>
                </li>
            </ul>
        </div>
        <hr>
        <div class="title-box-detail flex items-center justify-between">
            <h3>Hình thức gửi hàng:</h3>
        </div>
        <div class="info-box-header">
            <ul>
                <li>
                    <p><span>{{ $item->loaibuugui->name }} / {{ $item->hinhthucguihang->name }}</span>
                    </p>
                    <p class="!mb-0 !font-normal">{{ $item->lydoguihang->name }} /
                        {{ $item->deliveryterm->name }}</p>
                    @if (!empty($item->dichvu['hangdevo']))
                        <p class="mb-0 mt-2 !font-normal"><i class="text-red-500">Hàng để vỡ </i></p>
                    @endif
                </li>
            </ul>
        </div>
    </div>
    <template x-teleport="body">
        <form action="" id="updateFormDichVu" novalidate class="update-form" @submit.prevent="submitForm">
            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
            <input type="hidden" name="id_order" value="{{ $item->id }}" />
            <div class="modal fade parmodal-backdrop" id="modalChangeDichVu" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="modalChangeDichVuLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content space-y-[0.9375rem] !bg-[#ffffff]">
                        <div class="box-change-dichvu !bg-[#F7F8FA]">
                            <div class="col-modal-title">
                                <h4>Dịch vụ</h4>
                            </div>
                            <div>
                                <div class="grid grid-cols-3 gap-[0.6875rem]">
                                    <div class="wrap-input-form wrap-block-step">
                                        <p>Dịch vụ <span>*</span></p>
                                        @component('component.tom.selectTemplate', [
                                            'name' => 'dichvu[id_dichvu]',
                                            'id' => 'id_dichvu',
                                            'required' => 'required',
                                            'class' => 'w-full',
                                            'placeholder' => 'CHỌN DỊCH VỤ',
                                            'attr' => request()->userLogin()->hasRole(ADMIN)
                                                ? 'data-template="0"'
                                                : 'readonly disabled data-template="0"',
                                            'options' => array_merge(
                                                [['value' => '', 'text' => 'CHỌN DỊCH VỤ']],
                                                array_map(function ($dichVu) {
                                                    return [
                                                        'value' => $dichVu['id'],
                                                        'text' => $dichVu['namevi'],
                                                    ];
                                                }, $listDichVu)),
                                        ])
                                        @endcomponent
                                    </div>
                                    <div class="wrap-input-form wrap-block-step">
                                        <p>Chi tiết dịch vụ</p>
                                        @component('component.tom.selectTemplate', [
                                            'name' => 'dichvu[id_chitiet_dichvu]',
                                            'id' => 'id_chitiet_dichvu',
                                            'required' => '',
                                            'class' => 'w-full',
                                            'placeholder' => 'CHỌN CHI TIẾT DỊCH VỤ',
                                            'attr' => 'data-template="0" ',
                                            'options' => !empty($dichvuChitiet)
                                                ? array_merge(array_map(function ($dichVu) {
                                                        return [
                                                            'value' => $dichVu['id'],
                                                            'text' => $dichVu['namevi'],
                                                        ];
                                                    }, $dichvuChitiet))
                                                : [['value' => '', 'text' => 'CHỌN CHI TIẾT DỊCH VỤ']],
                                        ])
                                        @endcomponent
                                    </div>
                                    <div class="wrap-input-form wrap-block-step">
                                        <p>Chi nhánh nhận hàng</p>
                                        @component('component.tom.selectTemplate', [
                                            'name' => 'dichvu[id_chinhanh_nhanhang]',
                                            'id' => 'id_chinhanh_nhanhang',
                                            'required' => '',
                                            'class' => 'w-full',
                                            'placeholder' => 'CHỌN CHI NHÁNH NHẬN HÀNG',
                                            'attr' => 'data-template="0"',
                                            'options' => array_merge(
                                                [['value' => '', 'text' => 'CHỌN CHI NHÁNH NHẬN HÀNG']],
                                                array_map(function ($dichVu) {
                                                    return [
                                                        'value' => $dichVu['id'],
                                                        'text' => $dichVu['namevi'],
                                                    ];
                                                }, $chinhanhNhanhang)),
                                        ])
                                        @endcomponent
                                    </div>
                                    <div class="wrap-input-form col-span-full flex items-start">
                                        <p class="xxl:w-vw-[120] !mb-0 mr-5 w-[120px] !leading-6">Dịch vụ đi kèm:</p>
                                        <div class="wrap-input-form flex flex-1 flex-wrap items-center gap-x-[1.375rem] gap-y-[.625rem]">
                                            @foreach ($dichvudikem as $k => $dichvu)
                                                <div class="group-radio flex items-center gap-[.313rem]">
                                                    <input type="checkbox" name="dichvu[dichvudikem][]" {{ in_array($dichvu['id'], $item->dichvu['dichvudikem'] ?? []) ? 'checked' : '' }} id="dich_vu_di_kem_{{ $dichvu['id'] }}"
                                                        value="{{ $dichvu['id'] }}" class="h-[16px] w-[16px]" />
                                                    <label for="dich_vu_di_kem_{{ $dichvu['id'] }}" class="mb-0 cursor-pointer select-none">{{ $dichvu['namevi'] }}</label>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="box-change-dichvu !bg-[#F7F8FA]">
                            <div class="col-modal-title">
                                <h4>Hình thức gửi hàng</h4>
                            </div>
                            <div class="grid grid-cols-1 gap-y-[0.6875rem]">
                                <div class="wrap-input-form flex items-start">
                                    <p class="xxl:w-vw-[161] mr-1 w-[161px]">Loại bưu gửi: <span>*</span></p>
                                    <div class="wrap-input-form flex flex-1 flex-wrap items-center gap-[1.375rem]">
                                        @foreach ($dataDichvu->where('type', 'loai-buu-gui')->values()->toArray() as $k => $loaiBuuGui)
                                            <div class="group-radio flex items-center gap-[.313rem]">
                                                <input type="radio" name="dichvu[loaibuugui]" {{ $loaiBuuGui['id'] == ($item['dichvu']['loaibuugui'] ?? '') ? 'checked' : '' }} id="loai_buu_gui_{{ $loaiBuuGui['id'] }}"
                                                    value="{{ $loaiBuuGui['id'] }}" class="h-[16px] w-[16px]" />
                                                <label for="loai_buu_gui_{{ $loaiBuuGui['id'] }}" class="mb-0 cursor-pointer select-none">{{ $loaiBuuGui['namevi'] }}</label>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                                <div class="wrap-input-form flex items-start">
                                    <p class="xxl:w-vw-[161] mr-1 w-[161px]">Lý do gửi hàng: <span>*</span></p>
                                    <div class="wrap-input-form flex flex-1 flex-wrap items-center gap-[1.375rem]">
                                        @foreach ($dataDichvu->where('type', 'ly-do-gui-hang')->values()->toArray() as $k => $lyDoGuiHang)
                                            <div class="group-radio flex items-center gap-[.313rem]">
                                                <input type="radio" name="dichvu[lydoguihang]" id="ly_do_gui_hang_{{ $lyDoGuiHang['id'] }}" {{ $lyDoGuiHang['id'] == ($item['dichvu']['lydoguihang'] ?? '') ? 'checked' : '' }}
                                                    value="{{ $lyDoGuiHang['id'] }}" class="h-[16px] w-[16px]" />
                                                <label for="ly_do_gui_hang_{{ $lyDoGuiHang['id'] }}" class="mb-0 cursor-pointer select-none">{{ $lyDoGuiHang['namevi'] }}</label>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                                <div class="wrap-input-form flex items-start">
                                    <p class="xxl:w-vw-[161] mr-1 w-[161px]">Hình thức gửi hàng: <span>*</span></p>
                                    <div class="wrap-input-form flex flex-1 flex-wrap items-center gap-[1.375rem]">
                                        @foreach ($dataDichvu->where('type', 'hinh-thuc-gui-hang')->values()->toArray() as $k => $hinhThucGuiHang)
                                            <div class="group-radio flex items-center gap-[.313rem]">
                                                <input type="radio" name="dichvu[hinhthucguihang]" {{ $hinhThucGuiHang['id'] == ($item['dichvu']['hinhthucguihang'] ?? '') ? 'checked' : '' }} id="hinh_thuc_gui_hang_{{ $hinhThucGuiHang['id'] }}"
                                                    value="{{ $hinhThucGuiHang['id'] }}" class="h-[16px] w-[16px]" />
                                                <label for="hinh_thuc_gui_hang_{{ $hinhThucGuiHang['id'] }}" class="mb-0 cursor-pointer select-none">{{ $hinhThucGuiHang['namevi'] }}</label>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                                <div class="wrap-input-form flex items-start">
                                    <p class="xxl:w-vw-[161] mr-1 w-[161px]">Delivery Term: <span>*</span></p>
                                    <div class="wrap-input-form flex flex-1 flex-wrap items-center gap-[1.375rem]">
                                        @foreach ($dataDichvu->where('type', 'delivery-term')->values()->toArray() as $k => $deliveryTerm)
                                            <div class="group-radio flex items-center gap-[.313rem]">
                                                <input type="radio" name="dichvu[deliveryterm]" {{ $k == 0 ? 'checked' : '' }} id="delivery_term_{{ $deliveryTerm['id'] }}" value="{{ $deliveryTerm['id'] }}" class="h-[16px] w-[16px]" />
                                                <label for="delivery_term_{{ $deliveryTerm['id'] }}" class="mb-0 cursor-pointer select-none">{{ $deliveryTerm['namevi'] }}</label>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                        @if (request()->userLogin()->hasAnyRole([ADMIN, MANAGER, CS]))
                            <div class="box-change-dichvu !bg-[#F7F8FA]">
                                <div class="col-modal-title">
                                    <h4>Yêu cầu xử lý</h4>
                                </div>
                                <div class="grid grid-cols-3 gap-[0.6875rem]">
                                    <div class="wrap-input-form wrap-block-step">
                                        <p>Chọn đại lý (nếu có)</p>
                                        @component('component.tom.selectTemplate', [
                                            'name' => 'dichvu[id_daily]',
                                            'id' => 'id_daily',
                                            'required' => '',
                                            'class' => 'w-full',
                                            'placeholder' => 'Chọn Đại Lý',
                                            'attr' => 'data-template="0"',
                                            'options' => array_merge(
                                                [['value' => '', 'text' => 'Chọn Đại Lý']],
                                                array_map(function ($daily) {
                                                    return [
                                                        'value' => $daily['id'],
                                                        'text' => $daily['namevi'],
                                                    ];
                                                }, $daily)),
                                        ])
                                        @endcomponent
                                    </div>
                                    <div class="wrap-input-form wrap-block-step">
                                        <p>Hãng bay</p>
                                        @component('component.tom.selectTemplate', [
                                            'name' => 'dichvu[id_hangbay]',
                                            'id' => 'id_hangbay',
                                            'required' => '',
                                            'class' => 'w-full',
                                            'placeholder' => 'Chọn Hãng Bay',
                                            'attr' => 'data-template="0"',
                                            'options' => array_merge(
                                                [['value' => '', 'text' => 'Chọn Hãng Bay']],
                                                array_map(function ($hangbay) {
                                                    return [
                                                        'value' => $hangbay['id'],
                                                        'text' => $hangbay['namevi'],
                                                    ];
                                                }, $hangbay)),
                                        ])
                                        @endcomponent
                                    </div>
                                    <div class="wrap-input-form wrap-block-step">
                                        <p>Đối tác chung chuyển</p>
                                        @component('component.tom.selectTemplate', [
                                            'name' => 'dichvu[id_doitacchungchuyen]',
                                            'id' => 'id_doitacchungchuyen',
                                            'required' => '',
                                            'class' => 'w-full',
                                            'placeholder' => 'Chọn Đối Tác',
                                            'attr' => 'data-template="0"',
                                            'options' => array_merge(
                                                [['value' => '', 'text' => 'Chọn Đối Tác']],
                                                array_map(function ($doitacchungchuyen) {
                                                    return [
                                                        'value' => $doitacchungchuyen['id'],
                                                        'text' => $doitacchungchuyen['namevi'],
                                                    ];
                                                }, $doitacchungchuyen)),
                                        ])
                                        @endcomponent
                                    </div>
                                    <div class="wrap-input-form col-span-full flex items-start">
                                        <p class="xxl:w-vw-[161] mr-1 w-[161px]">Tình trạng đơn</p>
                                        <div class="wrap-input-form flex flex-1 flex-wrap items-center gap-[1.375rem]">
                                            @foreach ($dataDichvu->where('type', 'tinh-trang-don')->values()->toArray() as $k => $tinhtrangdon)
                                                <div class="group-radio flex items-center gap-[.313rem]">
                                                    <input type="checkbox" name="dichvu[tinhtrangdon][]" {{ in_array($tinhtrangdon['id'], $item->dichvu['tinhtrangdon'] ?? []) ? 'checked' : '' }} id="tinhtrangdon_{{ $tinhtrangdon['id'] }}"
                                                        value="{{ $tinhtrangdon['id'] }}" class="h-[16px] w-[16px]" />
                                                    <label for="tinhtrangdon_{{ $tinhtrangdon['id'] }}" class="mb-0 cursor-pointer select-none">{{ $tinhtrangdon['namevi'] }}</label>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                        @if (request()->userLogin()->hasAnyRole([ADMIN, MANAGER]))
                            <div class="box-change-dichvu !bg-[#F7F8FA]">
                                <div class="col-modal-title">
                                    <h4>Nhân viên xử lý</h4>
                                </div>
                                <div class="grid grid-cols-3 gap-[0.6875rem]">
                                    <div class="wrap-input-form wrap-block-step">
                                        <p>Chọn CS phụ trách</p>
                                        @component('component.tom.selectTemplate', [
                                            'name' => 'data[id_cs]',
                                            'id' => 'id_cs',
                                            'required' => '',
                                            'class' => 'w-full',
                                            'placeholder' => 'Chọn CS phụ trách',
                                            'attr' => 'data-template="0"',
                                            'options' => array_merge(
                                                [['value' => 0, 'text' => 'Chọn CS phụ trách']],
                                                array_map(function ($listCS) {
                                                    return [
                                                        'value' => $listCS['id'],
                                                        'text' => $listCS['fullname'] . (!empty($listCS['code']) ? ' - ' . $listCS['code'] : ''),
                                                    ];
                                                }, $listCS->toArray())),
                                        ])
                                        @endcomponent
                                    </div>
                                    <div class="wrap-input-form wrap-block-step">
                                        <p>Chọn OPS phụ trách</p>
                                        @component('component.tom.selectTemplate', [
                                            'name' => 'data[id_ops]',
                                            'id' => 'id_ops',
                                            'required' => '',
                                            'class' => 'w-full',
                                            'placeholder' => 'Chọn OPS phụ trách',
                                            'attr' => 'data-template="0"',
                                            'options' => array_merge(
                                                [['value' => 0, 'text' => 'Chọn OPS phụ trách']],
                                                array_map(function ($listOPS) {
                                                    return [
                                                        'value' => $listOPS['id'],
                                                        'text' => $listOPS['fullname'] . (!empty($listOPS['code']) ? ' - ' . $listOPS['code'] : ''),
                                                    ];
                                                }, $listOPS->toArray())),
                                        ])
                                        @endcomponent
                                    </div>
                                    <div class="wrap-input-form wrap-block-step">
                                        <p>Chọn kế toán phụ trách</p>
                                        @component('component.tom.selectTemplate', [
                                            'name' => 'data[id_ketoan]',
                                            'id' => 'id_ketoan',
                                            'required' => '',
                                            'class' => 'w-full',
                                            'placeholder' => 'Chọn kế toán phụ trách',
                                            'attr' => 'data-template="0"',
                                            'options' => array_merge(
                                                [['value' => 0, 'text' => 'Chọn kế toán phụ trách']],
                                                array_map(function ($listKT) {
                                                    return [
                                                        'value' => $listKT['id'],
                                                        'text' => $listKT['fullname'] . (!empty($listKT['code']) ? ' - ' . $listKT['code'] : ''),
                                                    ];
                                                }, $listKT->toArray())),
                                        ])
                                        @endcomponent
                                    </div>
                                </div>
                            </div>
                        @endif
                        <div class="line !my-[.9375rem] !mt-0"></div>
                        <div class="form-action-footer flex items-center justify-start">
                            <button type="submit" class="cus-btn btn-create !border-main-1 !bg-main-1">Cập
                                nhật lại</button>
                            <button type="button" class="cus-btn btn-out" @click="myModal.hide()">Thoát</button>
                            @if (!empty($item->lastupdateinfoDichvu['user']))
                                <p class="note-capnhat mb-0 flex-1">Last updated:
                                    {{ \Carbon\Carbon::parse($item->lastupdateinfoDichvu['time'])->timezone('Asia/Ho_Chi_Minh')->format('H:i:s') }}
                                    -
                                    Date:
                                    {{ \Carbon\Carbon::parse($item->lastupdateinfoDichvu['time'])->timezone('Asia/Ho_Chi_Minh')->format('d-m-Y') }}
                                    by
                                    {{ $item->lastupdateinfoDichvu['user']->fullname }}
                                    {{ !empty($item->lastupdateinfoDichvu['user']->code) ? ' - MNV: ' . $item->lastupdateinfoDichvu['user']->code : '' }}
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
        function ChangeDichVu() {
            return {
                myModal: null,
                dichvu: [],
                init() {
                    this.$nextTick(() => {
                        this.myModal = new bootstrap.Modal(document.getElementById('modalChangeDichVu'));
                    });
                },
                async FetchData() {
                    holdonCustomOpen();
                    const data = await fetch(
                        '{{ url('api.order', ['method' => 'fetch-info-dich-vu']) }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                            },
                            body: JSON.stringify({
                                id_order: {{ $item->id }}
                            }),
                        });
                    const result = await data.json();
                    this.dichvu = result.data ?? [];
                    window.tomSelectInstances['id_dichvu'].setValue(this.dichvu.dichvu.id_dichvu);
                    window.tomSelectInstances['id_chinhanh_nhanhang'].setValue(this.dichvu.dichvu.id_chinhanh_nhanhang);
                    window.tomSelectInstances['id_chitiet_dichvu'].setValue(this.dichvu.dichvu.id_chitiet_dichvu);
                    if (window.tomSelectInstances['id_daily']) {
                        window.tomSelectInstances['id_daily'].setValue(this.dichvu.dichvu.id_daily);
                    }
                    if (window.tomSelectInstances['id_hangbay']) {
                        window.tomSelectInstances['id_hangbay'].setValue(this.dichvu.dichvu.id_hangbay);
                    }
                    if (window.tomSelectInstances['id_doitacchungchuyen']) {
                        window.tomSelectInstances['id_doitacchungchuyen'].setValue(this.dichvu.dichvu.id_doitacchungchuyen);
                    }
                    if (window.tomSelectInstances['id_cs']) {
                        window.tomSelectInstances['id_cs'].setValue(this.dichvu.dichvu.id_cs);
                    }
                    if (window.tomSelectInstances['id_ops']) {
                        window.tomSelectInstances['id_ops'].setValue(this.dichvu.dichvu.id_ops);
                    }
                    if (window.tomSelectInstances['id_ketoan']) {
                        window.tomSelectInstances['id_ketoan'].setValue(this.dichvu.dichvu.id_ketoan);
                    }
                    this.$nextTick(() => {
                        this.myModal.show();
                        holdonClose();
                    });
                },
                submitForm() {
                    const form = document.getElementById("updateFormDichVu");
                    if (!form) return;
                    if (!form.checkValidity()) {
                        form.classList.add("was-validated");
                        return;
                    }
                    if (form.checkValidity() === true) {
                        holdonCustomOpen();
                        const formData = new FormData(form);
                        fetch('{{ url('api.order', ['method' => 'update-thong-tin-dich-vu']) }}', {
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
