<?php

namespace App\Libraries;

class TutorialParserService
{
    /**
     * Parses tutorial markdown-lite content into structured sections with headings,
     * fenced code blocks, HTTPS/relative images, and text paragraphs.
     *
     * @return list<array{id: string, title: string, blocks: list<array{type: string, text: string, alt?: string}>}>
     */
    public function parseSections(string $rawContent): array
    {
        $content  = (string) preg_replace('/\r\n?/', "\n", $rawContent);
        $rawParts = preg_split('/\n(?=#{1,3}\s)/', $content) ?: [$content];

        $sections = [];
        foreach ($rawParts as $index => $section) {
            $title = '';
            $body  = trim($section);

            if (preg_match('/^(#{1,3})\s+(.+?)(?:\n([\s\S]*))?$/', $section, $match) === 1) {
                $title = trim($match[2]);
                $body  = isset($match[3]) ? trim($match[3]) : '';
            }

            $rawBlocks = preg_split(
                '/(```[A-Za-z0-9_-]*\n[\s\S]*?```|!\[[^\]]*\]\([^)]+\))/',
                $body,
                -1,
                PREG_SPLIT_DELIM_CAPTURE | PREG_SPLIT_NO_EMPTY
            ) ?: [];

            $blocks = [];
            foreach ($rawBlocks as $block) {
                if (preg_match('/^```[A-Za-z0-9_-]*\n([\s\S]*?)```$/', $block, $codeMatch) === 1) {
                    $blocks[] = [
                        'type' => 'code',
                        'text' => (string) preg_replace('/\n$/', '', $codeMatch[1]),
                    ];
                    continue;
                }

                if (preg_match('/^!\[([^\]]*)\]\(([^)]+)\)$/', $block, $imgMatch) === 1) {
                    $imageUrl     = trim($imgMatch[2]);
                    $safeImageUrl = '';

                    if (str_starts_with($imageUrl, '/') && ! str_starts_with($imageUrl, '//')) {
                        $safeImageUrl = $imageUrl;
                    } else {
                        $parsed = @parse_url($imageUrl);
                        if (is_array($parsed) && strtolower((string) ($parsed['scheme'] ?? '')) === 'https') {
                            $safeImageUrl = $imageUrl;
                        }
                    }

                    if ($safeImageUrl !== '') {
                        $blocks[] = [
                            'type' => 'image',
                            'text' => $safeImageUrl,
                            'alt'  => mb_substr($imgMatch[1], 0, 250),
                        ];
                        continue;
                    }
                }

                $blocks[] = [
                    'type' => 'text',
                    'text' => $block,
                ];
            }

            if ($title !== '' || $blocks !== []) {
                $sections[] = [
                    'id'     => 'section-' . ($index + 1),
                    'title'  => $title,
                    'blocks' => $blocks,
                ];
            }
        }

        return $sections;
    }
}
