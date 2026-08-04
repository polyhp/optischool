<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class OptiComService
{
    /**
     * Get the headers required for OptiCom API.
     */
    protected static function getHeaders(): array
    {
        return [
            'X-API-Key' => config('services.opticom.api_key', env('OPTI_API_KEY', 'OPTISCHOOL')),
            'X-API-Secret' => config('services.opticom.api_secret', env('OPTI_API_SECRET')),
            'Accept' => 'application/json',
        ];
    }

    /**
     * Get the base URL of the OptiCom platform.
     */
    protected static function getBaseUrl(): string
    {
        return rtrim(config('services.opticom.base_url', env('OPTI_BASE_URL', 'http://localhost:8000')), '/');
    }

    /**
     * Normalize the sale payload before sending it to OptiCom.
     */
    protected static function normalizeSalePayload(array $data): array
    {
        $payload = array_merge([
            'reference' => null,
            'referral_code' => null,
            'montant' => 0,
            'date' => now()->toDateTimeString(),
            'client_nom' => null,
            'client_email' => null,
            'payment_method' => 'unknown',
            'sale_type' => 'subscription',
            'application' => config('services.opticom.application', env('OPTI_API_KEY', 'OPTISCHOOL')),
        ], $data);

        $payload['application'] = $payload['application'] ?: config('services.opticom.application', env('OPTI_API_KEY', 'OPTISCHOOL'));

        if (!empty($payload['school_id'])) {
            $payload['ecole_id'] = $payload['school_id'];
        }

        return $payload;
    }

    /**
     * Validate a commercial's referral code.
     */
    public static function validateReferral(string $code)
    {
        try {
            $response = Http::withHeaders(self::getHeaders())
                ->timeout((int) config('services.opticom.timeout', 20))
                ->connectTimeout(5)
                ->acceptJson()
                ->get(self::getBaseUrl() . '/api/v1/referral/validate', [
                    'code' => $code
                ]);

            if ($response->successful()) {
                return $response->json();
            }

            Log::warning('OptiCom validation failed response: ' . $response->status() . ' - ' . $response->body());
        } catch (\Exception $e) {
            Log::error('OptiCom validateReferral error: ' . $e->getMessage());
        }

        return ['valid' => false, 'message' => 'Erreur de communication avec OptiCom'];
    }

    /**
     * Register a new sale/payment on OptiCom.
     */
    public static function registerSale(array $data)
    {
        $payload = self::normalizeSalePayload($data);

        try {
            $response = Http::withHeaders(self::getHeaders())
                ->timeout((int) config('services.opticom.timeout', 20))
                ->connectTimeout(5)
                ->acceptJson()
                ->asForm()
                ->post(self::getBaseUrl() . '/api/v1/sales', $payload);

            if ($response->successful()) {
                return $response->json();
            }

            $body = $response->body();
            $message = 'OptiCom sale registration failed response: ' . $response->status() . ' - ' . $body;
            Log::warning($message);

            throw new \RuntimeException($message);
        } catch (\Exception $e) {
            Log::error('OptiCom registerSale error: ' . $e->getMessage());
            throw $e;
        }
    }
}
