<?php 
namespace App\Services;
use Illuminate\Support\Facades\Http;
class WhatsAppService
{
    protected $defaultCountryCode = '20';
    public function sendMessage(string $to, string $text): array
    {
        $response = Http::withToken(config('services.wasender.api_key'))
            ->post(config('services.wasender.url'), [
                'to' => $this->formatPhoneNumber($to),
                'text' => $text,
            ]);

        if ($response->successful()) {
            return [
                'status' => true,
                'response' => $response->json(),
            ];
        }

        \Log::error('WhatsApp message failed', [
            'response' => $response->body(),
            'to' => $to,
            'text' => $text,
        ]);

        return [
            'status' => false,
            'error' => $response->body(),
        ];
    }

    // make methgod to  handle phone number formatting to international format
    public function formatPhoneNumber(string $phone): string
    {
        $digits = preg_replace('/\D/', '', $phone);

        // Egypt case: 01xxxxxxxxx → 201xxxxxxxxx
        if (str_starts_with($digits, '0')) {
            return $this->defaultCountryCode . substr($digits, 1);
        }

        return $digits;
    }
}