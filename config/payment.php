<?php

return [
    'bank' => [
        // Tài khoản NHẬN tiền mặc định của shop, dùng để tự sinh mã VietQR
        // cho từng đơn hàng. Nếu file .env có BANK_* thì .env được ưu tiên;
        // để trống trong .env vẫn dùng các giá trị mặc định này.
        'bank_id' => env('BANK_ID') ?: 'MB',
        'account_no' => env('BANK_ACCOUNT_NO') ?: '0867797713',
        'account_name' => env('BANK_ACCOUNT_NAME') ?: 'TRAN VU DUY',
        'template' => env('BANK_QR_TEMPLATE') ?: 'compact2',
    ],
];
