<?php

namespace App\Support;

use App\Models\Currency;
use App\Models\SiteSetting;

class Money
{
    public static function code(): string
    {
        $default = SiteSetting::first()?->currency ?? 'INR';
        return session('currency', $default);
    }

    public static function format(float|int $amountInInr): string
    {
        $code = self::code();
        $cur = Currency::where('code',$code)->first();

        $symbol = $cur?->symbol ?: ($code === 'INR' ? '₹' : $code.' ');
        $rateToInr = (float)($cur?->rate_to_inr ?? 1);

        // amount stored in INR
        $converted = $rateToInr > 0 ? ($amountInInr / $rateToInr) : $amountInInr;

        $pretty = number_format($converted, 0, '.', ',');
        return $symbol . $pretty;
    }
}