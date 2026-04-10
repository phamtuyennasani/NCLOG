@extends('layout')
@section('content')
    <div class="wrap-main-page">
        <form action="{{ url('photo', ['type' => $type], ['act' => 'save-list']) }}" method="post"
            enctype="multipart/form-data">
            <div class="header-page-dulieu xxl:p-vw-[10] flex items-center justify-between p-[10px] pt-0">
                <p class="xxl:!text-vw-[20] mb-0 !text-[20px] !font-bold capitalize !leading-normal">
                    Cấu hình chung - {{ $config['title_main'] }}</p>
            </div>
            <div class="main-table xxl:p-vw-[15] xxl:rounded-vw-[10] rounded-[10px] bg-white p-[15px]">
                <div class="xxl:mb-vw-[15] mb-[15px]">
                    <input type="hidden" name="type" value="{{ $type }}">
                    <input type="hidden" name="id" value="{{ @$photo->id ?? '' }}">
                    <input type="hidden" name="data[numb]" value="{{ @$photo->numb ?? 1 }}">
                    <div class="grid grid-cols-1 gap-[1rem]">
                        <div>
                            <p class="text-[0.8vw]"><strong>Cập nhật hình ảnh:</strong></p>
                            <label class="upload-file-label mb-1" for="file">
                                <div class="upload-file-image mb-3 rounded">
                                    @include('component.image', [
                                        'class' => '',
                                        'w' => $config['width'],
                                        'h' => $config['height'],
                                        'z' => 2,
                                        'is_watermarks' => false,
                                        'destination' => 'photo',
                                        'image' => @$photo->photo ?? '',
                                        'alt' => @$photo->namevi ?? '',
                                    ])
                                </div>
                                <div class="custom-file my-custom-file">
                                    <input type="file" class="custom-file-input form-control" name="file"
                                        id="file" lang="vi">
                                </div>
                            </label>
                            <span class="d-block xxl:text-vw-[12] text-[12px] text-red-500">Upload Logo kích thước tiêu
                                chuẩn
                                {{ $config['width'] }}x{{ $config['height'] }} pixcels
                                (.jpg|.gif|.png|.jpeg|.gif|.webp)</span>
                        </div>

                        @if ($config['name'])
                            <div>
                                <label for="namevi"
                                    class="xxl:mb-vw-[3] xxl:text-vw-[15] mb-[3px] block text-[15px] font-medium text-gray-900">Tiêu
                                    đề<span class="xxl:text-vw-[14] inline-block text-[14px] !text-red-400">*</span></label>
                                @component('component.input', [
                                    'field' => 'namevi',
                                    'name' => 'data[namevi]',
                                    'field_type' => 'text',
                                    'required' => true,
                                    'value' => @$photo->namevi,
                                    'placeholder' => 'Tiêu đề',
                                ])
                                @endcomponent
                            </div>
                        @endif
                        @if ($config['link'])
                            <div>
                                <label for="link"
                                    class="xxl:mb-vw-[3] xxl:text-vw-[15] mb-[3px] block text-[15px] font-medium text-gray-900">Link</label>
                                @component('component.input', [
                                    'field' => 'link',
                                    'name' => 'data[link]',
                                    'field_type' => 'text',
                                    'required' => false,
                                    'value' => @$photo->link ?? '',
                                    'placeholder' => 'Link',
                                ])
                                @endcomponent
                            </div>
                        @endif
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
