@extends('layout')
@section('content')
    <div class="wrap-main-page" x-data="Setting">
        <form action="{{ url('company', [], ['act' => 'save']) }}" method="post" enctype="multipart/form-data">
            <div class="header-page-dulieu xxl:p-vw-[10] flex items-center justify-between p-[10px] pt-0">
                <p class="xxl:!text-vw-[20] mb-0 !text-[20px] !font-bold capitalize !leading-normal">Cấu hình chung</p>
            </div>
            <div class="main-table xxl:p-vw-[15] xxl:rounded-vw-[10] rounded-[10px] bg-white p-[15px]">
                <div class="xxl:mb-vw-[15] mb-[15px]">
                    <div class="box-from-data">
                        @if (!empty($item))
                            <input type="hidden" name="id" value="{{ $item->id }}">
                        @endif
                        <div class="upload-file mb-[2rem]">
                            <p class="text-[0.8vw]"><strong>Logo:</strong></p>
                            <label class="upload-file-label mb-1" for="file">
                                <div class="upload-file-image mb-3 rounded">
                                    @include('component.image', [
                                        'class' => '',
                                        'w' => 200,
                                        'h' => 98,
                                        'z' => 1,
                                        'is_watermarks' => false,
                                        'destination' => 'photo',
                                        'image' => @$item->photo ?? '',
                                        'alt' => @$item->namevi ?? '',
                                    ])
                                </div>
                                <div class="custom-file my-custom-file">
                                    <input type="file" class="custom-file-input form-control" name="file"
                                        id="file" lang="vi">
                                </div>
                            </label>
                            <span class="d-block xxl:text-vw-[12] text-[12px] text-red-500">Upload Logo kích thước tiêu
                                chuẩn 200x98 pixcels
                                (.jpg|.gif|.png|.jpeg|.gif|.webp)</span>
                        </div>

                        <div class="grid grid-cols-3 gap-[1rem]">
                            <div>
                                <label for="namevi"
                                    class="xxl:mb-vw-[3] xxl:text-vw-[15] mb-[3px] block text-[15px] font-medium text-gray-900">Tên
                                    công ty <span
                                        class="xxl:text-vw-[14] inline-block text-[14px] !text-red-400">*</span></label>
                                @component('component.input', [
                                    'field' => 'namevi',
                                    'name' => 'data[namevi]',
                                    'field_type' => 'text',
                                    'required' => true,
                                    'value' => @$item->namevi ?? '',
                                    'placeholder' => 'Tên công ty',
                                ])
                                @endcomponent
                            </div>
                            <div>
                                <label for="masothue"
                                    class="xxl:mb-vw-[3] xxl:text-vw-[15] mb-[3px] block text-[15px] font-medium text-gray-900">Mã
                                    số thuế <span
                                        class="xxl:text-vw-[14] inline-block text-[14px] !text-red-400">*</span></label>
                                @component('component.input', [
                                    'field' => 'masothue',
                                    'name' => 'data[options][masothue]',
                                    'field_type' => 'text',
                                    'required' => true,
                                    'value' => @$item->options['masothue'] ?? '',
                                    'placeholder' => 'Mã số thuế',
                                ])
                                @endcomponent
                            </div>
                            <div>
                                <label for="tenlienhe"
                                    class="xxl:mb-vw-[3] xxl:text-vw-[15] mb-[3px] block text-[15px] font-medium text-gray-900">Tên
                                    liên hệ <span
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
                            <div>
                                <label for="sodienthoai"
                                    class="xxl:mb-vw-[3] xxl:text-vw-[15] mb-[3px] block text-[15px] font-medium text-gray-900">Số
                                    điện thoại <span
                                        class="xxl:text-vw-[14] inline-block text-[14px] !text-red-400">*</span></label>
                                @component('component.input', [
                                    'field' => 'sodienthoai',
                                    'name' => 'data[options][sodienthoai]',
                                    'field_type' => 'text',
                                    'required' => true,
                                    'value' => @$item->options['sodienthoai'] ?? '',
                                    'placeholder' => 'Số điện thoại',
                                ])
                                @endcomponent
                            </div>
                            <div>
                                <label for="email"
                                    class="xxl:mb-vw-[3] xxl:text-vw-[15] mb-[3px] block text-[15px] font-medium text-gray-900">Email
                                    <span class="xxl:text-vw-[14] inline-block text-[14px] !text-red-400">*</span></label>
                                @component('component.input', [
                                    'field' => 'email',
                                    'name' => 'data[options][email]',
                                    'field_type' => 'text',
                                    'required' => true,
                                    'value' => @$item->options['email'] ?? '',
                                    'placeholder' => 'Email',
                                ])
                                @endcomponent
                            </div>
                            <div>
                                <label for="website"
                                    class="xxl:mb-vw-[3] xxl:text-vw-[15] mb-[3px] block text-[15px] font-medium text-gray-900">Website</label>
                                @component('component.input', [
                                    'field' => 'website',
                                    'name' => 'data[options][website]',
                                    'field_type' => 'text',
                                    'required' => false,
                                    'value' => @$item->options['website'] ?? '',
                                    'placeholder' => 'Website',
                                ])
                                @endcomponent
                            </div>
                            <div>
                                <label for="id_province"
                                    class="xxl:mb-vw-[3] xxl:text-vw-[15] mb-[3px] block text-[15px] font-medium text-gray-900">Tỉnh
                                    / thành</label>
                                <div class="eml-select2">
                                    <select id="id_province" x-init="$nextTick(() => $store.globalFunc.initSelect2($el))"
                                        class="select-select2 block w-full rounded-lg !border !border-gray-300 !bg-gray-50 !p-2.5 !text-sm !text-gray-900 focus:!border-blue-500 focus:!ring-blue-500"
                                        name="data[options][id_province]">
                                        <option value="0">Chọn tỉnh/thành</option>
                                        <template x-for="(item, index) in provinces" :key="index">
                                            <option :value="item.id"
                                                :selected="item.id == {{ @$item->options['id_province'] ?? 0 }}"
                                                x-text="item.namevi"></option>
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
                                        name="data[options][id_ward]">
                                        <option value="0">Chọn phường/xã</option>
                                        <template x-for="(item, index) in wards" :key="index">
                                            <option :value="item.id"
                                                :selected="item.id == {{ @$item->options['id_ward'] ?? 0 }}"
                                                x-text="item.namevi"></option>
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
                                    'name' => 'data[options][diachi]',
                                    'field_type' => 'text',
                                    'required' => true,
                                    'value' => @$item->options['diachi'] ?? '',
                                    'placeholder' => 'Địa chỉ',
                                ])
                                @endcomponent
                            </div>
                            <div>
                                <label for="copyright"
                                    class="xxl:mb-vw-[3] xxl:text-vw-[15] mb-[3px] block text-[15px] font-medium text-gray-900">DIM
                                    mặc định</label>
                                @component('component.input', [
                                    'field' => 'dim',
                                    'name' => 'data[options][dim]',
                                    'field_type' => 'number',
                                    'required' => false,
                                    'value' => @$item->options['dim'] ?? 0,
                                    'placeholder' => 'Cập nhật DIM',
                                ])
                                @endcomponent
                            </div>
                            <div>
                                <label for="copyright"
                                    class="xxl:mb-vw-[3] xxl:text-vw-[15] mb-[3px] block text-[15px] font-medium text-gray-900">DIM
                                    xuất kho mặc định </label>
                                @component('component.input', [
                                    'field' => 'dim_xuatkho',
                                    'name' => 'data[options][dim_xuatkho]',
                                    'field_type' => 'number',
                                    'required' => false,
                                    'value' => @$item->options['dim_xuatkho'] ?? 0,
                                    'placeholder' => 'Cập nhật DIM xuất kho',
                                ])
                                @endcomponent
                            </div>
                            <div>
                                <label for="copyright"
                                    class="xxl:mb-vw-[3] xxl:text-vw-[15] mb-[3px] block text-[15px] font-medium text-gray-900">Hạn
                                    thanh toán công nợ</label>
                                @component('component.input', [
                                    'field' => 'hanthanhtoan',
                                    'name' => 'data[options][hanthanhtoan]',
                                    'field_type' => 'number',
                                    'required' => false,
                                    'value' => @$item->options['hanthanhtoan'] ?? '',
                                    'placeholder' => 'Cập nhật hạn thanh toán công nợ',
                                ])
                                @endcomponent
                            </div>
                            <div class="col-span-1">
                                <label for="tygia_macdinh"
                                    class="xxl:mb-vw-[3] xxl:text-vw-[15] mb-[3px] block text-[15px] font-medium text-gray-900">Tỷ
                                    giá US/VND mặc định</label>
                                @component('component.input', [
                                    'field' => 'tygia_macdinh',
                                    'name' => 'data[options][tygia_macdinh]',
                                    'field_type' => 'number',
                                    'required' => false,
                                    'value' => @$item->options['tygia_macdinh'] ?? '',
                                    'placeholder' => 'Tỷ giá US/VND mặc định',
                                ])
                                @endcomponent
                            </div>
                            <div class="col-span-2">
                                <label for="copyright"
                                    class="xxl:mb-vw-[3] xxl:text-vw-[15] mb-[3px] block text-[15px] font-medium text-gray-900">Cập
                                    nhật copyright</label>
                                @component('component.input', [
                                    'field' => 'copyright',
                                    'name' => 'data[options][copyright]',
                                    'field_type' => 'text',
                                    'required' => false,
                                    'value' => @$item->options['copyright'] ?? '',
                                    'placeholder' => 'Cập nhật copyright',
                                ])
                                @endcomponent
                            </div>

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
        function Setting() {
            return {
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
            };
        };
    </script>
@endpush
