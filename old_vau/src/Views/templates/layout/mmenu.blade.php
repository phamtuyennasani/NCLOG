<div class="menu_mobi_add menu-res">
    <div class="menures_inner">
        <div class="menures_header">
            <a class="logo-mb" href="">
                @include('component.image', [
                    'class' => '',
                    'w' => $configType->photo->{$logoPhoto['type']}->width,
                    'h' => $configType->photo->{$logoPhoto['type']}->height,
                    'z' => 2,
                    'breakpoints' => [],
                    'is_watermarks' => false,
                    'destination' => 'photo',
                    'image' => $logoPhoto['photo'] ?? '',
                    'alt' => $setting['name' . $lang] ?? '',
                ])
            </a>
            <div class="close_menu">
                <svg width="24" height="24" viewBox="0 0 25 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M4.21263 4.3871L4.29582 4.29289C4.65631 3.93241 5.22354 3.90468 5.61583 4.2097L5.71004 4.29289L12.0029 10.585L18.2958 4.29289C18.6863 3.90237 19.3195 3.90237 19.71 4.29289C20.1006 4.68342 20.1006 5.31658 19.71 5.70711L13.4179 12L19.71 18.2929C20.0705 18.6534 20.0982 19.2206 19.7932 19.6129L19.71 19.7071C19.3496 20.0676 18.7823 20.0953 18.39 19.7903L18.2958 19.7071L12.0029 13.415L5.71004 19.7071C5.31951 20.0976 4.68635 20.0976 4.29582 19.7071C3.9053 19.3166 3.9053 18.6834 4.29582 18.2929L10.5879 12L4.29582 5.70711C3.93534 5.34662 3.90761 4.77939 4.21263 4.3871L4.29582 4.29289L4.21263 4.3871Z"
                        fill="currentColor"></path>
                </svg>
            </div>
        </div>
        <div class="menures_content">
            <div class="load-menu"></div>
        </div>
        <div class="menures_footer">
            <div class="thongtin-mb">
                <ul>
                    <li class="w-clear"><i class="fas fa-map-marker-alt"></i><span></span><?= $setting['address' . $lang] ?></li>
                    <li class="w-clear"><i class="fas fa-phone-volume"></i><span></span><?= $optSetting['phone'] ?></li>
                    <li class="w-clear"><i class="fas fa-envelope"></i><span></span><?= $optSetting['email'] ?></li>
                    <li class="w-clear"><i class="fas fa-globe"></i><span></span><?= $optSetting['website'] ?></li>
                </ul>
            </div>
        </div>
    </div>
