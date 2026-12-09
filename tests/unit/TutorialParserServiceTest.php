<?php

namespace Tests\Unit;

use App\Libraries\TutorialParserService;
use PHPUnit\Framework\TestCase;

final class TutorialParserServiceTest extends TestCase
{
    public function testParsesHeadingsCodeBlocksAndSafeImages(): void
    {
        $parser   = new TutorialParserService();
        $markdown = "# Step One\nInstall files cleanly.\n\n```bash\necho \"hello\"\n```\n\n![Safe](https://example.com/pic.png)\n![Blocked](javascript:alert(1))";
        $sections = $parser->parseSections($markdown);

        $this->assertCount(1, $sections);
        $this->assertSame('section-1', $sections[0]['id']);
        $this->assertSame('Step One', $sections[0]['title']);

        $types = array_column($sections[0]['blocks'], 'type');
        $this->assertContains('text', $types);
        $this->assertContains('code', $types);
        $this->assertContains('image', $types);
    }
}
