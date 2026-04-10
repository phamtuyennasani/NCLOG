<?php
return [
    'gateway' => env('DEFAULT_GATEWAY', 'VNPay'),
    'defaults' => [
        'testMode' => env('DEFAULT_TESTMODE', false),
    ],
    'gateways' => [
        'MoMoAIO' => [
            'driver' => 'MoMo_AllInOne',
            'options' => [
                'accessKey' => '4hHflqg7eHNvsg75',
                'secretKey' => 'jtMY1mym9PLz8WKPSmq1JJYME0sJOI8p',
                'partnerCode' => 'MOMO1BQZ20221222_TEST',
                'testMode' => true,
            ],
        ],
        'MoMoQRCode' => [
            'driver' => 'MoMo_QRCode',
            'options' => [
                'accessKey' => '',
                'secretKey' => '',
                'partnerCode' => '',
                'testMode' => false,
            ],
        ],
        'OnePayDomestic' => [
            'driver' => 'OnePay_Domestic',
            'vpc_Version' => 2,
            'options' => [
                'vpcMerchant' => 'ONEPAY',
                'vpcAccessCode' => 'D67341C2',
                'vpcHashKey' => 'A3EFDFABA8653DF2342E8DAC29B51AF0',
                'testMode' => true,
            ],
        ],
        'OnePayInternational' => [
            'driver' => 'OnePay_International',
            'vpc_Version' => 2,
            'options' => [
                'vpcMerchant' => 'TESTONEPAY',
                'vpcAccessCode' => '6BEB2546',
                'vpcHashKey' => '6D0870CDE5F24F34F3915FB0045120DB',
                'testMode' => true,
            ],
        ],
        'Payoo' => [
          'driver' => 'Payoo',
           'options' => [
                'apiUsername' => '',
                'secretKey' => '',
                'shopId' => '',
                'shopTitle' => '',
                'shopDomain' =>'',
                'testMode' => true,
            ],
        ],
        'VTCPay' => [
            'driver' => 'VTCPay',
            'options' => [
                'websiteId' => '199731',
                'securityCode' => 'NgocLoi*1234567891012',
                'testMode' => true,
            ],
        ],
        'VNPay' => [
            'driver' => 'VNPay',
            'vnp_Version' => '2.1.0',
            'options' => [
                'vnp_TmnCode' => 'QCZROAT6',
                'vnp_HashSecret' => '3WVX0S2C9R41NZGUIFGYA2CH06G5WWCZ',
                'testMode' => true,
            ],
        ],
    ],
];