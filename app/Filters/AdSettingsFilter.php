<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Services;
use Throwable;

class AdSettingsFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        try {
            $db = \Config\Database::connect();
            $db->query('PRAGMA busy_timeout = 10000;');
            $db->query('PRAGMA foreign_keys = ON;');

            $adService = Services::adSettings();
            $adService->ensureAdSettings($db);
            $adSettings = $adService->getAdSettings($db);

            $uri        = $request->getUri();
            $currentUrl = '/' . ltrim($uri->getPath(), '/') . ($uri->getQuery() !== '' ? '?' . $uri->getQuery() : '');

            $renderer = service('renderer');
            $renderer->setVar('adSettings', $adSettings);
            $renderer->setVar('currentUrl', $currentUrl);
        } catch (Throwable $e) {
            log_message('warning', '[HF VI] AdSettingsFilter notice: {msg}', ['msg' => $e->getMessage()]);
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        return null;
    }
}
