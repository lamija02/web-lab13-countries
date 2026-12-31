<?php
declare(strict_types=1);

use App\Holiday;
use PHPUnit\Framework\TestCase;

final class HolidayTest extends TestCase
{
    public function testSummarizeKeepsUsefulHolidayFields(): void
    {
        $raw = [['date' => '2026-03-01', 'name' => 'Independence day', 'localName' => 'Dan nezavisnosti Bosne i Hercegovine', 'global' => false, 'counties' => ['BA-BIH']]];
        self::assertSame([
            'countryCode' => 'BA',
            'year' => 2026,
            'count' => 1,
            'holidays' => [['date' => '2026-03-01', 'name' => 'Independence day', 'localName' => 'Dan nezavisnosti Bosne i Hercegovine', 'global' => false]],
        ], Holiday::summarize($raw, 'ba', 2026));
    }

    public function testSummarizeHandlesEmptyAndMalformedRows(): void
    {
        $result = Holiday::summarize([['date' => 'not-a-date', 'name' => 'Bad row']], 'US', 2026);
        self::assertSame('US', $result['countryCode']);
        self::assertSame(2026, $result['year']);
        self::assertSame(0, $result['count']);
        self::assertSame([], $result['holidays']);
    }
}
