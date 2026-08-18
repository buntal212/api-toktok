<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class TikTokShopService
{
    public function getAccessToken(string $authCode): array
    {
        $response = Http::get(
            'https://auth.tiktok-shops.com/api/v2/token/get',
            [
                'app_key' => config('tiktok.app_key'),
                'app_secret' => config('tiktok.app_secret'),
                'auth_code' => $authCode,
                'grant_type' => 'authorized_code',
            ]
        );

        if ($response->failed()) {
            throw new RuntimeException(
                'Gagal mengambil TikTok access token: ' . $response->body()
            );
        }

        $result = $response->json();

        if (($result['code'] ?? -1) !== 0) {
            throw new RuntimeException(
                $result['message'] ?? 'TikTok token request gagal.'
            );
        }

        return $result['data'] ?? [];
    }
}
