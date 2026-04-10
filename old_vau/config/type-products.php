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
    'san-pham' => [
        'title_main' => "Sản Phẩm",
        'website' => [
            'type' => [
                'index' => 'object',
                'detail' => 'article'
            ],
            'title' => 'Sản Phẩm'
        ],
        'copy' => true,
        'tags' => false,
        'slug' => true,
        'status' => ["noibat" => "Nổi bật", "hienthi" => "Hiển thị"],
        'show_images' => true,
        // 'options2' => [
        //     'donvi' => [
        //         'title' => 'Đơn vị tính',
        //         'type' => 'text',
        //     ],
        // ],
        'images' => [
            'photo' => [
                'title' => 'Ảnh đại diện',
                'width' => '600',
                'height' => '600',
                'thumb' => '600x600x1'
            ],
        ],
        'gallery' => [
            'san-pham' => [
                "title_main_photo" => "Hình ảnh",
                "title_sub_photo" => "Hình ảnh",
                "status_photo" => ["hienthi" => "Hiển thị"],
                "number_photo" => 3,
                "images_photo" => true,
                "avatar_photo" => true,
                "name_photo" => true,
                "photo_width" => 600,
                "photo_height" => 600,
                "photo_thumb" => '600x600x1'
            ],
        ],
        // 'posts' => [
        //     'khuyen-mai-san-pham' => 'Khuyến mãi',
        //     'uu-dai-san-pham' => 'Ưu đãi',
        //     'ho-tro-san-pham' => 'Hỗ trợ',
        // ],
        // 'excel' => [
        //     'import' => [
        //         'title_main_excel' => "Import",
        //     ],
        //     'export' => [
        //         'title_main_excel' => "Export",
        //     ]
        // ],
        'view' => true,
        'comment' => true,
        'properties' => false,
        'code' => false,
        'regular_price' => true,
        'sale_price' => false,
        'discount' => false,
        'datePublish' => false,
        'name' => true,
        'desc' => true,
        'desc_cke' => false,
        'content' => true,
        'content_cke' => true,
        // 'parameter' => false,
        // 'parameter_cke' => false,
        // 'promotion' => false,
        // 'promotion_cke' => false,
        // 'incentives' => false,
        // 'incentives_cke' => false,
        'schema' => true,
        'seo' => true,
        'group' => false,
        'categories' => [
            'list' => [
                'title_main_categories' => "Danh mục cấp 1",
                // 'images' => [
                //     'photo' => [
                //         'title' => 'Ảnh đại diện',
                //         'width' => '600',
                //         'height' => '600',
                //         'thumb' => '600x600x2'
                //     ],
                // ],
                'copy_categories' => true,
                'show_images_categories' => false,
                'slug_categories' => true,
                'status_categories' => ["hienthi" => "Hiển thị"],
                'gallery_categories' => [],
                'name_categories' => true,
                'desc_categories' => false,
                'desc_categories_cke' => false,
                'content_categories' => false,
                'content_categories_cke' => false,
                'seo_categories' => true,
            ],
            'cat' => [
                'title_main_categories' => "Danh mục cấp 2",
                'copy_categories' => true,
                'slug_categories' => true,
                'status_categories' => ["hienthi" => "Hiển thị"],
                'gallery_categories' => [],
                'name_categories' => true,
                'desc_categories' => false,
                'desc_categories_cke' => false,
                'content_categories' => false,
                'content_categories_cke' => false,
                'seo_categories' => true,
            ],
            // 'item' => [
            //     'title_main_categories' => "Danh mục cấp 3",
            //     'copy_categories' => true,
            //     'slug_categories' => true,
            //     'status_categories' => ["hienthi" => "Hiển thị"],
            //     'gallery_categories' => [],
            //     'name_categories' => true,
            //     'desc_categories' => false,
            //     'desc_categories_cke' => false,
            //     'content_categories' => false,
            //     'content_categories_cke' => false,
            //     'seo_categories' => true,
            // ]
        ],
        // 'brand' => [
        //     'title_main_brand' => "Danh mục hãng",
        //     'images' => [
        //         'photo' => [
        //             'title' => 'Ảnh đại diện',
        //             'width' => '500',
        //             'height' => '500',
        //             'thumb' => '500x500x1'
        //         ],
        //         'icon' => [
        //             'title' => 'Ảnh đại diện',
        //             'width' => '25',
        //             'height' => '25',
        //             'thumb' => '25x25x1'
        //         ]
        //     ],
        //     'copy_brand' => false,
        //     'show_images_brand' => true,
        //     'slug_brand' => true,
        //     'status_brand' => ["hienthi" => "Hiển thị", "noibat" => "Nổi bật"],
        //     'name_brand' => true,
        //     'desc_brand' => true,
        //     'desc_brand_cke' => false,
        //     'content_brand' => false,
        //     'content_brand_cke' => false,
        //     'seo_brand' => true
        // ]
    ]
];
