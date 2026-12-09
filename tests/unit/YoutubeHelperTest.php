<?php

namespace Tests\Unit;

use App\Libraries\YoutubeHelper;
use PHPUnit\Framework\TestCase;

final class YoutubeHelperTest extends TestCase
{
    public function testExtractsVideoIdFromSupportedYoutubeUrls(): void
    {
        $yt = new YoutubeHelper();

        $this->assertSame('dQw4w9WgXcQ', $yt->getYoutubeVideoId('https://www.youtube.com/watch?v=dQw4w9WgXcQ'));
        $this->assertSame('dQw4w9WgXcQ', $yt->getYoutubeVideoId('https://youtu.be/dQw4w9WgXcQ'));
        $this->assertSame('dQw4w9WgXcQ', $yt->getYoutubeVideoId('https://www.youtube.com/shorts/dQw4w9WgXcQ'));
        $this->assertSame('dQw4w9WgXcQ', $yt->getYoutubeVideoId('https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ'));
    }

    public function testRejectsInsecureOrUnsupportedYoutubeUrls(): void
    {
        $yt = new YoutubeHelper();

        $this->assertSame('', $yt->getYoutubeVideoId('http://www.youtube.com/watch?v=dQw4w9WgXcQ'));
        $this->assertSame('', $yt->getYoutubeVideoId('https://evil.example/watch?v=dQw4w9WgXcQ'));
        $this->assertSame('', $yt->getYoutubeVideoId('https://www.youtube.com/watch?v=invalid'));
        $this->assertSame('', $yt->getYoutubeVideoId(''));
        $this->assertSame('', $yt->getYoutubeVideoId(null));
    }
}
