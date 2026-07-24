<?php

namespace App\Services;

use App\Models\CurrencyRate;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ExchangeRateService
{
    /**
     * Get exchange rate from XOF to the target currency.
     * Priority: Cache > DB > Hardcoded fallback.
     */
    public function getRate(string $currency): float
    {
        if ($currency === 'FCFA' || $currency === 'XOF') {
            return 1.0;
        }

        // 1. Try cache first (set by the daily RefreshExchangeRates job)
        $cachedRates = Cache::get('exchange_rates_xof');
        if ($cachedRates && isset($cachedRates[$currency])) {
            return (float) $cachedRates[$currency];
        }

        // 2. Fallback to DB
        $rateRecord = CurrencyRate::where('code', $currency)->first();
        if ($rateRecord) {
            return (float) $rateRecord->rate;
        }

        // 3. Hardcoded fallback for critical currencies
        return match ($currency) {
            'EUR' => 1 / 655.957,
            'USD' => 1 / 600,
            default => 1.0,
        };
    }
}
