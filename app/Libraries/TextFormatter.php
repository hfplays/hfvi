<?php

namespace App\Libraries;

class TextFormatter
{
    public function formatBoldText(mixed $value): string
    {
        $text = is_string($value) ? $value : '';
        $escaped = strtr($text, [
            '&' => '&amp;',
            '<' => '&lt;',
            '>' => '&gt;',
            '"' => '&quot;',
            "'" => '&#39;',
        ]);

        return (string) preg_replace('/\*\*([\s\S]+?)\*\*/', '<strong>$1</strong>', $escaped);
    }
}
