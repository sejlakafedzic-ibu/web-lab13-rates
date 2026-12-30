<?php
use App\Converter;
use App\FrankfurterClient;

require __DIR__ . '/../../vendor/autoload.php';
header('Content-Type: application/json');

$amount = filter_var($_GET['amount'] ?? 100, FILTER_VALIDATE_FLOAT);
$target = $_GET['to'] ?? 'USD';
if ($amount === false || $amount < 0.01 || $amount > 1000000 || !in_array($target, Converter::CURRENCIES, true)) {
    http_response_code(400);
    echo json_encode(['error' => 'Choose a supported currency and an amount between 0.01 and 1,000,000 EUR.']);
    exit;
}

try {
    $result = Converter::convert((new FrankfurterClient())->latest(), $amount, $target);
    if ($result === null) {
        throw new RuntimeException('Missing rate');
    }
    echo json_encode($result);
} catch (RuntimeException $e) {
    http_response_code(502);
    echo json_encode(['error' => 'Rates unavailable. Please try again later.']);
}
