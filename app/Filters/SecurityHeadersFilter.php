<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class SecurityHeadersFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $path      = '/' . ltrim($request->getUri()->getPath(), '/');
        $lowerPath = strtolower($path);

        if (
            str_contains($lowerPath, '.env') ||
            str_contains($lowerPath, '.sqlite') ||
            str_contains($lowerPath, '.git') ||
            str_contains($lowerPath, 'database/') ||
            str_contains($lowerPath, 'writable/') ||
            str_contains($lowerPath, 'vendor/')
        ) {
            return service('response')->setStatusCode(403)->setBody('Access Denied');
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        $response->setHeader('X-Content-Type-Options', 'nosniff');
        $response->setHeader('X-XSS-Protection', '1; mode=block');
        $response->setHeader('Referrer-Policy', 'strict-origin-when-cross-origin');

        $path = '/' . ltrim($request->getUri()->getPath(), '/');
        if (str_starts_with($path, '/admin') || str_starts_with($path, '/hf-admin')) {
            $response->setHeader('Cache-Control', 'no-store, no-cache, must-revalidate, private');
        }

        return $response;
    }
}
