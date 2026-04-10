@extends('layout')
@section('content')
    <div class="wrap-main-page" x-data="NhanSu">
        <form action="{{ url('nhansu', ['type' => $type, 'method' => 'save']) }}" method="post" enctype="multipart/form-data"
            @submit.prevent="onSubmit();">
            <div class="header-page-dulieu xxl:p-vw-[10] flex items-center justify-between p-[10px] pt-0">
                <p class="xxl:!text-vw-[20] mb-0 !text-[20px] !font-bold capitalize !leading-normal">Nhân sự /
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
                        <input type="hidden" name="csrf_token" value="{{ csrf_token() }}">
                        <input type="hidden" name="type" value="{{ $type }}">
                        @if (!empty($item))
                            <input type="hidden" name="id" value="{{ $item->id }}">
                            <input type="hidden" name="data[uuid]" value="{{ $item->uuid }}">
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
                            <div class="col-span-2">
                                <label for="username"
                                    class="xxl:mb-vw-[3] xxl:text-vw-[15] mb-[3px] block text-[15px] font-medium text-gray-900">Username<span
                                        class="xxl:text-vw-[14] inline-block text-[14px] !text-red-400">*</span></label>
                                @component('component.input', [
                                    'field' => 'username',
                                    'name' => 'data[username]',
                                    'field_type' => 'text',
                                    'required' => true,
                                    'readonly' => !empty($item) ? true : false,
                                    'value' => @$item->username ?? '',
                                    'placeholder' => 'Username',
                                ])
                                @endcomponent
                            </div>
                            <div>
                                <label for="code"
                                    class="xxl:mb-vw-[3] xxl:text-vw-[15] mb-[3px] block text-[15px] font-medium text-gray-900">Mã
                                    nhân viên <span
                                        class="xxl:text-vw-[12] text-[12px] font-normal italic text-gray-500">(Mã sẽ
                                        được tự động tạo khi để trống)</span></label>
                                @component('component.input', [
                                    'field' => 'code',
                                    'name' => 'data[code]',
                                    'field_type' => 'text',
                                    'readonly' => !empty($item) ? true : false,
                                    'required' => false,
                                    'value' => @$item->code ?? '',
                                    'placeholder' => 'Mã nhân viên',
                                    'attributes' => [
                                        'x-model' => 'code',
                                    ],
                                ])
                                @endcomponent
                            </div>
                            <div class="col-span-2">
                                <label for="fullname"
                                    class="xxl:mb-vw-[3] xxl:text-vw-[15] mb-[3px] block text-[15px] font-medium text-gray-900">Họ
                                    tên nhân viên<span
                                        class="xxl:text-vw-[14] inline-block text-[14px] !text-red-400">*</span></label>
                                @component('component.input', [
                                    'field' => 'fullname',
                                    'name' => 'data[fullname]',
                                    'field_type' => 'text',
                                    'required' => true,
                                    'value' => @$item->fullname ?? '',
                                    'placeholder' => 'Họ tên nhân viên',
                                ])
                                @endcomponent
                            </div>
                            <div>
                                <label for="email"
                                    class="xxl:mb-vw-[3] xxl:text-vw-[15] mb-[3px] block text-[15px] font-medium text-gray-900">Email<span
                                        class="xxl:text-vw-[14] inline-block text-[14px] !text-red-400">*</span></label>
                                @component('component.input', [
                                    'field' => 'email',
                                    'name' => 'data[email]',
                                    'field_type' => 'text',
                                    'required' => true,
                                    'readonly' => false,
                                    'value' => @$item->email ?? '',
                                    'placeholder' => 'Email',
                                ])
                                @endcomponent
                            </div>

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
                            @if (@$config['options'])
                                @foreach ($config['options'] as $k => $v)
                                    <div>
                                        <label for="{{ $k }}"
                                            class="xxl:mb-vw-[3] xxl:text-vw-[15] mb-[3px] block text-[15px] font-medium text-gray-900">{{ $v }}<span
                                                class="xxl:text-vw-[14] inline-block text-[14px] !text-red-400">*</span></label>
                                        @component('component.input', [
                                            'field' => $k,
                                            'name' => "data[options][$k]",
                                            'field_type' => 'number',
                                            'required' => true,
                                            'value' => @$item->options[$k] ?? '',
                                            'placeholder' => $v,
                                            'attributes' => [
                                                'min' => 0,
                                                'step' => 0.01,
                                            ],
                                        ])
                                        @endcomponent
                                    </div>
                                @endforeach
                            @endif
                        </div>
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
                            <p class="xxl:!mt-vw-[5] xxl:text-vw-[14] !mt-[5px] mb-0 text-[14px] italic text-gray-500">*
                                Nếu không muốn thay đổi mật khẩu thì để trống hai trường trên.</p>
                        </div>
                        <div class="mt-3" x-data="{ checked: {{ @$item->status == 'hienthi' ? 'true' : 'false' }} }">
                            <label for="check-active"
                                class="xxl:gap-x-vw-[3] !mb-0 !flex cursor-pointer !items-center gap-x-[3px]">
                                <input type="checkbox" name="active" id="check-active" x-bind:checked="checked"
                                    x-model="checked" class="hidden">
                                <i
                                    class="xxl:w-vw-[16] xxl:h-vw-[16px] xxl:rounded-vw-[3] xxl:p-vw-[3] flex h-[16px] w-[16px] items-center justify-center rounded-[3px] bg-gray-200 p-[3px]">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="100%" height="100%"
                                        preserveAspectRatio="none" class="!block w-full stroke-gray-800"
                                        :class="(checked) ? '!block' : '!hidden'" viewBox="0 0 11 8" fill="none">
                                        <path d="M1 3.82998L3.83 6.65998L9.5 1" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round"></path>
                                    </svg>
                                </i>
                                <span class="xxl:ml-vw-[4] xxl:text-vw-[14] ml-[4px] text-[14px] leading-normal">Kích hoạt
                                    tài khoản</span>
                            </label>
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
                        href="{{ url('nhansu', ['type' => $type, 'method' => '']) }}">
                        <span class="xxl:w-vw-[24] inline-block w-[24px]">
                            <svg xmlns="http://www.w3.org/2000/svg" width="100%" height="100%"
                                preserveAspectRatio="none" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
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

@push('scripts')
    <script>
        function NhanSu() {
            return {
                code: `{{ @$item->code ?? '' }}`,
                addNew: {{ empty($item) ? 'true' : 'false' }},
                active: {{ @$item->active ? 'true' : 'false' }},
                idUser: {{ @$item->id ?? '0' }},
                async checkCode() {
                    const result = await fetch("{{ url('api', ['method' => 'check-code']) }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({
                            code: this.code,
                            table: 'user',
                        })
                    });
                    return await result.json();
                },
                async checkUsername(username) {
                    const result = await fetch("{{ url('api', ['method' => 'check-username']) }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({
                            username: username,
                            table: 'user',
                        })
                    });
                    return await result.json();
                },
                async onSubmit() {
                    if (this.addNew == true && this.code != '') {
                        let checkCode = await this.checkCode();
                        if (checkCode.status == 'error') {
                            notifyPopup({
                                message: checkCode.message,
                                type: 'red'
                            });
                        }
                    }
                    const username = $('#username').val();
                    if (username != '' && this.addNew == true) {
                        let checkUsername = await this.checkUsername(username);
                        if (checkUsername.status == 'error') {
                            holdonClose();
                            notifyPopup({
                                message: checkUsername.message,
                                type: 'red'
                            });
                            return false;
                        }
                    }
                    this.$el.submit();
                }
            };
        }
    </script>
@endpush
