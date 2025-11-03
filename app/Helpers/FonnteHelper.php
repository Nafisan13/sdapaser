<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Http;

class FonnteHelper
{
    public static function sendMessage($target, $message)
    {
        $response = Http::withHeaders([
            'Authorization' => env('FONNTE_API_KEY'),
        ])->asForm()->post('https://api.fonnte.com/send', [
            'target' => $target,
            'message' => $message,
        ]);

        return $response->json();
    }
}