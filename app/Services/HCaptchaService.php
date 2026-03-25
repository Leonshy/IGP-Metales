<?php

namespace App\Services;

use App\Helpers\SettingsHelper;
use Illuminate\Support\Facades\Http;

class HCaptchaService
{
    public function verify(string $token): bool
    {
        $secretKey = SettingsHelper::hcaptchaSecretKey();

        if (empty($secretKey)) {
            return true; // Si no está configurado, omitir verificación
        }

        $response = Http::asForm()->post('https://hcaptcha.com/siteverify', [
            'secret' => $secretKey,
            'response' => $token,
        ]);

        return $response->successful() && $response->json('success') === true;
    }
}
