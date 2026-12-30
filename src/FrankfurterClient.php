<?php
namespace App;

final class FrankfurterClient
{
    public function latest(): array
    {
        $context = stream_context_create(['http' => ['timeout' => 8]]);
        $body = @file_get_contents('https://api.frankfurter.dev/v1/latest?base=EUR', false, $context);
        $data = $body === false ? null : json_decode($body, true);
        if (!is_array($data)) {
            throw new \RuntimeException('Frankfurter unavailable');
        }
        return $data;
    }
}
