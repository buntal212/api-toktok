<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\TikTokShop;
use App\Services\TikTokShopService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Throwable;

class TikTokAuthController extends Controller
{
     public function authorize()
    {
        $state = Str::random(40);

        session([
            'tiktok_oauth_state' => $state,
        ]);

        $url = 'https://partner.tiktokshop.com/open/authorize?' . http_build_query([
            'service_id' => config('tiktok.app_key'),
            'state' => $state,
        ]);

        return redirect()->away($url);
    }

    public function callback(
        Request $request,
        TikTokShopService $tiktok
    ) {
        if ($request->filled('error')) {
            return response()->json([
                'success' => false,
                'message' => 'Otorisasi TikTok ditolak.',
                'error' => $request->error,
            ], 400);
        }

        $request->validate([
            'code' => ['required', 'string'],
        ]);

        try {
            $token = $tiktok->getAccessToken(
                $request->string('code')->toString()
            );

            $shop = TikTokShop::updateOrCreate(
                [
                    'seller_name' => $token['seller_name'] ?? $token['open_id'] ?? 'tiktok',
                ],
                [
                    'access_token' => $token['access_token'],
                    'refresh_token' => $token['refresh_token'],
                    'access_token_expire_in' => $token['access_token_expire_in'] ?? null,
                    'refresh_token_expire_in' => $token['refresh_token_expire_in'] ?? null,
                    'raw_data' => $token,
                ]
            );

            return response()->json([
                'success' => true,
                'message' => 'TikTok Shop berhasil diotorisasi.',
                'shop' => $shop->id,
            ]);

        } catch (Throwable $e) {

            report($e);

            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }
}
