<?php

use Illuminate\Support\Number;

if (! function_exists('money')) {
    function money(int|float $amount, string $currency = 'USD', ?string $locale = null): string
    {
        return Number::currency($amount, in: $currency, locale: $locale);
    }
}