</div>
<div class="menu_mobi menu-res">
    <div class="icon_menu_mobi">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path
                d="M3 17H21C21.5523 17 22 17.4477 22 18C22 18.5128 21.614 18.9355 21.1166 18.9933L21 19H3C2.44772 19 2 18.5523 2 18C2 17.4872 2.38604 17.0645 2.88338 17.0067L3 17H21H3ZM2.99988 11L20.9999 10.9978C21.5522 10.9978 22 11.4454 22 11.9977C22 12.5105 21.6141 12.9333 21.1167 12.9911L21.0001 12.9978L3.00012 13C2.44784 13.0001 2 12.5524 2 12.0001C2 11.4873 2.38594 11.0646 2.88326 11.0067L2.99988 11L20.9999 10.9978L2.99988 11ZM3 5H21C21.5523 5 22 5.44772 22 6C22 6.51284 21.614 6.93551 21.1166 6.99327L21 7H3C2.44772 7 2 6.55228 2 6C2 5.48716 2.38604 5.06449 2.88338 5.00673L3 5H21H3Z"
                fill="currentColor"></path>
        </svg>
    </div>
    <a class="logo-mobi" href="">
        @include('component.image', [
            'class' => '',
            'w' => $configType->photo->{$logoPhoto['type']}->width,
            'h' => $configType->photo->{$logoPhoto['type']}->height,
            'z' => 2,
            'breakpoints' => [],
            'is_watermarks' => false,
            'destination' => 'photo',
            'image' => $logoPhoto['photo'] ?? '',
            'alt' => $setting['name' . $lang] ?? '',
        ])
    </a>
    <div class="search-res">
        <p class="icon-search transition">
            <svg class="normal" width="24" height="24" viewBox="0 0 25 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path
                    d="M10.9414 1.93125C5.98269 1.93125 1.94336 5.97057 1.94336 10.9293C1.94336 15.888 5.98269 19.9352 10.9414 19.9352C13.0594 19.9352 15.0074 19.193 16.5469 17.9606L20.2949 21.7066C20.4841 21.888 20.7367 21.988 20.9987 21.9853C21.2607 21.9826 21.5112 21.8775 21.6966 21.6923C21.882 21.5072 21.9875 21.2569 21.9906 20.9949C21.9936 20.7329 21.8939 20.4801 21.7129 20.2907L17.9648 16.5427C19.1983 15.0008 19.9414 13.0498 19.9414 10.9293C19.9414 5.97057 15.9001 1.93125 10.9414 1.93125ZM10.9414 3.93128C14.8192 3.93128 17.9395 7.05148 17.9395 10.9293C17.9395 14.8071 14.8192 17.9352 10.9414 17.9352C7.06357 17.9352 3.94336 14.8071 3.94336 10.9293C3.94336 7.05148 7.06357 3.93128 10.9414 3.93128Z"
                    fill="currentColor"></path>
            </svg>

            <svg class="close" width="24" height="24" viewBox="0 0 25 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path
                    d="M4.21263 4.3871L4.29582 4.29289C4.65631 3.93241 5.22354 3.90468 5.61583 4.2097L5.71004 4.29289L12.0029 10.585L18.2958 4.29289C18.6863 3.90237 19.3195 3.90237 19.71 4.29289C20.1006 4.68342 20.1006 5.31658 19.71 5.70711L13.4179 12L19.71 18.2929C20.0705 18.6534 20.0982 19.2206 19.7932 19.6129L19.71 19.7071C19.3496 20.0676 18.7823 20.0953 18.39 19.7903L18.2958 19.7071L12.0029 13.415L5.71004 19.7071C5.31951 20.0976 4.68635 20.0976 4.29582 19.7071C3.9053 19.3166 3.9053 18.6834 4.29582 18.2929L10.5879 12L4.29582 5.70711C3.93534 5.34662 3.90761 4.77939 4.21263 4.3871L4.29582 4.29289L4.21263 4.3871Z"
                    fill="currentColor"></path>
            </svg>
        </p>
        <div class="search-grid w-clear">
            <p onclick="onSearch('keyword-res');">
                <svg width="24" height="24" viewBox="0 0 25 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M10.9414 1.93125C5.98269 1.93125 1.94336 5.97057 1.94336 10.9293C1.94336 15.888 5.98269 19.9352 10.9414 19.9352C13.0594 19.9352 15.0074 19.193 16.5469 17.9606L20.2949 21.7066C20.4841 21.888 20.7367 21.988 20.9987 21.9853C21.2607 21.9826 21.5112 21.8775 21.6966 21.6923C21.882 21.5072 21.9875 21.2569 21.9906 20.9949C21.9936 20.7329 21.8939 20.4801 21.7129 20.2907L17.9648 16.5427C19.1983 15.0008 19.9414 13.0498 19.9414 10.9293C19.9414 5.97057 15.9001 1.93125 10.9414 1.93125ZM10.9414 3.93128C14.8192 3.93128 17.9395 7.05148 17.9395 10.9293C17.9395 14.8071 14.8192 17.9352 10.9414 17.9352C7.06357 17.9352 3.94336 14.8071 3.94336 10.9293C3.94336 7.05148 7.06357 3.93128 10.9414 3.93128Z"
                        fill="currentColor"></path>
                </svg>
            </p>
            <input type="text" name="keyword-res" id="keyword-res" placeholder="Nhập từ khóa cần tìm..." onkeypress="doEnter(event,'keyword-res');" />
        </div>
    </div>
</div>
<div class="menu_baophu"></div>
