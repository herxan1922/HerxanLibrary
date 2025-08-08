<?php

namespace App\Services;

use Vonage\Client;
use Vonage\Client\Credentials\Basic;
use Vonage\SMS\Message\SMS;

class VonageService
{
    protected $client;

    public function __construct()
    {
        $credentials = new Basic(
            config('services.vonage.key'),
            config('services.vonage.secret')
        );

        $this->client = new Client($credentials);
    }

    public function sendOTP(string $to, string $otp): bool
    {
        $from = config('services.vonage.from', 'LaravelOTP');

        $response = $this->client->sms()->send(
            new SMS($to, $from, "Kode verifikasi Anda: $otp")
        );

        $message = $response->getResponseData()['messages'][0];

        return $message['status'] === '0';
    }
}
