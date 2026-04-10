@extends('layout')
@section('content')
    <div class="wrap-main-page" x-data="NhanSu">
        <form action="{{ url('user.info.submit') }}" method="post" enctype="multipart/form-data" @submit.prevent="onSubmit();">
            <div class="main-table xxl:p-vw-[15] xxl:rounded-vw-[10] rounded-[10px] bg-white p-[15px]">
                <div class="title-dulieu xxl:mb-vw-[20] mb-[20px] flex items-center justify-between">
                    <p class="xxl:text-vw-[18] mb-0 text-[18px] font-semibold capitalize">Cập nhật thông tin cá nhân
                    </p>
                </div>
                <div class="xxl:mb-vw-[15] mb-[15px]">
                    <div class="box-from-data">
                        <input type="hidden" name="csrf_token" value="{{ csrf_token() }}">
                        @if (!empty($item))
                            <input type="hidden" name="id" value="{{ $item->id }}">
                        @endif
                        <div class="upload-file mb-[1rem]">
                            <p class="text-[0.8vw]"><strong>Ảnh đại diện:</strong></p>
                            <label class="upload-file-label mb-1" for="file">
                                <div class="upload-file-image mb-3 rounded">
                                    @include('component.image', [
                                        'class' => '',
                                        'w' => 100,
                                        'h' => 100,
                                        'z' => 2,
                                        'is_watermarks' => false,
                                        'destination' => 'user',
                                        'image' => @$item->avatar ?? '',
                                        'alt' => @$item->fullname ?? '',
                                    ])
                                </div>
                                <div class="custom-file my-custom-file">
                                    <input type="file" class="custom-file-input form-control" name="file"
                                        id="file" lang="vi">
                                </div>
                            </label>
                            <span class="d-block xxl:text-vw-[12] text-[12px] text-red-500">Upload Ảnh đại diện kích thước
                                tiêu chuẩn 100x100 pixcels (.jpg|.gif|.png|.jpeg|.gif|.webp)</span>
                        </div>
                        <div class="grid grid-cols-3 gap-[1rem]">
                            <div class="col-span-full">
                                <label for="fullname"
                                    class="xxl:mb-vw-[3] xxl:text-vw-[15] mb-[3px] block text-[15px] font-medium text-gray-900">
                                    {{ request()->userLogin()->hasRole(CTV)? 'Tên công ty': 'Họ và tên' }}<span
                                        class="xxl:text-vw-[14] inline-block text-[14px] !text-red-400">*</span></label>
                                @component('component.input', [
                                    'field' => 'fullname',
                                    'name' => 'data[fullname]',
                                    'field_type' => 'text',
                                    'required' => true,
                                    'value' => @$item->fullname ?? '',
                                    'placeholder' => 'Họ và tên',
                                ])
                                @endcomponent
                            </div>
                            @if (request()->userLogin()->hasAnyRole([CTV]))
                                <div class="">
                                    <label for="tenlienhe"
                                        class="xxl:mb-vw-[3] xxl:text-vw-[15] mb-[3px] block text-[15px] font-medium text-gray-900">Tên
                                        liên hệ<span
                                            class="xxl:text-vw-[14] inline-block text-[14px] !text-red-400">*</span></label>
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
                            @endif
                            <div>
                                <label for="email"
                                    class="xxl:mb-vw-[3] xxl:text-vw-[15] mb-[3px] block text-[15px] font-medium text-gray-900">Email<span
                                        class="xxl:text-vw-[14] inline-block text-[14px] !text-red-400">*</span></label>
                                @component('component.input', [
                                    'field' => 'email',
                                    'name' => 'data[email]',
                                    'field_type' => 'email',
                                    'required' => true,
                                    'readonly' => !empty($item) ? true : false,
                                    'value' => @$item->email ?? '',
                                    'placeholder' => 'Email',
                                    'attributes' => [
                                        'class' => '!bg-gray-200',
                                    ],
                                ])
                                @endcomponent
                            </div>
                            @if (request()->userLogin()->hasAnyRole([CTV, SALE, KETOAN, OPS, CS, MANAGER]))
                                <div>
                                    <label for="code"
                                        class="xxl:mb-vw-[3] xxl:text-vw-[15] mb-[3px] block text-[15px] font-medium text-gray-900">{{ request()->userLogin()->hasRole(CTV)? 'Mã khách hàng': 'Mã nhân viên' }}</label>
                                    @component('component.input', [
                                        'field' => 'code',
                                        'name' => 'data[code]',
                                        'field_type' => 'text',
                                        'readonly' => true,
                                        'required' => false,
                                        'value' => @$item->code ?? '',
                                        'placeholder' => request()->userLogin()->hasRole(CTV)
                                            ? 'Mã khách hàng'
                                            : 'Mã nhân viên',
                                        'attributes' => [
                                            'x-model' => 'code',
                                        ],
                                    ])
                                    @endcomponent
                                </div>
                            @endif
                            <div>
                                <label for="phone"
                                    class="xxl:mb-vw-[3] xxl:text-vw-[15] mb-[3px] block text-[15px] font-medium text-gray-900">Số
                                    điện thoại<span
                                        class="xxl:text-vw-[14] inline-block text-[14px] !text-red-400">*</span></label>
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
                        @if (request()->userLogin()->hasRole(CTV))
                            <hr>
                            <div class="grid grid-cols-3 gap-[1rem]">
                                <div>
                                    <label for="id_province"
                                        class="xxl:mb-vw-[3] xxl:text-vw-[15] mb-[3px] block text-[15px] font-medium text-gray-900">Tỉnh
                                        / thành phố</label>
                                    <div class="eml-select2">
                                        <select id="id_province" x-init="$nextTick(() => $store.globalFunc.initSelect2($el))"
                                            class="select-select2 block w-full rounded-lg !border !border-gray-300 !bg-gray-50 !p-2.5 !text-sm !text-gray-900 focus:!border-blue-500 focus:!ring-blue-500"
                                            name="data[id_province]">
                                            <option value="0">Chọn tỉnh/thành phố</option>
                                            <template x-for="(item, index) in provinces" :key="index">
                                                <option :value="item.id"
                                                    :selected="item.id == {{ @$item->id_province ?? 0 }}"
                                                    x-text="item.namevi">
                                                </option>
                                            </template>
                                        </select>
                                    </div>
                                </div>
                                <div>
                                    <label for="id_ward"
                                        class="xxl:mb-vw-[3] xxl:text-vw-[15] mb-[3px] block text-[15px] font-medium text-gray-900">Phường
                                        / xã</label>
                                    <div class="eml-select2">
                                        <select id="id_ward" x-init="$nextTick(() => $store.globalFunc.initSelect2($el))"
                                            class="select-select2 block w-full rounded-lg !border !border-gray-300 !bg-gray-50 !p-2.5 !text-sm !text-gray-900 focus:!border-blue-500 focus:!ring-blue-500"
                                            name="data[id_ward]">
                                            <option value="0">Chọn phường/xã</option>
                                            <template x-for="(item, index) in wards" :key="index">
                                                <option :value="item.id"
                                                    :selected="item.id == {{ @$item->id_ward ?? 0 }}" x-text="item.namevi">
                                                </option>
                                            </template>
                                        </select>
                                    </div>
                                </div>
                                <div>
                                    <label for="diachi"
                                        class="xxl:mb-vw-[3] xxl:text-vw-[15] mb-[3px] block text-[15px] font-medium text-gray-900">Địa
                                        chỉ <span
                                            class="xxl:text-vw-[14] inline-block text-[14px] !text-red-400">*</span></label>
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
                            </div>
                        @endif
                        <hr>
                        <div class="grid grid-cols-2 gap-[1rem]">
                            <div>
                                <label for="password"
                                    class="xxl:mb-vw-[3] xxl:text-vw-[15] mb-[3px] block text-[15px] font-medium text-gray-900">Mật
                                    khẩu<span
                                        class="xxl:text-vw-[14] inline-block text-[14px] !text-red-400">{{ empty($item) ? '*' : '' }}</span></label>
                                @component('component.input', [
                                    'field' => 'password',
                                    'name' => 'password',
                                    'field_type' => 'password',
                                    'required' => empty($item) ? true : false,
                                    'value' => '',
                                    'placeholder' => 'Mật khẩu',
                                ])
                                @endcomponent
                            </div>
                            <div>
                                <label for="re-password"
                                    class="xxl:mb-vw-[3] xxl:text-vw-[15] mb-[3px] block text-[15px] font-medium text-gray-900">Nhập
                                    lại mật khẩu<span
                                        class="xxl:text-vw-[14] inline-block text-[14px] !text-red-400">{{ empty($item) ? '*' : '' }}</span></label>
                                @component('component.input', [
                                    'field' => 're-password',
                                    'name' => 're-password',
                                    'field_type' => 'password',
                                    'required' => empty($item) ? true : false,
                                    'value' => '',
                                    'placeholder' => 'Nhập lại mật khẩu',
                                ])
                                @endcomponent
                            </div>
                        </div>
                        <div>
                            <p class="xxl:!mt-vw-[5] xxl:text-vw-[14] !mt-[5px] mb-0 text-[14px] italic text-gray-500">
                                *
                                Nếu không muốn thay đổi mật khẩu thì để trống hai trường trên.</p>
                        </div>
                    </div>
                </div>
                <div class="group-button-action xxl:gap-x-vw-[10] flex items-center justify-end gap-x-[10px]">
                    <input name="csrf_token" type="hidden" value="{{ csrf_token() }}">
                    <button
                        class="btn xxl:!rounded-vw-[8] xxl:gap-x-vw-[2] !flex items-center justify-center gap-x-[2px] !rounded-[8px] !bg-green-600 capitalize text-white hover:!bg-green-700 active:!bg-green-700"
                        type="submit">
                        <span class="xxl:w-vw-[24] inline-block w-[24px]">
                            <svg xmlns="http://www.w3.org/2000/svg" width="100%" height="100%" preserveAspectRatio="none"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round"
                                class="icon icon-tabler icons-tabler-outline icon-tabler-device-floppy">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <path d="M6 4h10l4 4v10a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-12a2 2 0 0 1 2 -2" />
                                <path d="M12 14m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0" />
                                <path d="M14 4l0 4l-6 0l0 -4" />
                            </svg>
                        </span>
                        Lưu nội dung
                    </button>
                </div>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script>
        function NhanSu() {
            return {
                code: `{{ $item->code ?? '' }}`,
                addNew: {{ empty($item) ? 'true' : 'false' }},
                active: {{ @$item?->active ?: 'false' }},
                select_province: null,
                provinces: {!! json_encode(
                    \NINACORE\Models\ProvinceModel::select('id', 'namevi')->orderBy('numb', 'asc')->get()->toArray(),
                ) !!},
                wards: {!! json_encode(
                    \NINACORE\Models\WardModel::select('id', 'parent_code', 'namevi')->orderBy('numb', 'asc')->get()->toArray(),
                ) !!},
                init() {
                    const root = this;
                    root.$nextTick(() => {
                        $("body").on("change", "#id_province", function() {
                            root.select_province = $(this).val();
                            const filterWard = root.wards.filter(v => v.parent_code.toString() == root
                                .select_province);
                            Alpine.store('globalFunc').updateSelect2("#id_ward", filterWard,
                                'Chọn phường/xã');
                        });
                    });
                },

                async onSubmit() {
                    this.$el.submit();
                }
            };
        }
    </script>
@endpush
