<?php

namespace App\Jobs;

use App\Models\CurrencyRate;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class RefreshExchangeRates implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function handle(): void
    {
        try {
            $response = Http::timeout(10)->get('https://api.exchangerate-api.com/v4/latest/XOF');
            
            if ($response->successful()) {
                $rates = $response->json()['rates'] ?? [];
                
                // Cache the full rates array for 25 hours (overlap to prevent gaps)
                Cache::put('exchange_rates_xof', $rates, now()->addHours(25));
                
                // Also update the local CurrencyRate table as fallback
                foreach (['EUR', 'USD', 'GBP'] as $code) {
                    if (isset($rates[$code])) {
                        CurrencyRate::updateOrCreate(
                            ['code' => $code],
                            ['rate' => $rates[$code]]
                        );
                    }
                }
                
                Log::info('Exchange rates refreshed successfully.', ['rates_count' => count($rates)]);
            } else {
                Log::warning('Exchange rate API returned non-success status.', ['status' => $response->status()]);
            }
        } catch (\Exception $e) {
            Log::error('Failed to refresh exchange rates.', ['error' => $e->getMessage()]);
        }
    }
}
