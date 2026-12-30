<?php
namespace Tests;

use App\Converter;
use PHPUnit\Framework\TestCase;

final class ConverterTest extends TestCase
{
    public function test_converts_and_rounds_to_two_decimals(): void
    {
        $raw = ['base' => 'EUR', 'date' => '2026-01-12', 'rates' => ['USD' => 1.1234]];
        $this->assertSame([
            'currency' => 'USD',
            'amount' => 11.23,
            'rate' => 1.1234,
            'date' => '2026-01-12',
        ], Converter::convert($raw, 10, 'USD'));
    }

    public function test_missing_rate_returns_null(): void
    {
        $this->assertNull(Converter::convert(['base' => 'EUR', 'rates' => []], 10, 'CHF'));
    }

    public function test_rejects_wrong_base(): void
    {
        $raw = ['base' => 'GBP', 'rates' => ['USD' => 1.25]];
        $this->assertNull(Converter::convert($raw, 10, 'USD'));
    }
}
