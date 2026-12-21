<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;

/**
 * POST /antrean/reset (tantangan Azure K05).
 * Dipanggil Azure Functions Timer trigger pukul 00.00 WIB.
 * Wajib header X-Reset-Token yang sama dengan ANTRISEHAT_RESET_TOKEN.
 */
class ResetAntreanController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $token = config('antrisehat.reset_token');

        if (! $token || ! hash_equals($token, (string) $request->header('X-Reset-Token'))) {
            return response()->json(['status' => 'unauthorized'], 401);
        }

        Artisan::call('antrean:reset');

        return response()->json([
            'status' => 'ok',
            'output' => trim(Artisan::output()),
        ]);
    }
}
