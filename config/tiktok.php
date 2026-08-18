<?php

return [

    'app_key' => env('TIKTOK_SHOP_APP_KEY'),

    'app_secret' => env('TIKTOK_SHOP_APP_SECRET'),

    'service_id' => env('TIKTOK_SHOP_SERVICE_ID'),

    'redirect_uri' => env(
        'TIKTOK_SHOP_REDIRECT_URI',
        'https://apitoktok.udumbara.my.id/api/tiktok/callback'
    ),

    'auth_base_url' => env(
        'TIKTOK_SHOP_AUTH_BASE_URL',
        'https://auth.tiktok-shops.com'
    ),

    'api_base_url' => env(
        'TIKTOK_SHOP_API_BASE_URL',
        'https://open-api.tiktokglobalshop.com'
    ),

];
