<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;

class WhatsAppService
{
    /**
     * Send WhatsApp message.
     * 
     * @param string $phone_number The recipient's phone number
     * @param string $message The message text
     * @return bool
     */
    public function sendMessage(string $phone_number, string $message): bool
    {
        $apiUrl = config('services.whatsapp.url');
        $apiKey = config('services.whatsapp.key');

        // If no API URL/Key is configured, just mock it to the logger.
        if (empty($apiUrl) || empty($apiKey)) {
            Log::info("--- [MOCK WHATSAPP MESSAGE] ---");
            Log::info("To: {$phone_number}");
            Log::info("Message: \n{$message}");
            Log::info("-------------------------------");
            return true;
        }

        try {
            // Example using a generic HTTP POST format (adjust according to the specific vendor e.g., Fonnte/Wablas)
            $response = Http::withHeaders([
                'Authorization' => $apiKey,
            ])->post($apiUrl, [
                'target' => $phone_number,
                'message' => $message,
            ]);

            if ($response->successful()) {
                return true;
            } else {
                Log::error("WhatsApp API Error: " . $response->body());
                return false;
            }
        } catch (\Exception $e) {
            Log::error("WhatsApp API Exception: " . $e->getMessage());
            return false;
        }
    }
}
