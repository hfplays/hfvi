<?php

use App\Libraries\DateFormatter;
use App\Libraries\TextFormatter;
use App\Libraries\YoutubeHelper;
use App\Models\ContactMessageModel;
use App\Models\LauncherCommentModel;
use App\Models\LauncherCommentReportModel;

if (! function_exists('format_bold_text')) {
    function format_bold_text(mixed $value): string
    {
        static $formatter = null;
        if ($formatter === null) {
            $formatter = new TextFormatter();
        }

        return $formatter->formatBoldText($value);
    }
}

if (! function_exists('format_jakarta_comment_time')) {
    /**
     * @return array{datetime: string, label: string}
     */
    function format_jakarta_comment_time(mixed $value = null): array
    {
        static $dateFormatter = null;
        if ($dateFormatter === null) {
            $dateFormatter = new DateFormatter();
        }

        return $dateFormatter->formatJakartaCommentTime($value);
    }
}

if (! function_exists('youtube_video_id')) {
    function youtube_video_id(?string $rawUrl): string
    {
        static $yt = null;
        if ($yt === null) {
            $yt = new YoutubeHelper();
        }

        return $yt->getYoutubeVideoId($rawUrl);
    }
}

if (! function_exists('hfvi_admin_nav_counts')) {
    /**
     * @return array{messageCount: int, unreadMessagesCount: int, commentCount: int, launcherReportCount: int}
     */
    function hfvi_admin_nav_counts(): array
    {
        $messageModel = new ContactMessageModel();
        $commentModel = new LauncherCommentModel();
        $reportModel  = new LauncherCommentReportModel();

        return [
            'messageCount'        => $messageModel->countAllResults(),
            'unreadMessagesCount' => $messageModel->where('is_read', 0)->countAllResults(),
            'commentCount'        => $commentModel->countAllResults(),
            'launcherReportCount' => $reportModel->where('status', 'pending')->countAllResults(),
        ];
    }
}
