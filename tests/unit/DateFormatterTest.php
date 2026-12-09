<?php

namespace Tests\Unit;

use App\Libraries\DateFormatter;
use PHPUnit\Framework\TestCase;

final class DateFormatterTest extends TestCase
{
    public function testFormatsSqliteDatetimeIntoUtcIsoAndJakartaLabel(): void
    {
        $formatter = new DateFormatter();
        $result    = $formatter->formatJakartaCommentTime('2026-12-06 05:30:00');

        $this->assertSame('2026-12-06T05:30:00.000Z', $result['datetime']);
        $this->assertSame('06 Dec 2026, 12:30', $result['label']);
    }
}
