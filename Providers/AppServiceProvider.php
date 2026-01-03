<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Validator;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Custom reCAPTCHA validation
        Validator::extend('recaptcha', function ($attribute, $value, $parameters, $validator) {
            if (empty($value)) {
                return false;
            }

            $secretKey = config('services.recaptcha.secret_key');
            if (empty($secretKey)) {
                return true; // Skip validation if not configured
            }

            $response = file_get_contents("https://www.google.com/recaptcha/api/siteverify?secret={$secretKey}&response={$value}");
            $responseData = json_decode($response, true);

            return isset($responseData['success']) && $responseData['success'] === true;
        });
    }
}

