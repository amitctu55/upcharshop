<?php

return [
    'company_name'       => env('UPCHAR_COMPANY_NAME', 'Workboat Media Private Limited'),
    'brand_name'         => env('UPCHAR_BRAND_NAME', 'upchar.shop'),
    'base_domain'        => env('APP_DOMAIN', parse_url(env('APP_URL', 'https://upchar.shop'), PHP_URL_HOST) ?: 'upchar.shop'),
    'cin'                => env('UPCHAR_CIN', 'U80302UP2019PTC120912'),
    'onboarding_phone'   => env('UPCHAR_PHONE', '+91 7607777883'),
    'onboarding_email'   => env('UPCHAR_EMAIL', 'workboatmedia@gmail.com'),

    'hospital_store_url'       => env('HOSPITAL_STORE_URL', '/'),
    'hospital_public_url'      => env('HOSPITAL_PUBLIC_URL', 'http://localhost/hp/public/'),
    'hospital_admin_login_url' => env('HOSPITAL_ADMIN_LOGIN_URL', '/admin/login'),

    'pharmacy_store_url'       => env('PHARMACY_STORE_URL', '/pharmacy'),
    'pharmacy_demo_url'        => env('PHARMACY_DEMO_URL', '/demo'),
    'pharmacy_admin_login_url' => env('PHARMACY_ADMIN_LOGIN_URL', '/pharmacy-admin/login'),
    'enable_demo_autofill'     => env('ENABLE_DEMO_AUTOFILL', false),
];
