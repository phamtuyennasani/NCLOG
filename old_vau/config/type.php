<?php

/******************************************************************************
 * NINA VIỆT NAM
 * Email: nina@nina.vn
 * Website: nina.vn
 * Version: 2.0 
 * Date 08-02-2025
 * Đây là tài sản của CÔNG TY TNHH TM DV NINA. Vui lòng không sử dụng khi chưa được phép.
 */

return  [
    'news' => require "type-news.php",
    'photo' =>  require "type-photo.php",
    'static' => require "type-static.php",
    'mail' => require "mail.php",
    'place' => [
        'province' => [
            'title_main' => "Tỉnh/Thành phố",
        ],
        'wards' => [
            'title_main' => "Phường/Xã",
            'id_province' => true,
        ],
        'country' => [
            'title_main' => "Quốc gia",
            'options2' => [
                'code' => [
                    'title' => 'Mã quốc gia',
                    'type' => 'text',
                    'required' => true,
                    'showindex' => true
                ],
                'mavung' => [
                    'title' => 'Mã vùng',
                    'type' => 'text',
                    'required' => false,
                    'showindex' => true
                ],
            ],
            'images' =>true
        ],
    ],
    'seo' => [
        'page' => [
            'trang-chu' => 'Trang chủ',
            'san-pham' => 'Sản phẩm',
            'tin-tuc' => 'Tin tức',
        ],

        'sitemap' => [
            //'' => 'Trang chủ',// Nếu làm link 2 ngôn ngữ có /vi & /en thì mở dòng ra 
            'san-pham' => 'Sản phẩm',
            'tin-tuc' => 'Tin tức',
        ],
        'type' =>
        [
            'trang-chu' => "Trang chủ",
        ],
        'width' => 300,
        'height' => 300,
        'thumb' => '300x300x1',
    ],
    'setting' => [
        'cau-hinh' => [
            'title_main' => "Thông tin công ty",
            'address' => true,
            'phone' => true,
            'hotline' => true,
            'zalo' => true,
            'email' => true,
            'website' => true,
            'fanpage' => true,
            'coords' => true,
            'coords_iframe' => true,
            'link_googlemaps' => true,
            'worktime' => false,
            'google_ai' => false,
        ],
        'dieu-huong' => [
            'title_main' => "Điều hướng link",
            'old_link' => true,
            'new_link' => true,
            '302' => true
        ]
    ],
    'extensions' => [
        'popup' => [
            'title_main' => "Popup",
            'images' => true,
            'status' => ["hienthi" => "Hiển thị", "repeat" => "Lặp lại"],
            'width' => 1920,
            'height' => 700,
            'thumb' => '1920x700x1',
        ],
        'hotline' => [
            'title_main' => "Điện thoại",
            'status' => ["hienthi" => "Hiển thị"],
            'images' => true,
            'width' => 50,
            'height' => 50,
            'thumb' => '50x50x2',
        ],
        'social' => [
            'title_main' => "Tiện ích",
            'status' => ["hienthi" => "Hiển thị"],
            'images' => false,
            'width' => 50,
            'height' => 50,
            'thumb' => '50x50x2',
        ],
    ],
    'users' => [
        'active' => false,
        'admin' => true,
        'member' => [
            'nguoi-dung' => [
                'title_main' => 'Quản lý tài khoản member',
            ],
        ],
        'permission' => true,
    ],
    // 'quicklink' => [
    //     'san-pham' => [
    //         'link' => ['com' => 'product', 'act' => 'add', 'type' => 'san-pham'],
    //         'icon' => '<i class="ti ti-package-import fs-4"></i>',
    //         'title' => 'Sản phẩm',
    //         'sub_title' => 'Thêm sản phẩm'
    //     ],
    //     'tin-tuc' => [
    //         'link' => ['com' => 'news', 'act' => 'add', 'type' => 'tin-tuc'],
    //         'icon' => '<i class="ti ti-news fs-4"></i>',
    //         'title' => 'Runner cần biết',
    //         'sub_title' => 'Thêm bài viết'
    //     ]
    // ],
    // 'order' => [
    //     'don-hang' => [
    //         'title_main' => "Đơn hàng",
    //         'excel' => true,
    //         'search' => true,
    //     ],
    // ],
    // 'comment' => [
    //     'binh-luan' => [
    //         'title_main' => "Bình luận",
    //         'status' => ["hienthi" => "Duyệt tin"],
    //     ]
    // ],
    'link' => [
        'url' => [
            'title_main' => "Link nội dung",
            'name' => true,
            'link' => true,
            'status' => ["hienthi" => "Hiển thị"],
        ]
    ],
    'nhansu' => [
        'sale' => [
            'title_main' => "Tài khoản Sale",
            'options' => [
                'hoahong' => 'Phần trăm hoa hồng (%)',
            ]
        ],
        'cs' => [
            'title_main' => "Tài khoản CS",
        ],
        'ops' => [
            'title_main' => "Tài khoản OPS",
        ],
        'shipper' => [
            'title_main' => "Tài khoản Shipper",
        ],
        'manager' => [
            'title_main' => "Tài khoản Quản lý",
        ],
        'ketoan' => [
            'title_main' => "Tài khoản Kế toán",
        ],
        'ctv' => [
            'title_main' => "Tài khoản Cộng tác viên",
        ],
        'shipper' => [
            'title_main' => "Tài khoản Shipper",
        ],
    ],
    'member' => [
        'sender' => [
            'title_main' => "Tài khoản khách hàng",
        ],
        'receiver' => [
            'title_main' => "Địa chỉ nhận",
        ],  
    ],
    // 'categoriesProperties' => false, // Thêm danh mục cấp 1 cho danh mục thuộc tính
    // 'properties' => [
    //     'san-pham' => [
    //         'title_main' => "Thuộc tính",
    //         'slug' => true,
    //         'images' => true,
    //         'name' => true,
    //         'status' => ["hienthi" => "Hiển thị"],
    //         'categories' => [
    //             'list' => [
    //                 'title_main_categories' => "Danh mục cấp 1",
    //                 'slug_categories' => true,
    //                 'name_categories' => true,
    //                 'status_categories' => ["hienthi" => "Hiển thị", "search" => "Tìm kiếm", "cart" => "Giỏ hàng"],
    //             ]
    //         ]
    //     ]
    // ],
    // 'places' => [
    //     'dia-chi' => [
    //         'title_main' => "Địa chỉ",
    //         'slug' => true,
    //         'status' => ["hienthi" => "Hiển thị"],
    //         'categories' => [
    //             'list' => [
    //                 'title_main_categories' => "Tỉnh/Thành phố",
    //                 'name_categories' => true,
    //                 'slug_categories' => true,
    //                 'status_categories' => ["hienthi" => "Hiển thị"],
    //             ],
    //             'cat' => [
    //                 'title_main_categories' => "Quận/Huyện",
    //                 'name_categories' => true,
    //                 'slug_categories' => true,
    //                 'status_categories' => ["hienthi" => "Hiển thị"],
    //             ],
    //             'item' => [
    //                 'title_main_categories' => "Phường/Xã",
    //                 'name_categories' => true,
    //                 'slug_categories' => true,
    //                 'status_categories' => ["hienthi" => "Hiển thị"],
    //             ]
    //         ]
    //     ]
    // ],
    'type_img' => 'jpg,gif,png,jpeg,gif,webp',
    'type_file' => 'doc,docx,pdf,rar,zip,ppt,pptx,xls,xlsx',
    'type_video' => 'mp4',
    'table' => ['product', 'news', 'static'],
    'link_content' => ['content', 'promotion']
];
