<?php
declare(strict_types=1);

namespace App;

final class HolidayClient
{
    public function fetch(string $countryCode, int $year): array
    {
        $url = sprintf('https://date.nager.at/api/v3/PublicHolidays/%d/%s', $year, rawurlencode(strtoupper($countryCode)));
        $context = stream_context_create(['http' => ['timeout' => 8, 'header' => "Accept: application/json\r\n"]]);
        $body = @file_get_contents($url, false, $context);
        if ($body === false) {
            throw new \RuntimeException('Holiday service is unavailable. Please try again.');
        }
        $decoded = json_decode($body, true);
        if (!is_array($decoded) || !array_is_list($decoded)) {
            throw new \InvalidArgumentException('No holiday data was found for that country and year.');
        }
        return $decoded;
    }
}
