<?php
declare(strict_types=1);

namespace App;

final class Country
{
    /** @param list<array<string,mixed>> $rows
     *  @return array{name:string,capital:string,population:int,region:string,flag:string}|null
     */
    public static function summarize(array $rows): ?array
    {
        $row = $rows[0] ?? null;
        if (!is_array($row) || !isset($row['name']['common']) || !is_string($row['name']['common'])) {
            return null;
        }
        $capital = $row['capital'][0] ?? 'No capital listed';
        return [
            'name' => $row['name']['common'],
            'capital' => is_string($capital) ? $capital : 'No capital listed',
            'population' => is_numeric($row['population'] ?? null) ? (int) $row['population'] : 0,
            'region' => is_string($row['region'] ?? null) ? $row['region'] : 'Unknown',
            'flag' => is_string($row['flags']['svg'] ?? null) ? $row['flags']['svg'] : '',
        ];
    }
}
