<?php
namespace App;

final class Converter
{
    public const CURRENCIES = ['USD', 'GBP', 'CHF', 'JPY', 'TRY'];

    public static function convert(array $data, float $euros, string $target): ?array
    {
        $rate = $data['rates'][$target] ?? null;
        if (($data['base'] ?? null) !== 'EUR' || !is_numeric($rate) || $rate <= 0) {
            return null;
        }

        return [
            'currency' => $target,
            'amount' => round($euros * $rate, 2),
            'rate' => (float) $rate,
            'date' => $data['date'] ?? null,
        ];
    }
}
