<?php
declare(strict_types=1);

require dirname(__DIR__, 2) . '/vendor/autoload.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

$name = trim((string) ($_GET['name'] ?? ''));
if ($name === '' || strlen($name) > 80) {
    http_response_code(400);
    echo json_encode(['error' => 'Enter a country name (1–80 characters).']);
    exit;
}

try {
    $country = App\Country::summarize((new App\CountryClient())->fetch($name));
    if ($country === null) {
        throw new InvalidArgumentException('No country matched that search.');
    }
    echo json_encode($country, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
} catch (InvalidArgumentException $error) {
    http_response_code(404);
    echo json_encode(['error' => $error->getMessage()]);
} catch (Throwable $error) {
    http_response_code(502);
    echo json_encode(['error' => 'Country service is unavailable. Please try again.']);
}
