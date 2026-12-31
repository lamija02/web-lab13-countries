<?php
declare(strict_types=1);

namespace App;

final class Holiday
{
    /** @param list<array<string,mixed>> $rows
     *  @return array{countryCode:string,year:int,count:int,holidays:list<array{date:string,name:string,localName:string,global:bool}>}
     */
    public static function summarize(array $rows, string $countryCode, int $year): array
    {
        $holidays = [];
        foreach ($rows as $row) {
            if (!is_array($row) || !is_string($row['date'] ?? null) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $row['date'])) {
                continue;
            }
            $name = $row['name'] ?? '';
            $localName = $row['localName'] ?? $name;
            if (!is_string($name) || !is_string($localName)) {
                continue;
            }
            $holidays[] = ['date' => $row['date'], 'name' => $name, 'localName' => $localName, 'global' => (bool) ($row['global'] ?? false)];
        }
        return ['countryCode' => strtoupper($countryCode), 'year' => $year, 'count' => count($holidays), 'holidays' => $holidays];
    }
}
