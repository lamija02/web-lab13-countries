<?php
declare(strict_types=1);

namespace App;

final class CountryClient
{
    public function fetch(string $name): array
    {
        $url = 'https://restcountries.com/v3.1/name/' . rawurlencode($name) . '?fields=name,capital,population,region,flags';
        $context = stream_context_create(['http' => ['timeout' => 8, 'header' => "Accept: application/json\r\n"]]);
        $body = @file_get_contents($url, false, $context);
        if ($body === false) {
            throw new \RuntimeException('Country service is unavailable. Please try again.');
        }
        $decoded = json_decode($body, true);
        if (!is_array($decoded) || isset($decoded['status'])) {
            throw new \InvalidArgumentException('No country matched that search.');
        }
        return $decoded;
    }
}
