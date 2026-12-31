<?php
declare(strict_types=1);

require dirname(__DIR__, 2) . '/vendor/autoload.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

$countryCode = strtoupper(trim((string) ($_GET['country'] ?? '')));
$year = filter_var($_GET['year'] ?? date('Y'), FILTER_VALIDATE_INT);
if (!preg_match('/^[A-Z]{2}$/', $countryCode) || $year === false || $year < 2000 || $year > 2100) {
    http_response_code(400);
    echo json_encode(['error' => 'Enter a two-letter country code and a year from 2000 to 2100.']);
    exit;
}

try {
    $data = (new App\HolidayClient())->fetch($countryCode, $year);
    echo json_encode(App\Holiday::summarize($data, $countryCode, $year), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
} catch (InvalidArgumentException $error) {
    http_response_code(404);
    echo json_encode(['error' => $error->getMessage()]);
} catch (Throwable $error) {
    http_response_code(502);
    echo json_encode(['error' => 'Holiday service is unavailable. Please try again.']);
}
