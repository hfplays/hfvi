<?php

namespace Tests\Unit;

use App\Libraries\TextFormatter;
use PHPUnit\Framework\TestCase;

final class TextFormatterTest extends TestCase
{
    public function testFormatsMarkdownBoldAndEscapesHtml(): void
    {
        $formatter = new TextFormatter();

        $this->assertSame(
            'Install <strong>ReVIctory</strong> &lt;script&gt;alert(1)&lt;/script&gt;',
            $formatter->formatBoldText('Install **ReVIctory** <script>alert(1)</script>')
        );
        $this->assertSame('Plain text &amp; &quot;quotes&quot; &#39;single&#39;', $formatter->formatBoldText('Plain text & "quotes" \'single\''));
        $this->assertSame('', $formatter->formatBoldText(null));
        $this->assertSame('', $formatter->formatBoldText(12345));
    }
}
