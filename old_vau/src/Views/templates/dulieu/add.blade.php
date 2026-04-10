@extends('layout')
@section('content')
    <div class="wrap-main-page">
        <form action="{{ url('dulieu', ['type' => $type, 'method' => 'save']) }}" method="post" enctype="multipart/form-data">
            <div class="header-page-dulieu xxl:p-vw-[10] flex items-center justify-between p-[10px] pt-0">
                <p class="xxl:!text-vw-[20] mb-0 !text-[20px] !font-bold capitalize !leading-normal">Dữ liệu /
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
                        <input type="hidden" name="data[type]" value="{{ $type }}">
                        @if (!empty($item))
                            <input type="hidden" name="id" value="{{ $item->id }}">
                            <input type="hidden" name="data[numb]" value="{{ $item->numb }}">
                        @endif

                        <div class="space-y-[1rem]">
                            @if (!empty($config['images']))
                                @foreach ($config['images'] as $k => $v)
                                    @if (!empty($item))
                                        <div>
                                            <p class="xxl:!mb-vw-[3] xxl:text-vw-[15] !mb-[3px] block text-[15px] font-medium text-gray-900">
                                                {{ $v['title'] }}:
                                            </p>
                                            @include('component.image', [
                                                'class' => 'max-w-[300px]',
                                                'w' => $item->img->{$k}->width,
                                                'h' => $item->img->{$k}->height,
                                                'z' => 1,
                                                'is_watermarks' => false,
                                                'destination' => 'news',
                                                'image' => $item->{$k} ?? '',
                                                'alt' => $item->name ?? '',
                                            ])
                                        </div>
                                    @endif
                                    <div>
                                        <label for="file-{{ $k }}" class="xxl:!mb-vw-[3] xxl:text-vw-[15] !mb-[3px] block text-[15px] font-medium text-gray-900">Chọn
                                            {{ $v['title'] }}:
                                        </label>
                                        <div>
                                            @include('component.inputfile', [
                                                'field' => 'file-' . $k,
                                                'name' => 'file-' . $k,
                                                'value' => !empty($item) ? $item->{$k} : '',
                                                'placeholder' => $v['title'],
                                            ])
                                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-300" id="file-text-{{ $k }}">
                                                Định dạng: {{ config('type.type_img') }} - Width:{{ $v['width'] }}px |
                                                Height:{{ $v['height'] }}px</p>
                                        </div>
                                    </div>
                                @endforeach
                            @endif
                            <div>
                                <label for="namevi" class="xxl:mb-vw-[3] xxl:text-vw-[15] mb-[3px] block text-[15px] font-medium text-gray-900">Tiêu
                                    đề <span class="xxl:text-vw-[14] inline-block text-[14px] !text-red-400">*</span></label>
                                @component('component.input', [
                                    'field' => 'namevi',
                                    'name' => 'data[namevi]',
                                    'field_type' => 'text',
                                    'required' => true,
                                    'value' => @$item->namevi ?? '',
                                    'placeholder' => 'Tiêu đề',
                                ])
                                @endcomponent
                            </div>
                            @if (!empty($config['content']))
                                <div>
                                    <label for="namevi" class="xxl:mb-vw-[3] xxl:text-vw-[15] mb-[3px] block text-[15px] font-medium text-gray-900">Nội
                                        dung </label>
                                    <div>
                                        <textarea name="data[contentvi]" id="content_cke" class="form-control-ckeditor w-full rounded border border-gray-300 p-2.5 text-sm text-gray-900 focus:border-blue-500 focus:ring-blue-500" rows="10">{{ @$item->contentvi }}</textarea>
                                    </div>
                                </div>
                            @endif
                            @if (!empty($config['id_country']))
                                <div class="">
                                    <label for="id_country" class="xxl:mb-vw-[3] xxl:text-vw-[15] mb-[3px] block text-[15px] font-medium text-gray-900">Quốc
                                        gia </label>
                                    <div class="eml-select2-mul">
                                        @include('component.select2mul', [
                                            'field' => 'id_country',
                                            'name' => 'data[id_country][]',
                                            'options' => \NINACORE\Models\NewsModel::where('type', 'country')->orderBy('namevi', 'asc')->get()->pluck('namevi', 'id')->toArray(),
                                            'selected' => @$item->id_country ?? [],
                                            'placeholder' => 'Chọn quốc gia',
                                            'required' => false,
                                        ])
                                    </div>
                                </div>
                            @endif
                            @if (!empty($config['id_dichvu']))
                                <div class="">
                                    <label for="id_dichvu" class="xxl:mb-vw-[3] xxl:text-vw-[15] mb-[3px] block text-[15px] font-medium text-gray-900">Dịch
                                        vụ: </label>
                                    <div class="eml-select2-mul">
                                        @include('component.select2mul', [
                                            'field' => 'id_dichvu',
                                            'name' => 'data[id_dichvu][]',
                                            'options' => \NINACORE\Models\NewsModel::where('type', 'dich-vu')->orderBy('namevi', 'asc')->get()->pluck('namevi', 'id')->toArray(),
                                            'selected' => @$item->id_dichvu ?? [],
                                            'placeholder' => 'Chọn dịch vụ',
                                            'required' => false,
                                        ])
                                    </div>
                                </div>
                            @endif
                            @if (!empty($config['options2']))
                                @foreach ($config['options2'] as $key => $value)
                                    <div>
                                        <label for="{{ $key }}" class="xxl:mb-vw-[3] xxl:text-vw-[15] mb-[3px] block text-[15px] font-medium text-gray-900">{{ $value['title'] }}
                                            @if (!empty($value['required']))
                                                <span class="xxl:text-vw-[14] inline-block text-[14px] !text-red-400">*:</span>
                                            @endif
                                        </label>
                                        <div class="relative">
                                            @if ($value['type-eml'] == 'text' || $value['type-eml'] == 'price')
                                                @include('component.input', [
                                                    'field' => $key,
                                                    'name' => 'data[options2][' . $key . ']',
                                                    'field_type' => $value['type'] ?? 'text',
                                                    'required' => $value['required'] ?? false,
                                                    'value' => @$item->options2[$key] ?? '',
                                                    'class_input' => $value['class'] ?? '',
                                                    'placeholder' => $value['title'],
                                                    'attributes' => [
                                                        'class' => $key == 'color' ? 'jscolor' : '',
                                                    ],
                                                ])
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            @endif
                            @if (!empty($config['vsvx']))
                                <div>
                                    <label for="file-vsvx" class="xxl:!mb-vw-[3] xxl:text-vw-[15] !mb-[3px] block text-[15px] font-medium text-gray-900">Chọn
                                        File Upload VSVX:
                                    </label>
                                    <div>
                                        @include('component.inputfile', [
                                            'field' => 'file-vsvx',
                                            'name' => 'file-vsvx',
                                            'value' => !empty($item) ? $item->file_vsvx : '',
                                            'placeholder' => 'Chọn file',
                                        ])
                                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-300" id="file-vsvx">
                                            Định dạng: *.xlsx (Excel 2003 - 2007)</p>
                                    </div>
                                </div>
                            @endif
                            @if ($type == 'thong-bao')
                                <div class="mt-3" x-data="{ checked: {{ @$item->noibo == 1 ? 'true' : 'false' }} }">
                                    <label for="check-active-noibo" class="xxl:gap-x-vw-[3] !mb-0 !flex cursor-pointer !items-center gap-x-[3px]">
                                        <input type="checkbox" name="noibo" id="check-active-noibo" x-bind:checked="checked" x-model="checked" class="hidden">
                                        <i class="xxl:w-vw-[16] xxl:h-vw-[16px] xxl:rounded-vw-[3] xxl:p-vw-[3] flex h-[16px] w-[16px] items-center justify-center rounded-[3px] bg-gray-200 p-[3px]">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="100%" height="100%" preserveAspectRatio="none" class="!block w-full stroke-gray-800" :class="(checked) ? '!block' : '!hidden'"
                                                viewBox="0 0 11 8" fill="none">
                                                <path d="M1 3.82998L3.83 6.65998L9.5 1" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                            </svg>
                                        </i>
                                        <span class="xxl:ml-vw-[4] xxl:text-vw-[14] ml-[4px] text-[14px] leading-normal">Dành
                                            cho nội bộ</span>
                                    </label>
                                </div>
                                <div class="mt-3" x-data="{ checked: {{ @$item->khachhang == 1 ? 'true' : 'false' }} }">
                                    <label for="check-active" class="xxl:gap-x-vw-[3] !mb-0 !flex cursor-pointer !items-center gap-x-[3px]">
                                        <input type="checkbox" name="khachhang" id="check-active" x-bind:checked="checked" x-model="checked" class="hidden">
                                        <i class="xxl:w-vw-[16] xxl:h-vw-[16px] xxl:rounded-vw-[3] xxl:p-vw-[3] flex h-[16px] w-[16px] items-center justify-center rounded-[3px] bg-gray-200 p-[3px]">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="100%" height="100%" preserveAspectRatio="none" class="!block w-full stroke-gray-800" :class="(checked) ? '!block' : '!hidden'"
                                                viewBox="0 0 11 8" fill="none">
                                                <path d="M1 3.82998L3.83 6.65998L9.5 1" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                            </svg>
                                        </i>
                                        <span class="xxl:ml-vw-[4] xxl:text-vw-[14] ml-[4px] text-[14px] leading-normal">Dành
                                            cho khách hàng</span>
                                    </label>
                                </div>
                            @endif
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
                        href="{{ url('dulieu', ['type' => $type, 'method' => '']) }}">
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
        @if (@$item?->vsvx?->count() > 0)
            <div class="main-table xxl:p-vw-[15] xxl:rounded-vw-[10] mt-[1rem] rounded-[10px] bg-white p-[15px]">
                <div class="title-dulieu xxl:mb-vw-[20] mb-[20px] flex items-center justify-between">
                    <p class="xxl:text-vw-[18] mb-0 text-[18px] font-semibold capitalize">Danh sách vùng sâu vùng xa
                    </p>
                </div>
                <div class="xxl:mb-vw-[15] mb-[15px]">
                    <table class="table-bordered table" x-data="VSVX()">
                        <thead>
                            <tr>
                                <th class="text-[1rem]">Tên Khu vực</th>
                                <th class="text-[1rem]">Mã PostCode</th>
                                <th class="w-[15rem] text-[1rem]">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach (@$item->vsvx()->select('id', 'name', 'code', 'id_dichvu')->get() as $k => $v)
                                <tr x-data='@json(['item' => $v])'>
                                    <td>
                                        <div>
                                            <input type="text" class="block w-full !rounded-lg !border !border-gray-300 bg-gray-50 !p-2.5 !text-sm !text-gray-900 focus:!border-blue-500 focus:!ring-blue-500"
                                                x-model="item.name">
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <input type="text" class="block w-full !rounded-lg !border !border-gray-300 bg-gray-50 !p-2.5 !text-sm !text-gray-900 focus:!border-blue-500 focus:!ring-blue-500"
                                                x-model="item.code">
                                        </div>
                                    </td>
                                    <td>
                                        <div class="flex items-center gap-x-[0.3rem]">
                                            <button type="button" @click="updateVSVX(item)" class="cus-btn btn-create !border-main-1 !bg-main-1 hover:!bg-update hover:!border-update">Cập
                                                nhật</button>
                                            <button type="button" @click="deleteVSVX(item)" class="cus-btn btn-create !border-alert/90 !bg-alert/90 hover:!bg-alert hover:!border-alert">Xóa</button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            @push('scripts')
                <script>
                    function VSVX() {
                        return {
                            async updateVSVX(item) {
                                if (item.name == '' || item.code == '') {
                                    alert('Vui lòng nhập đầy đủ thông tin');
                                    return false;
                                }
                                const data = await fetch("{{ url('api', ['method' => 'update-vsvx']) }}", {
                                    method: 'POST',
                                    headers: {
                                        'Content-Type': 'application/json',
                                    },
                                    body: JSON.stringify({
                                        id: item.id,
                                        namevi: item.name,
                                        code: item.code,
                                    })
                                });
                                const json = await data.json();
                                ToastifySuccess(json.message);
                            },
                            async deleteVSVX(item) {
                                const data = await fetch("{{ url('api', ['method' => 'delete-vsvx']) }}", {
                                    method: 'POST',
                                    headers: {
                                        'Content-Type': 'application/json',
                                    },
                                    body: JSON.stringify({
                                        id: item.id
                                    })
                                });
                                const json = await data.json();
                                ToastifySuccess(json.message);
                                window.location.reload();
                            }
                        }
                    }
                </script>
            @endpush
        @endif
    </div>
@endsection
