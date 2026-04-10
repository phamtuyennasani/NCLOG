@extends('layout')
@section('content')
    <div class="wrap-main-page" x-data="NhanSu">
        <form action="{{ url($com, ['type' => $type, 'method' => 'save']) }}" method="post" enctype="multipart/form-data" @submit.prevent="onSubmit();">
            <div class="header-page-dulieu xxl:p-vw-[10] flex items-center justify-between p-[10px] pt-0">
                <p class="xxl:!text-vw-[20] mb-0 !text-[20px] !font-bold capitalize !leading-normal">Khách hàng /
                    {{ $config['title_main'] }}
                </p>
            </div>
            <div class="main-table xxl:p-vw-[15] xxl:rounded-vw-[10] rounded-[10px] bg-white p-[15px]">
                <div class="title-dulieu xxl:mb-vw-[20] mb-[20px] flex items-center justify-between">
                    <p class="xxl:text-vw-[18] mb-0 text-[18px] font-semibold capitalize">Cập nhật
                        {{ $config['title_main'] }}
                    </p>
                </div>
                <div class="xxl:mb-vw-[15] mb-[15px]">
                    <div class="box-from-data">
                        <input type="hidden" name="type" value="{{ $type }}">
                        <input type="hidden" name="data[code]" value="{{ $item->code }}">
                        @if (!empty($item))
                            <input type="hidden" name="id" value="{{ $item->id }}">
                            <input type="hidden" name="data[uuid]" value="{{ $item->uuid }}">
                        @endif
                        <div class="grid grid-cols-3 gap-[1rem]">
                            <div class="col-span-2">
                                <label for="fullname" class="xxl:mb-vw-[3] xxl:text-vw-[15] mb-[3px] block text-[15px] font-medium text-gray-900">Tên
                                    công ty nhận<span class="xxl:text-vw-[14] inline-block text-[14px] !text-red-400">*</span></label>
                                @component('component.input', [
                                    'field' => 'fullname',
                                    'name' => 'data[fullname]',
                                    'field_type' => 'text',
                                    'required' => true,
                                    'value' => @$item->fullname ?? '',
                                    'placeholder' => 'Họ tên khách hàng',
                                ])
                                @endcomponent
                            </div>
                            <div class="">
                                <label for="tenlienhe" class="xxl:mb-vw-[3] xxl:text-vw-[15] mb-[3px] block text-[15px] font-medium text-gray-900">Tên
                                    người nhận<span class="xxl:text-vw-[14] inline-block text-[14px] !text-red-400">*</span></label>
                                @component('component.input', [
                                    'field' => 'tenlienhe',
                                    'name' => 'data[options][tenlienhe]',
                                    'field_type' => 'text',
                                    'required' => true,
                                    'value' => @$item->options['tenlienhe'] ?? '',
                                    'placeholder' => 'Tên liên hệ',
                                ])
                                @endcomponent
                            </div>
                            <div>
                                <label for="id_province" class="xxl:mb-vw-[3] xxl:text-vw-[15] mb-[3px] block text-[15px] font-medium text-gray-900">Quốc
                                    gia<span class="xxl:text-vw-[14] inline-block text-[14px] !text-red-400">*</span></label>
                                <div class="eml-select2">
                                    <select id="id_country" class="select-select2 block w-full rounded-lg !border !border-gray-300 !bg-gray-50 !p-2.5 !text-sm !text-gray-900 focus:!border-blue-500 focus:!ring-blue-500"
                                        name="data[options][id_country]">
                                        <option value="0">Chọn quốc gia</option>
                                        <template x-for="(item, index) in countrys" :key="index">
                                            <option :value="item.id" x-bind:data-mavung="(item.mavung ?? '')" :selected="item.id == {{ @$item->options['id_country'] ?? 0 }}" x-text="item.namevi + ' - ' + item.code">
                                            </option>
                                        </template>
                                    </select>
                                </div>
                            </div>
                            <div>
                                <label for="phone" class="xxl:mb-vw-[3] xxl:text-vw-[15] mb-[3px] block text-[15px] font-medium text-gray-900">Số
                                    điện thoại<span class="xxl:text-vw-[14] inline-block text-[14px] !text-red-400">*</span></label>
                                <div class="grid grid-cols-12 gap-x-[0.5rem]">
                                    <div class="col-span-2">
                                        @component('component.input', [
                                            'field' => 'mavung',
                                            'name' => 'data[options][mavung]',
                                            'field_type' => 'text',
                                            'required' => false,
                                            'value' => @$item->options['mavung'] ?? '',
                                            'placeholder' => '+84',
                                        ])
                                        @endcomponent
                                    </div>
                                    <div class="col-span-10">
                                        @component('component.input', [
                                            'field' => 'phone',
                                            'name' => 'data[phone]',
                                            'field_type' => 'text',
                                            'required' => true,
                                            'value' => @$item->phone ?? '',
                                            'placeholder' => 'Số điện thoại',
                                        ])
                                        @endcomponent
                                    </div>
                                </div>
                            </div>
                            <div>
                                <label for="email" class="xxl:mb-vw-[3] xxl:text-vw-[15] mb-[3px] block text-[15px] font-medium text-gray-900">Email<span
                                        class="xxl:text-vw-[14] inline-block text-[14px] !text-red-400">*</span></label>
                                @component('component.input', [
                                    'field' => 'email',
                                    'name' => 'data[email]',
                                    'field_type' => 'email',
                                    'required' => true,
                                    'readonly' => !empty($item) ? true : false,
                                    'value' => @$item->email ?? '',
                                    'placeholder' => 'Email',
                                ])
                                @endcomponent
                            </div>
                            <div class="col-span-full">
                                <label for="diachi" class="xxl:mb-vw-[3] xxl:text-vw-[15] mb-[3px] block text-[15px] font-medium text-gray-900">Địa
                                    chỉ <span class="xxl:text-vw-[14] inline-block text-[14px] !text-red-400">*</span></label>
                                @component('component.input', [
                                    'field' => 'diachi',
                                    'name' => 'data[options][address]',
                                    'field_type' => 'text',
                                    'required' => true,
                                    'value' => @$item->options['address'] ?? '',
                                    'placeholder' => 'Địa chỉ',
                                ])
                                @endcomponent
                            </div>
                            <div class="">
                                <label for="tinh_bang" class="xxl:mb-vw-[3] xxl:text-vw-[15] mb-[3px] block text-[15px] font-medium text-gray-900">Tỉnh
                                    / Bang</label>
                                @component('component.input', [
                                    'field' => 'tinh_bang',
                                    'name' => 'data[options][state]',
                                    'field_type' => 'text',
                                    'required' => false,
                                    'value' => @$item->options['state'] ?? '',
                                    'placeholder' => 'Tỉnh / Bang',
                                ])
                                @endcomponent
                            </div>
                            <div class="">
                                <label for="thanhpho" class="xxl:mb-vw-[3] xxl:text-vw-[15] mb-[3px] block text-[15px] font-medium text-gray-900">Thành
                                    phố</label>
                                @component('component.input', [
                                    'field' => 'thanhpho',
                                    'name' => 'data[options][city]',
                                    'field_type' => 'text',
                                    'required' => false,
                                    'value' => @$item->options['city'] ?? '',
                                    'placeholder' => 'Thành phố',
                                ])
                                @endcomponent
                            </div>
                            <div class="">
                                <label for="postcode" class="xxl:mb-vw-[3] xxl:text-vw-[15] mb-[3px] block text-[15px] font-medium text-gray-900">Postcode
                                    <span class="xxl:text-vw-[14] inline-block text-[14px] !text-red-400">*</span></label>
                                @component('component.input', [
                                    'field' => 'postcode',
                                    'name' => 'data[options][postcode]',
                                    'field_type' => 'text',
                                    'required' => true,
                                    'value' => @$item->options['postcode'] ?? '',
                                    'placeholder' => 'Postcode',
                                ])
                                @endcomponent
                            </div>
                            @if (request()->userLogin()->hasAnyRole([ADMIN, CS]))
                                <div class="">
                                    <label for="id_sale" class="xxl:mb-vw-[3] xxl:text-vw-[15] mb-[3px] block text-[15px] font-medium text-gray-900">Sale
                                        phụ trách <span class="xxl:text-vw-[14] inline-block text-[14px] !text-red-400">*</span></label>
                                    <div class="eml-select2">
                                        <select id="id_sale" required
                                            class="select-select2 block w-full rounded-lg !border !border-gray-300 !bg-gray-50 !p-2.5 !text-sm !text-gray-900 focus:!border-blue-500 focus:!ring-blue-500" name="data[id_sale]">
                                            <option value="">Sale phụ trách</option>
                                            @foreach (@$salePhutrach as $sale)
                                                <option value="{{ $sale->id }}" {{ $sale->id == @$item->id_sale ? 'selected' : '' }}>
                                                    {{ $sale->fullname }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            @else
                                @if (request()->userLogin()->hasRole(SALE))
                                    <input type="hidden" name="data[id_sale]" value="{{ request()->userLogin()->id }}">
                                @else
                                    <input type="hidden" name="data[id_sale]" value="{{ request()->userLogin()->id_sale }}">
                                @endif
                            @endif
                            @if (!request()->userLogin()->hasRole(CTV))
                                <div class="">
                                    <label for="id_ctv" class="xxl:mb-vw-[3] xxl:text-vw-[15] mb-[3px] block text-[15px] font-medium text-gray-900">CTV
                                        phụ trách </label>
                                    <div class="eml-select2">
                                        <select id="id_ctv" class="select-select2 block w-full rounded-lg !border !border-gray-300 !bg-gray-50 !p-2.5 !text-sm !text-gray-900 focus:!border-blue-500 focus:!ring-blue-500"
                                            name="data[id_ctv]">
                                            <option value="0">Cộng tác viên phụ trách</option>
                                            @foreach (@$ctvPhutrach ?? [] as $v)
                                                <option value="{{ $v->id }}" {{ $v->id == @$item->id_ctv ? 'selected' : '' }}>
                                                    {{ $v->fullname . ' - ' . $v->code }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            @else
                                <input type="hidden" name="data[id_ctv]" value="{{ request()->userLogin()->id }}">
                            @endif
                            <div class="">
                                <label for="id_khachhang" class="xxl:mb-vw-[3] xxl:text-vw-[15] mb-[3px] block text-[15px] font-medium text-gray-900">Khách
                                    hàng </label>
                                <div class="eml-select2">
                                    <select id="id_khachhang" class="select-select2 block w-full rounded-lg !border !border-gray-300 !bg-gray-50 !p-2.5 !text-sm !text-gray-900 focus:!border-blue-500 focus:!ring-blue-500"
                                        name="data[id_khachhang]">
                                        <option value="0">Khách hàng phụ trách</option>
                                        @foreach (@$customers ?? [] as $v)
                                            <option value="{{ $v->id }}" {{ $v->id == @$item->id_khachhang ? 'selected' : '' }}>
                                                {{ $v->fullname . ' - ' . $v->code }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="group-button-action xxl:gap-x-vw-[10] flex items-center justify-end gap-x-[10px]">
                    <input name="csrf_token" type="hidden" value="{{ csrf_token() }}">
                    <button class="btn xxl:!rounded-vw-[8] xxl:gap-x-vw-[2] !bg-main-1 hover:!bg-update active:!bg-update !flex items-center justify-center gap-x-[2px] !rounded-[8px] capitalize text-white" type="submit">
                        <span class="xxl:w-vw-[24] inline-block w-[24px]">
                            <svg xmlns="http://www.w3.org/2000/svg" width="100%" height="100%" preserveAspectRatio="none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-device-floppy">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <path d="M6 4h10l4 4v10a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-12a2 2 0 0 1 2 -2" />
                                <path d="M12 14m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0" />
                                <path d="M14 4l0 4l-6 0l0 -4" />
                            </svg>
                        </span>
                        Lưu nội dung
                    </button>
                    <a class="btn xxl:!rounded-vw-[8] xxl:gap-x-vw-[5] !bg-alert/90 hover:!bg-alert active:!bg-alert !flex items-center justify-center gap-x-[5px] !rounded-[8px] capitalize text-white"
                        href="{{ url('nhansu', ['type' => $type, 'method' => '']) }}">
                        <span class="xxl:w-vw-[24] inline-block w-[24px]">
                            <svg xmlns="http://www.w3.org/2000/svg" width="100%" height="100%" preserveAspectRatio="none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-logout-2">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <path d="M10 8v-2a2 2 0 0 1 2 -2h7a2 2 0 0 1 2 2v12a2 2 0 0 1 -2 2h-7a2 2 0 0 1 -2 -2v-2" />
                                <path d="M15 12h-12l3 -3" />
                                <path d="M6 15l-3 -3" />
                            </svg>
                        </span>
                        Thoát
                    </a>
                </div>
            </div>
        </form>
    </div>
@endsection
@push('scripts')
    <script>
        function NhanSu() {
            return {
                select_province: null,
                countrys: {{ @$countrys->toJson() }},
                init() {
                    const root = this;
                    root.$nextTick(() => {
                        $("#mavung").mask("+000", {
                            translation: {
                                '0': {
                                    pattern: /[0-9]/
                                }
                            }
                        });
                        $("body").on("change", "#id_country", function() {
                            root.select_province = $(this).val();
                            const mavung = $(this).find('option:selected').data('mavung') ?? '';
                            $("#mavung").val(mavung);
                        });
                        $("body").on("change", "#id_sale", async function() {
                            const id_sale = $(this).val();
                            await root.getCTVBySale(id_sale);
                        });
                        @if (request()->userLogin()->hasAnyRole([SALE]))
                            root.getCTVBySale({{ request()->userLogin()->id }});
                        @endif
                        @if (request()->userLogin()->hasAnyRole([CTV]))
                            root.getKhachHangByCTV({{ request()->userLogin()->id_sale }},
                                {{ request()->userLogin()->id }});
                        @endif
                        $("body").on("change", "#id_ctv", async function() {
                            const id_ctv = $(this).val();
                            const id_sale = $("#id_sale").val();
                            await root.getKhachHangByCTV(id_sale, id_ctv);
                        });
                    });
                },
                async getKhachHangByCTV(id_sale, id_ctv) {
                    const result = await fetch(
                        "{{ url('api', ['method' => 'get-khachhang-by-ctv']) }}", {
                            method: "POST",
                            headers: {
                                "Content-Type": "application/json",
                            },
                            body: JSON.stringify({
                                id_sale: id_sale,
                                id_ctv: id_ctv
                            })
                        });
                    const response = await result.json();
                    if (response.status === 'success') {
                        Alpine.store('globalFunc').updateSelect2("#id_khachhang", response.data,
                            'Khách hàng phụ trách');
                    } else {
                        Alpine.store('globalFunc').updateSelect2("#id_khachhang", [],
                            'Khách hàng phụ trách');
                    }
                },
                async getCTVBySale(id_sale) {
                    const result = await fetch(
                        "{{ url('api', ['method' => 'get-ctv-by-sale']) }}", {
                            method: "POST",
                            headers: {
                                "Content-Type": "application/json",
                            },
                            body: JSON.stringify({
                                id_sale: id_sale
                            })
                        });
                    const response = await result.json();
                    if (response.status === 'success') {
                        Alpine.store('globalFunc').updateSelect2("#id_ctv", response.data,
                            'Cộng tác viên phụ trách');
                    } else {
                        Alpine.store('globalFunc').updateSelect2("#id_ctv", [],
                            'Cộng tác viên phụ trách');
                    }
                },
                async onSubmit() {
                    this.$el.submit();
                }
            };
        }
    </script>
@endpush
