<?php
declare(strict_types=1);

use App\Country;
use PHPUnit\Framework\TestCase;

final class CountryTest extends TestCase
{
    public function testSummarizeReturnsCountryFacts(): void
    {
        $raw = [[
            'name' => ['common' => 'Bosnia and Herzegovina'],
            'capital' => ['Sarajevo'],
            'population' => 3233526,
            'region' => 'Europe',
            'flags' => ['svg' => 'https://example.test/ba.svg'],
        ]];
        self::assertSame([
            'name' => 'Bosnia and Herzegovina',
            'capital' => 'Sarajevo',
            'population' => 3233526,
            'region' => 'Europe',
            'flag' => 'https://example.test/ba.svg',
        ], Country::summarize($raw));
    }

    public function testSummarizeHandlesMissingOptionalFields(): void
    {
        $raw = [['name' => ['common' => 'Atlantis']]];
        self::assertSame([
            'name' => 'Atlantis',
            'capital' => 'No capital listed',
            'population' => 0,
            'region' => 'Unknown',
            'flag' => '',
        ], Country::summarize($raw));
    }

    public function testSummarizeReturnsNullForEmptyOrInvalidResult(): void
    {
        self::assertNull(Country::summarize([]));
        self::assertNull(Country::summarize([['population' => 12]]));
    }
}
