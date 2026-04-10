@extends('layout')
@section('content')
    @if ($dichvuListNB->isNotEmpty())
        <div class="group-dichvu-list bg-white py-[40px] lg:py-[46px]">
            <div class="wrap-content-1300 !my-0">
                <div class="splide splide_dichvu_list">
                    <div class="splide__track">
                        <div class="splide__list">
                            @foreach ($dichvuListNB as $v)
                                <div class="splide__slide">
                                    @include('component.itemDichVuList', ['v' => $v])
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
    <div class="group-about">
        <div class="wrap-content">
            <div
                class="title-about mb-[20px] flex flex-wrap items-center justify-between gap-x-[20px] md:mb-[50px] md:flex-nowrap">
                <div class="name-about md:flex-1">
                    <p class="mb-0 flex items-center gap-x-[10px]">
                        <span class="text-main block text-[16px] uppercase">Đôi nét về</span>
                        <i class="bg-main block h-[1px] max-w-[40px] flex-1"></i>
                    </p>
                    <h2 class="text-main !text-clamp-45/60 !mb-0 !font-black uppercase">{{ $about->name }}</h2>
                </div>
                <div class="desc-about md:flex-1">
                    <div class="text-desc-about !space-y-[8px]">
                        {!! htmlspecialchars_decode(optional($about)->desc ?? '') !!}
                    </div>
                </div>
            </div>
            <div class="cover-conso relative">
                <div class="splide splide_about">
                    <div class="splide__track">
                        <div class="splide__list">
                            @foreach ($slideabout as $v)
                                <div class="splide__slide">
                                    <div class="aspect-[1200/480]">
                                        @include('component.image', [
                                            'class' => 'w-100',
                                            'w' => $v->width,
                                            'h' => $v->height,
                                            'z' => 2,
                                            'breakpoints' => [],
                                            'is_watermarks' => false,
                                            'destination' => 'photo',
                                            'image' => $v['photo'] ?? '',
                                            'alt' => optional($v)->name ?: $setting['name' . $lang],
                                        ])
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                @if ($consoantuong->isNotEmpty())
                    <div
                        class="show-conso-detail absolute bottom-[10px] left-[5%] w-[90%] md:bottom-[30px] md:left-[10%] md:w-[80%]">
                        <div class="splide splide_conso">
                            <div class="splide__track">
                                <div class="splide__list">
                                    @foreach ($consoantuong as $v)
                                        <div class="splide__slide">
                                            <div
                                                class="conso-item border border-solid border-white p-[5px] text-white md:p-[20px]">
                                                <div
                                                    class="conso-item-number text-clamp-20/40 mb-[8px] flex font-bold leading-[1]">
                                                    <span class="number">{{ $v->options2['conso'] }}</span>
                                                    <span>{{ $v->options2['donvi'] }}</span>
                                                </div>
                                                <p class="text-clamp-13/16 mb-0 line-clamp-1 font-bold">{{ $v->name }}
                                                </p>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
            <div class="text-about-bottom mt-[20px]">
                <div class="text-desc-about !space-y-[8px]">
                    {!! htmlspecialchars_decode($about2->content) !!}
                </div>
            </div>
        </div>
    </div>

    <div class="group-doitac py-[20px] pb-0 lg:py-[40px]">
        <div class="wrap-content-1300 !mb-0">
            <div class="desc-group-doitac mx-auto mb-[20px] max-w-[764px] lg:mb-[60px]">
                <div class="flex flex-wrap items-center gap-[15px] md:flex-nowrap">
                    <div class="photo-desc-doitac w-full text-center md:w-[130px]">
                        @include('component.image', [
                            'class' => 'max-w-[130px] mx-auto',
                            'w' => $descdoitac->width,
                            'h' => $descdoitac->height,
                            'z' => 2,
                            'breakpoints' => [],
                            'is_watermarks' => false,
                            'destination' => 'news',
                            'image' => $descdoitac->photo ?? '',
                            'alt' => optional($descdoitac)->name ?: $setting['name' . $lang],
                        ])
                    </div>
                    <div class="text-desc-doitac flex-1">
                        <h4 class="text-main !mb-[8px] !text-[20px] !font-medium">
                            {{ $descdoitac->name }}
                        </h4>
                        <div class="text-desc-about !space-y-[8px]">
                            {!! htmlspecialchars_decode($descdoitac->desc) !!}
                        </div>
                    </div>
                </div>
            </div>
            <div class="splide splide_doitac lg:px-[50px]">
                <div class="splide__track">
                    <div class="splide__list !pl-[2.5px]">
                        @foreach ($doitac as $v)
                            <div class="splide__slide lg:!-ml-[1px]">
                                <div class="item-doitac border-[1px] border-solid !border-[#000] p-[70px_10px_50px_10px]">
                                    <a class="block aspect-[250/125] rounded-[10px]" href="{{ $v['link'] }}"
                                        target="_blank">
                                        @include('component.image', [
                                            'class' => 'w-100 rounded-[10px]',
                                            'w' => $v->width,
                                            'h' => $v->height,
                                            'z' => 2,
                                            'breakpoints' => [],
                                            'is_watermarks' => false,
                                            'destination' => 'photo',
                                            'image' => $v['photo'] ?? '',
                                            'alt' => $v->name ?: $setting['name' . $lang],
                                        ])
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="group-wolrd-map py-[40px]">
        <div class="wrap-content">
            <div class="title-wolrd-map mb-[30px] border-b border-solid border-white pb-[10px]">
                <p class="text-clamp-18/30 !mb-0 !font-medium uppercase text-white">{{ $worldmap->name }}</p>
            </div>
            <div class="content-wolrd-map">
                <div class="grid grid-cols-12 gap-x-[10px]">
                    <div class="col-span-full lg:col-span-9">
                        <div class="wolrd-map">
                            <div class="wolrd-map__content">
                                <div class="wolrd-map__img">
                                    <img src="{{ assets_photo('news', '', $worldmap->photo, '') }}"
                                        alt="{{ optional($worldmap)->name ?: $setting['name' . $lang] }}">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-span-full lg:col-span-3 lg:flex lg:items-center">
                        <div class="wolrd-map__text">
                            <div class="wolrd-map__text-content text-white">
                                {{ htmlspecialchars_decode($worldmap->desc) }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="group-doingu py-[40px]">
        <div class="wrap-content">
            <div class="flex flex-wrap justify-between lg:flex-nowrap">
                <div class="col-text-doingu w-full lg:w-[calc(304*100%/1200)]">
                    <div class="title-doingu mb-[23px] lg:w-[600px]">
                        <div class="name-about relative z-[998] flex-1">
                            <p class="mb-[5px] flex items-center gap-x-[10px]">
                                <span class="text-main block text-[16px] uppercase">ĐỘI NGŨ LÀNH NGHỀ</span>
                                <i class="bg-main block h-[1px] max-w-[40px] flex-1"></i>
                            </p>
                            <div class="wrap-text-name relative">
                                <p class="!text-clamp-23/40 relative !mb-0 font-medium uppercase leading-[45px]">
                                    CÙNG CƠ SỞ
                                    HẠ TẦNG
                                    HIỆN ĐẠI CHUYÊN NGHIỆP</p>
                            </div>

                        </div>
                    </div>
                    <div class="wrap-doingu">
                        <div class="splide splide_doingu">
                            <div class="splide__track">
                                <div class="splide__list">
                                    @foreach ($doingu as $v)
                                        <div class="splide__slide">
                                            <div class="item-doingu">
                                                <div class="heading-doingu mb-[30px] text-center">
                                                    <div class="photo-doingu mb-[14px] px-[20px] text-center">
                                                        <span class="mx-auto inline-block">
                                                            @include('component.image', [
                                                                'class' => 'rounded-full',
                                                                'w' => $v->width,
                                                                'h' => $v->height,
                                                                'z' => 1,
                                                                'is_watermarks' => false,
                                                                'destination' => 'news',
                                                                'image' => $v['photo'] ?? '',
                                                                'alt' => $v['name' . $lang] ?? '',
                                                            ])
                                                        </span>
                                                    </div>
                                                    <p class="text-main !mb-[8px] text-[20px] font-medium leading-[22px]">
                                                        {{ $v->name }}</p>
                                                    <p class="text-main mb-0 text-[14px]">{{ $v->options2['chucvu'] }}</p>
                                                </div>
                                            </div>
                                            <div class="content-doingu space-y-[8px]">
                                                {!! htmlspecialchars_decode($v->desc) !!}
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-album-doingu block w-full justify-between gap-x-[54px] lg:flex lg:w-[calc(815*100%/1200)]">
                    @foreach ($albumdoingu->chunk(2) as $k_chunk => $v_chunk)
                        <div class="{{ $k_chunk == 1 ? 'pt-[60px]' : '' }} !hidden flex-1 space-y-[60px] lg:!block">
                            @foreach ($v_chunk as $v)
                                <div>
                                    <a href="{{ assets_photo('photo', '', $v->photo, '') }}" data-fancybox="album-doingu"
                                        class="scale-img hover-img block aspect-[380/450]">
                                        @include('component.image', [
                                            'class' => 'w-100',
                                            'w' => 380,
                                            'h' => 450,
                                            'z' => 1,
                                            'is_watermarks' => false,
                                            'destination' => 'photo',
                                            'image' => $v['photo'] ?? '',
                                            'alt' => $v['name' . $lang] ?? '',
                                        ])
                                    </a>
                                    @if ($k_chunk == 0 && $loop->last)
                                        <div class="text-name-doingu mt-[20px] text-left">
                                            <p
                                                class="mb-[8px] mt-[24px] line-clamp-3 text-[16px] leading-[20px] text-[#767676]">
                                                {{ $album_desc->content }}
                                            </p>
                                            <p class="mb-0">
                                                <a href="album"
                                                    class="!text-main flex items-center gap-x-[13px] text-[16px] font-medium">
                                                    <span>Xem thêm</span>
                                                    <span>
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="21"
                                                            height="8" viewBox="0 0 21 8" fill="none">
                                                            <path
                                                                d="M20.3536 4.35355C20.5488 4.15829 20.5488 3.84171 20.3536 3.64645L17.1716 0.464466C16.9763 0.269204 16.6597 0.269204 16.4645 0.464466C16.2692 0.659728 16.2692 0.976311 16.4645 1.17157L19.2929 4L16.4645 6.82843C16.2692 7.02369 16.2692 7.34027 16.4645 7.53553C16.6597 7.7308 16.9763 7.7308 17.1716 7.53553L20.3536 4.35355ZM0 4V4.5H20V4V3.5H0V4Z"
                                                                fill="#EC1B26" />
                                                        </svg>
                                                    </span>
                                                </a>
                                            </p>
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @endforeach
                    <div class="block lg:hidden">
                        <div class="splide splide_album_doingu">
                            <div class="splide__track">
                                <div class="splide__list">
                                    @foreach ($albumdoingu as $v)
                                        <div class="splide__slide w-[80%] max-w-[380px] sm:w-[380px]">
                                            <a href="{{ assets_photo('photo', '', $v->photo, '') }}"
                                                data-fancybox="album-doingu"
                                                class="scale-img hover-img block aspect-[380/450]">
                                                @include('component.image', [
                                                    'class' => 'w-100',
                                                    'w' => 380,
                                                    'h' => 450,
                                                    'z' => 1,
                                                    'is_watermarks' => false,
                                                    'destination' => 'photo',
                                                    'image' => $v['photo'] ?? '',
                                                    'alt' => $v['name' . $lang] ?? '',
                                                ])
                                            </a>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        <div class="text-name-doingu mt-[10px] text-left">
                            <p class="mb-[8px] mt-[24px] line-clamp-3 text-[16px] leading-[20px] text-[#767676]">
                                {{ $album_desc->content }}
                            </p>
                            <p class="mb-0">
                                <a href="album"
                                    class="!text-main flex items-center gap-x-[13px] text-[16px] font-medium">
                                    <span>Xem thêm</span>
                                    <span>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="21" height="8"
                                            viewBox="0 0 21 8" fill="none">
                                            <path
                                                d="M20.3536 4.35355C20.5488 4.15829 20.5488 3.84171 20.3536 3.64645L17.1716 0.464466C16.9763 0.269204 16.6597 0.269204 16.4645 0.464466C16.2692 0.659728 16.2692 0.976311 16.4645 1.17157L19.2929 4L16.4645 6.82843C16.2692 7.02369 16.2692 7.34027 16.4645 7.53553C16.6597 7.7308 16.9763 7.7308 17.1716 7.53553L20.3536 4.35355ZM0 4V4.5H20V4V3.5H0V4Z"
                                                fill="#EC1B26" />
                                        </svg>
                                    </span>
                                </a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if ($quytrinh->isNotEmpty())
        <div class="group-quytrinh py-[40px] lg:py-[60px]">
            <div class="wrap-content">
                <div class="title-quytrinh">
                    <p class="text-main text-clamp-25/40 mb-[45px] text-center font-semibold">QUY TRÌNH XỬ LÝ ĐƠN HÀNG</p>
                </div>
                <div class="splide splide_quytrinh">
                    <div class="splide__track">
                        <div class="splide__list">
                            @foreach ($quytrinh as $k => $v)
                                <div
                                    class="splide__slide bg-main group w-[80%] rounded-[10px] p-[22px] pb-[50px] hover:!rounded-[10px] sm:w-[360px] lg:w-auto lg:!rounded-none">
                                    <div class="quytrinh-item">
                                        <div class="title-quytrinh relative mb-[44px] pt-0">
                                            <p
                                                class="absolute left-2/4 top-[40px] mx-auto mb-0 !hidden w-[96px] -translate-x-1/2 group-hover:!hidden lg:!block">
                                                <img src="{{ assets('assets/images/arrow_box.png') }}"
                                                    alt="{{ $v->name }}">
                                            </p>
                                            <h6
                                                class="!text-clamp-20/65 !mb-0 line-clamp-2 text-right !font-black uppercase text-white group-hover:opacity-100 lg:opacity-0">
                                                {{ $v->name }}</h6>
                                        </div>
                                        <div class="desc-quytrinh">
                                            <div class="flex justify-center gap-x-[3px] group-hover:justify-end">
                                                <div class="flex-1 leading-[20px] group-hover:!block lg:!hidden">
                                                    <p class="mb-0 text-right text-[16px] font-medium text-white">
                                                        {{ $k + 1 < 10 ? '0' . ($k + 1) : $k + 1 }}.
                                                    </p>
                                                    <div
                                                        class="short_desc line-clamp-2 text-right text-[16px] font-medium text-white">
                                                        {{ $v->desc }}
                                                    </div>
                                                </div>
                                                <div class="icon_desc w-[64px]">
                                                    <span
                                                        class="flex h-[64px] w-[64px] items-center justify-center rounded-[5px] bg-white">
                                                        @include('component.image', [
                                                            'class' => 'w-100 rounded-[5px]',
                                                            'w' => $v->width,
                                                            'h' => $v->height,
                                                            'z' => 1,
                                                            'is_watermarks' => false,
                                                            'destination' => 'news',
                                                            'image' => $v['photo'] ?? '',
                                                            'alt' => $v->name,
                                                        ])
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    @if ($newsnb->isNotEmpty())
        <div class="group-news py-[40px] md:py-[60px] lg:py-[90px]">
            <div class="wrap-content">
                <div class="title-main-news mb-[34px] flex items-center justify-between">
                    <h2 class="title-news text-main !text-clamp-30/40 !mb-0 w-[55%] font-medium uppercase">
                        Tin tức và sự kiện
                    </h2>
                    <p class="mb-0 flex flex-1 justify-end">
                        <a href="tin-tuc"
                            class="border-main !text-main text-clamp-14/20 group flex items-center gap-[15px] border-[1px] border-solid pl-[15px] font-medium capitalize lg:gap-x-0 lg:pl-[29px]">
                            Xem thêm
                            <span
                                class="bg-main group-hover:bg-secondary ml-0 flex h-[45px] w-[45px] items-center justify-center lg:ml-[20px] lg:h-[55px] lg:w-[55px]">
                                <svg xmlns="http://www.w3.org/2000/svg" width="21" height="12"
                                    viewBox="0 0 21 12" fill="none">
                                    <path
                                        d="M20.5303 6.53033C20.8232 6.23744 20.8232 5.76256 20.5303 5.46967L15.7574 0.696699C15.4645 0.403806 14.9896 0.403806 14.6967 0.696699C14.4038 0.989593 14.4038 1.46447 14.6967 1.75736L18.9393 6L14.6967 10.2426C14.4038 10.5355 14.4038 11.0104 14.6967 11.3033C14.9896 11.5962 15.4645 11.5962 15.7574 11.3033L20.5303 6.53033ZM0 6V6.75H20V6V5.25H0V6Z"
                                        class="group-hover:fill-main fill-[#fff]" />
                                </svg>
                            </span>
                        </a>
                    </p>
                </div>
                <div class="splide newsnb">
                    <div class="splide__track">
                        <div class="splide__list">
                            @foreach ($newsnb as $v)
                                <div class="splide__slide w-[80%] sm:w-[380px] lg:w-auto">
                                    @include('component.itemNews', ['news' => $v])
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <div class="newsletter_wrap">
        <div class="wrap-content">
            <div class="title-main white">
                <h2>Đăng ký nhận tư vấn</h2>
            </div>
            <div class="title-slogan">{{ $slogan_newsletter['desc' . $lang] }}</div>
            <form class="validation-newsletter" id="form_newsletter" novalidate method="post"
                action="{{ url('newsletter-post') }}" enctype="multipart/form-data">
                <div class="newsletter_grid">
                    <div class="did-floating-label-content">
                        <input type="text" name="dataNewsletter[fullname]" id="fullname-newsletter"
                            class="did-floating-input form-control peer" placeholder=" " required>
                        <label class="did-floating-label">Họ và tên</label>
                        <div class="invalid-feedback peer-user-invalid:block">Vui lòng nhập họ tên</div>
                    </div>
                    <div class="did-floating-label-content">
                        <input type="number" name="dataNewsletter[phone]" id="phone-newsletter"
                            class="did-floating-input form-control peer" placeholder=" " required>
                        <label class="did-floating-label">Số điện thoại</label>
                        <div class="invalid-feedback">Vui lòng nhập số điện thoại</div>
                    </div>
                    <div class="did-floating-label-content">
                        <input type="email" name="dataNewsletter[email]" id="email-newsletter"
                            class="did-floating-input form-control peer" placeholder=" " required>
                        <label class="did-floating-label">Email</label>
                        <div class="invalid-feedback peer-user-invalid:block">Vui lòng nhập email</div>
                    </div>
                    <div class="did-floating-label-content">
                        <input type="email" name="dataNewsletter[address]" id="address-newsletter"
                            class="did-floating-input form-control peer" placeholder=" ">
                    </div>
                    <div class="did-floating-label-content">
                        <textarea rows="4" type="text" name="dataNewsletter[content]" id="content-newsletter"
                            class="did-floating-input form-control peer" placeholder=" "></textarea>
                    </div>
                </div>
                <div class="newsletter-button">
                    <input type="hidden" name="csrf_token" value="{{ csrf_token() }}">
                    <input type="hidden" name="submit-newsletter" value="1">
                    <input type="hidden" name="recaptcha_response_newsletter" id="recaptchaResponseNewsletter">
                    <input type="submit" class="btn_newsletter" value="Đăng ký ngay" disabled>
                </div>
            </form>
        </div>
    </div>
@endsection
