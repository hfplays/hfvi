<?php

namespace Config;

use App\Libraries\AdminAuthService;
use App\Libraries\AdSettingsService;
use App\Libraries\CommentCacheService;
use App\Libraries\CommentService;
use App\Libraries\LauncherLinkValidator;
use App\Libraries\RemoteImageGuard;
use App\Libraries\StatusReporterService;
use App\Libraries\TextFormatter;
use App\Libraries\TutorialParserService;
use CodeIgniter\Config\BaseService;

class Services extends BaseService
{
    public static function hfviConfig(bool $getShared = true): HfVi
    {
        if ($getShared) {
            return static::getSharedInstance('hfviConfig');
        }

        return new HfVi();
    }

    public static function adminAuth(bool $getShared = true): AdminAuthService
    {
        if ($getShared) {
            return static::getSharedInstance('adminAuth');
        }

        return new AdminAuthService(static::hfviConfig());
    }

    public static function adSettings(bool $getShared = true): AdSettingsService
    {
        if ($getShared) {
            return static::getSharedInstance('adSettings');
        }

        return new AdSettingsService();
    }

    public static function commentService(bool $getShared = true): CommentService
    {
        if ($getShared) {
            return static::getSharedInstance('commentService');
        }

        return new CommentService();
    }

    public static function commentCache(bool $getShared = true): CommentCacheService
    {
        if ($getShared) {
            return static::getSharedInstance('commentCache');
        }

        return new CommentCacheService(static::hfviConfig());
    }

    public static function tutorialParser(bool $getShared = true): TutorialParserService
    {
        if ($getShared) {
            return static::getSharedInstance('tutorialParser');
        }

        return new TutorialParserService();
    }

    public static function textFormatter(bool $getShared = true): TextFormatter
    {
        if ($getShared) {
            return static::getSharedInstance('textFormatter');
        }

        return new TextFormatter();
    }

    public static function linkValidator(bool $getShared = true): LauncherLinkValidator
    {
        if ($getShared) {
            return static::getSharedInstance('linkValidator');
        }

        return new LauncherLinkValidator();
    }

    public static function remoteImageGuard(bool $getShared = true): RemoteImageGuard
    {
        if ($getShared) {
            return static::getSharedInstance('remoteImageGuard');
        }

        return new RemoteImageGuard();
    }

    public static function statusReporter(bool $getShared = true): StatusReporterService
    {
        if ($getShared) {
            return static::getSharedInstance('statusReporter');
        }

        return new StatusReporterService(static::hfviConfig());
    }
}
