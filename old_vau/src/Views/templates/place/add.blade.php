@extends('layout')
@section('content')
    <div class="wrap-main-page">
        <form action="{{ url('place', ['type' => $type, 'method' => 'save']) }}" method="post" enctype="multipart/form-data">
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
                        @endif
                        <div class="space-y-[1rem]">
                            @if (@$config['images'])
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
                                                'destination' => 'news',
                                                'image' => @$item->photo ?? '',
                                                'alt' => @$item->name ?? '',
                                            ])
                                        </div>
                                        <div class="custom-file my-custom-file">
                                            <input type="file" class="custom-file-input form-control" name="file"
                                                id="file" lang="vi">
                                        </div>
                                    </label>
                                    <span class="d-block xxl:text-vw-[12] text-[12px] text-red-500">Upload Ảnh đại diện kích
                                        thước
                                        tiêu chuẩn 100x100 pixcels (.jpg|.gif|.png|.jpeg|.gif|.webp)</span>
                                </div>
                            @endif
                            <div>
                                <label for="namevi"
                                    class="xxl:mb-vw-[3] xxl:text-vw-[15] mb-[3px] block text-[15px] font-medium text-gray-900">Tiêu
                                    đề <span
                                        class="xxl:text-vw-[14] inline-block text-[14px] !text-red-400">*</span></label>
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
                            @if (@$config['id_province'])
                                <div>
                                    <label for="id_province"
                                        class="xxl:mb-vw-[3] xxl:text-vw-[15] mb-[3px] block text-[15px] font-medium text-gray-900">Tỉnh/Thành
                                        phố </label>
                                    <div class="eml-select2 relative">
                                        @component('component.select2', [
                                            'field' => 'id_province',
                                            'name' => 'data[parent_code]',
                                            'required' => true,
                                            'selected' => @$item->parent_code ?? '',
                                            'options' => \NINACORE\Models\ProvinceModel::orderBy('namevi', 'asc')->get()->pluck('namevi', 'id')->toArray(),
                                            'placeholder' => 'Chọn Tỉnh/Thành phố',
                                        ])
                                        @endcomponent
                                    </div>
                                </div>
                            @endif
                            @if (!empty($config['options2']))
                                @foreach ($config['options2'] as $key => $value)
                                    <div>
                                        <label for="{{ $key }}"
                                            class="xxl:mb-vw-[3] xxl:text-vw-[15] mb-[3px] block text-[15px] font-medium text-gray-900">{{ $value['title'] }}
                                            @if (!empty($value['required']))
                                                <span
                                                    class="xxl:text-vw-[14] inline-block text-[14px] !text-red-400">*</span>
                                            @endif
                                        </label>
                                        @component('component.input', [
                                            'field' => $key,
                                            'name' => 'data[options2][' . $key . ']',
                                            'field_type' => $value['type'] ?? 'text',
                                            'required' => $value['required'] ?? false,
                                            'value' => @$item->options2[$key] ?? '',
                                            'placeholder' => $value['title'],
                                        ])
                                        @endcomponent
                                    </div>
                                @endforeach
                            @endif
                        </div>
                    </div>
                </div>
                <div class="group-button-action xxl:gap-x-vw-[10] flex items-center justify-end gap-x-[10px]">
                    <input name="csrf_token" type="hidden" value="{{ csrf_token() }}">
                    <button
                        class="btn xxl:!rounded-vw-[8] xxl:gap-x-vw-[2] !bg-main-1 hover:!bg-update active:!bg-update !flex items-center justify-center gap-x-[2px] !rounded-[8px] capitalize text-white"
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
                    <a class="btn xxl:!rounded-vw-[8] xxl:gap-x-vw-[5] !bg-alert/90 hover:!bg-alert active:!bg-alert !flex items-center justify-center gap-x-[5px] !rounded-[8px] capitalize text-white"
                        href="{{ url('place', ['type' => $type, 'method' => '']) }}">
                        <span class="xxl:w-vw-[24] inline-block w-[24px]">
                            <svg xmlns="http://www.w3.org/2000/svg" width="100%" height="100%" preserveAspectRatio="none"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round"
                                class="icon icon-tabler icons-tabler-outline icon-tabler-logout-2">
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
