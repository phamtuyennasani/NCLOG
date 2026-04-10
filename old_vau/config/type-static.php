<?php

/******************************************************************************
 * NINA VIỆT NAM
 * Email: nina@nina.vn
 * Website: nina.vn
 * Version: 2.0 
 * Date 08-02-2025
 * Đây là tài sản của CÔNG TY TNHH TM DV NINA. Vui lòng không sử dụng khi chưa được phép.
 */

return [
    'gioi-thieu' => [
        'title_main' => "Giới thiệu",
        'website' => [
            'type' => 'object',
            'title' => 'Giới thiệu'
        ],
        'images' => [
            'photo' => [
                'title' =>  'Hình ảnh',
                'width' => '600',
                'height' => '600',
                'thumb' => '600x600x1'
            ],
        ],
        // 'options2' => [
        //     'google_map' => [
        //         'title' => 'IFrame google map',
        //         'type' => 'code',
        //     ],
        //     'link_google_map' => [
        //         'title' => 'Link google map',
        //         'type' => 'text',
        //     ],
        //     'video_mp4' => [
        //         'title' =>  'Video mp4',
        //         'type' => 'mp4',
        //     ],
        //     'file_attach' => [
        //         'title' =>  'File đính kèm',
        //         'type' => 'file',
        //     ],
        // ],
        // 'gallery' => [
        //     'gioi-thieu' => [
        //         "title_main_photo" => "Hình ảnh",
        //         "status_photo" => ["hienthi" => "Hiển thị"],
        //         "number_photo" => 3,
        //         "images_photo" => true,
        //         "name_photo" => true,
        //         "width_photo" => 500,
        //         "height_photo" => 340,
        //         "thumb_photo" => '500x340x1'
        //     ],
        // ],
        'name' => true,
        'desc' => false,
        'desc_cke' => false,
        'content' => true,
        'content_cke' => true,
        'seo' => true,
    ],
    'chinh-sach-dieu-khoan' => [
        'title_main' => "Chính sách - Điều khoản",
        'website' => [
            'title' => 'Chính sách - Điều khoản'
        ],
        'images' => [],
        'name' => false,
        'content' => true,
        'content_cke' => true,
        'seo' => false,
    ],
    'bao-mat-thong-tin' => [
        'title_main' => "Bảo mật thông tin",
        'website' => [
            'title' => 'Bảo mật thông tin'
        ],
        'images' => [],
        'name' => false,
        'content' => true,
        'content_cke' => true,
        'seo' => false,
    ],
    'quy-dinh-tao-don' => [
        'title_main' => "Quy định tạo đơn",
        'website' => [
            'title' => 'Quy định tạo đơn'
        ],
        'images' => [],
        'name' => false,
        'content' => true,
        'content_cke' => true,
        'seo' => false,
    ],
    'quy-dinh-khai-hang' => [
        'title_main' => "Quy định khai hàng",
        'website' => [
            'title' => 'Quy định khai hàng'
        ],
        'images' => [],
        'name' => false,
        'content' => true,
        'content_cke' => true,
        'seo' => false,
    ],
    'quy-dinh-them-tai' => [
        'title_main' => "Quy định thêm tải",
        'website' => [
            'title' => 'Quy định thêm tải'
        ],
        'images' => [],
        'name' => false,
        'content' => true,
        'content_cke' => true,
        'seo' => false,
    ],
    'lien-he' => [
        'title_main' => "Liên hệ",
        'website' => [
            'title' => 'Liên hệ'
        ],
        'images' => [
            'photo' => [
                'title' =>  'Hình ảnh',
                'width' => '300',
                'height' => '300',
                'thumb' => '300x300x1'
            ]
        ],
        'name' => true,
        'content' => true,
        'content_cke' => true,
        'seo' => true,
    ],
    'footer' => [
        'title_main' => "Footer",
        'images' => [
            'photo' => [
                'title' =>  'Hình ảnh',
                'width' => '300',
                'height' => '275',
                'thumb' => '300x275x2'
            ]
        ],
        'name' => true,
        'desc' => false,
        'content' => true,
        'content_cke' => true,
    ]
];
