<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Thông tin liên hệ của chủ shop
    |--------------------------------------------------------------------------
    |
    | Hiển thị ở trang Liên hệ (/lien-he) và chân trang. Điền trong .env:
    | CONTACT_ZALO là số điện thoại đăng ký Zalo của chủ shop,
    | CONTACT_FACEBOOK là đường dẫn trang Facebook (fanpage hoặc cá nhân),
    | CONTACT_EMAIL là Gmail của chủ shop.
    |
    */

    'zalo' => env('CONTACT_ZALO', '0867797713'),
    'facebook' => env('CONTACT_FACEBOOK', 'https://www.facebook.com/share/196ZDAm1xs/?mibextid=wwXIfr'),
    'instagram' => env('CONTACT_INSTAGRAM', 'https://www.instagram.com/_vujuy'),
    'tiktok' => env('CONTACT_TIKTOK', 'https://www.tiktok.com/@duduycutes1tg'),
    'email' => env('CONTACT_EMAIL', 'tvduy21112005@gmail.com'),
    'hotline' => env('CONTACT_HOTLINE', '0909 123 456'),
];
