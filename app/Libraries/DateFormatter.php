<?php

namespace App\Libraries;

use DateTimeImmutable;
use DateTimeInterface;
use DateTimeZone;
use Throwable;

class DateFormatter
{
    /**
     * Parses and formats timestamps to Asia/Jakarta (UTC+7).
     * Supports SQLite DATETIME ("YYYY-MM-DD HH:MM:SS"), ISO-8601, DateTimeInterface, and epoch seconds/ms.
     *
     * @return array{datetime: string, label: string}
     */
    public function formatJakartaCommentTime(mixed $value = null): array
    {
        $utcTz     = new DateTimeZone('UTC');
        $jakartaTz = new DateTimeZone('Asia/Jakarta');
        $timestamp = null;

        if ($value instanceof DateTimeInterface) {
            $timestamp = DateTimeImmutable::createFromInterface($value);
        } elseif (is_int($value) || is_float($value)) {
            $seconds = $value > 9_999_999_999 ? (int) floor($value / 1000) : (int) $value;
            $timestamp = (new DateTimeImmutable('@' . $seconds))->setTimezone($utcTz);
        } elseif (is_string($value) && trim($value) !== '') {
            $str = trim($value);
            if (! str_contains($str, 'T') && str_contains($str, ' ')) {
                $str = str_replace(' ', 'T', $str) . 'Z';
            } elseif (str_contains($str, 'T') && ! str_ends_with($str, 'Z') && ! preg_match('/[+-]\d{2}:?\d{2}$/', $str)) {
                $str .= 'Z';
            }

            try {
                $timestamp = new DateTimeImmutable($str, $utcTz);
            } catch (Throwable) {
                $timestamp = null;
            }
        }

        if ($timestamp === null) {
            $timestamp = new DateTimeImmutable('now', $utcTz);
        }

        $utc     = $timestamp->setTimezone($utcTz);
        $jakarta = $timestamp->setTimezone($jakartaTz);

        return [
            'datetime' => $utc->format('Y-m-d\TH:i:s.000\Z'),
            'label'    => $jakarta->format('d M Y, H:i'),
        ];
    }
}
