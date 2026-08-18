<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TikTokShop extends Model
{
    protected $fillable = [
        'shop_id',
        'shop_cipher',
        'shop_name',

        'access_token',
        'refresh_token',

        'access_token_expire_in',
        'refresh_token_expire_in',

        'seller_name',
        'region',

        'raw_data',
    ];

    protected $casts = [
        'raw_data' => 'array',
    ];
}
