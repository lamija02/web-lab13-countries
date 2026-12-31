<?php
declare(strict_types=1);

namespace App;

final class CountryService
{
    public static function summarize(array $rows): ?array
    {
        return Country::summarize($rows);
    }
}
