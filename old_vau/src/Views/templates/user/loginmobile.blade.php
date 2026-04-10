@extends('layout')
@section('content')
    <div class="page-login flex min-h-[100dvh] w-screen flex-wrap overflow-x-hidden lg:h-dvh lg:flex-nowrap" x-data="LoginPage()">
        <div class="main-login !order-1 w-full">
            <img src="{{ assets_photo('photo', '', $banner->photo, '') }}" alt="">
        </div>
        <div class="form-login bg-linear-to-b xxl:w-vw-[400] xxl:px-vw-[20] relative !order-2 w-full from-[#051524] to-[#011B33] px-[20px] lg:!order-1 lg:h-full lg:w-[400px]">
            <div class="header-login xxl:mb-vw-[90] xxl:px-vw-[10] xxl:pb-vw-[10] xxl:pt-vw-[20] xxl:border-b-vw-[1] mb-[45px] flex items-center justify-between border-b-[1px] border-solid border-[#7C7C7C] px-[10px] pb-[10px] pt-[20px] lg:mb-[90px]">
                <div class="logo-page xxl:w-vw-[135] w-[135px]">
                    <a href="">
                        <img class="w-full" src="{{ assets_photo('photo', '', $logo->photo, '') }}" alt="Logo">
                    </a>
                </div>
            </div>
            <div class="body-login font-main xxl:px-vw-[10] px-[10px] text-white">
                <div class="xxl:!mb-vw-[29] mb-[29px]">
                    <h2 class="title-page xxl:!text-vw-[25] mb-0 !text-[25px] !font-bold !leading-normal text-white">Đăng
                        nhập
                    </h2>
                    <p class="xxl:!!mt-vw-[12] xxl:text-vw-[16] !mt-[12px] mb-0 text-[16px] leading-normal">
                        Chào mừng quý khách hàng đến với dịch vụ gửi hàng VAU TRANS
                    </p>
                    <div class="wrap-login mt-[20px]">
                        <div class="login-step">
                            <form method="post" class="form-login-user update-form" @submit.prevent="submitForm" enctype="multipart/form-data">
                                <div class="xxl:!mb-vw-[17] mb-[17px]">
                                    <label for="email-login" class="xxl:!!mb-vw-[8] xxl:text-vw-[14px] !mb-[8px] text-[14px]">Username:</label>
                                    <input type="text" name="username" x-ref="username" id="email-login" placeholder="Nhập Username" autocomplete="off" x-model="username"
                                        class="xxl:!rounded-vw-[3] xxl:!text-vw-[14] xxl:border-vw-[1] xxl:!px-vw-[15px] xxl:!py-vw-[12px] block w-full rounded-[3px] border-[1px] border-solid border-[#8C8C8C] !bg-transparent !px-[15px] !py-[12px] text-[14px] text-[#8C8C8C] placeholder:text-[#8C8C8C] autofill:!bg-transparent">
                                </div>
                                <div class="xxl:!mb-vw-[12] relative mb-[12px]">
                                    <label for="password-login" class="xxl:!!mb-vw-[8] xxl:text-vw-[14px] !mb-[8px] text-[14px]">Password:</label>
                                    <div class="relative">
                                        <input type="password" x-ref="password" id="password-login" placeholder="Nhập mật khẩu" autocomplete="off" name="password" x-model="password"
                                            class="xxl:!rounded-vw-[3] xxl:!text-vw-[14] xxl:border-vw-[1] xxl:!px-vw-[15px] xxl:!py-vw-[12px] xxl:!pr-vw-[50] block w-full rounded-[3px] border-[1px] border-solid border-[#8C8C8C] !bg-transparent !px-[15px] !py-[12px] !pr-[50px] text-[14px] text-[#8C8C8C] placeholder:text-[#8C8C8C] autofill:!bg-transparent">
                                        <span @click="show = !show; $refs.password.type = (show) ? 'text' : 'password'" class="xxl:!text-vw-[14] xxl:right-vw-[15] absolute right-[15px] top-1/2 -translate-y-1/2 cursor-pointer text-[14px] text-[#8C8C8C]">
                                            <i class="far" :class="(show) ? 'fa-eye' : 'fa-eye-slash'"></i>
                                        </span>
                                    </div>
                                </div>
                                <div class="xxl:!mb-vw-[35] mb-[35px] flex items-center justify-between">
                                    <div x-data="{ checked: true }">
                                        <label for="check-input" class="xxl:!gap-x-vw-[3] !mb-0 !flex cursor-pointer !items-center gap-x-[3px]">
                                            <input type="checkbox" name="remember" id="check-input" x-model="checked" class="hidden">
                                            <i class="xxl:!w-vw-[16] xxl:h-vw-[16px] xxl:rounded-vw-[3] xxl:p-vw-[3] bg-main-1 flex h-[16px] w-[16px] items-center justify-center rounded-[3px] p-[3px]">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="100%" height="100%" preserveAspectRatio="none" class="w-full" :class="(checked) ? '!block' : '!hidden'" viewBox="0 0 11 8" fill="none">
                                                    <path d="M1 3.82998L3.83 6.65998L9.5 1" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                                </svg>
                                            </i>
                                            <span class="xxl:!ml-vw-[4] xxl:text-vw-[12px] ml-[4px] text-[12px] leading-normal text-white">Ghi
                                                nhớ đăng
                                                nhập</span>
                                        </label>
                                    </div>
                                    {{-- <a href="" class="xxl:!text-vw-[12] !text-main-1 text-[12px]">Quên mật khẩu!</a> --}}
                                </div>
                                <button type="submit" class="xxl:!py-vw-[10] xxl:!rounded-vw-[3] xxl:!text-vw-[16] bg-main-1 active:bg-main-3 w-full !rounded-[3px] py-[10px] !text-[16px] font-bold">Đăng
                                    nhập</button>
                                <input name="csrf_token" type="hidden" value="{{ csrf_token() }}">
                                <div class="tool-login xxl:mt-vw-[15] mt-[15px] text-center">
                                    <p class="xxl:!text-vw-[12] xxl:mb-vw-[10] !mb-[10px] text-[12px] text-white">Hoặc liên hệ
                                        cho chúng tôi:</p>
                                    <p class="xxl:!gap-x-vw-[5] flex items-center justify-center gap-x-[5px]">
                                        @foreach ($social as $v)
                                            <a href="{{ $v->link }}" target="_blank" class="xxl:!w-vw-[36px] inline-block w-[36px]">
                                                @include('component.image', [
                                                    'class' => 'w-100',
                                                    'w' => $v->width,
                                                    'h' => $v->height,
                                                    'z' => 1,
                                                    'is_watermarks' => false,
                                                    'destination' => 'photo',
                                                    'image' => $v->photo ?? '',
                                                    'alt' => $v->name ?? '',
                                                ])
                                            </a>
                                        @endforeach
                                    </p>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="copy-right xxl:text-vw-[14] xxl:px-vw-[30] xxl:pb-vw-[19] bottom-0 left-0 mt-[45px] w-full px-[30px] pb-[19px] !text-center text-[14px] text-white lg:absolute lg:mt-0 lg:!text-left">
                    Copyright by <span class="xxl:text-vw-[16] inline-block text-[16px] font-bold">VAU POST</span>.Design by <span class="xxl:text-vw-[16] inline-block text-[16px] font-bold">Nina</span>
                </div>
            </div>

        </div>
        <script>
            function LoginPage() {
                return {
                    username: '',
                    password: '',
                    checked: true,
                    show: false,
                    async submitForm() {
                        try {
                            if (this.username == '' || this.username.trim() == '') {
                                ShowErrorMessage('Vui lòng nhập username!');
                                this.$refs.username.focus();
                            } else if (this.password == '') {
                                ShowErrorMessage('Vui lòng nhập mật khẩu!');
                                this.$refs.password.focus();
                            } else {
                                holdonCustomOpen();
                                let formData = new FormData();
                                formData.append('username', this.username);
                                formData.append('password', this.password);
                                formData.append('remember', this.checked ? 1 : 0);
                                formData.append('csrf_token', '{{ csrf_token() }}');
                                let response = await fetch('{{ url('login.submit') }}', {
                                    method: 'POST',
                                    body: formData
                                });
                                let result = await response.json();
                                if (result.success) {
                                   window.location.href = result.url_home;
                                } else {
                                    ShowErrorMessage(result.message);
                                }
                            }
                        } catch (e) {
                            console.log(e);
                            ShowErrorMessage('Đã có lỗi xảy ra, vui lòng thử lại sau!');
                        } finally {
                            holdonClose();
                        }
                    }
                }
            }
        </script>
    @endsection
