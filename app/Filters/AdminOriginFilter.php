<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Services;

class AdminOriginFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (! $request instanceof IncomingRequest) {
            return null;
        }

        $method = strtoupper($request->getMethod());
        if (! in_array($method, ['POST', 'PUT', 'PATCH', 'DELETE'], true)) {
            return null;
        }

        $authType = $request->getHeaderLine('X-HFVI-Admin-AuthType');
        if (! in_array($authType, ['cookie', 'basic', 'bearer_token', 'header_token'], true)) {
            return null;
        }

        $origin  = $request->getHeaderLine('Origin');
        $referer = $request->getHeaderLine('Referer');
        $response = service('response');

        if ($origin === '' && $referer === '') {
            if ($request->getHeaderLine('Sec-Fetch-Site') === 'cross-site') {
                return $response->setStatusCode(403)->setJSON([
                    'success' => false,
                    'error'   => 'Cross-origin administrative requests are not allowed.',
                ]);
            }

            return null;
        }

        $rawSource = $origin !== '' ? $origin : $referer;
        $parts     = @parse_url($rawSource);
        if (! is_array($parts) || empty($parts['scheme']) || empty($parts['host'])) {
            return $response->setStatusCode(403)->setJSON([
                'success' => false,
                'error'   => 'Invalid origin for administrative request.',
            ]);
        }

        $sourceOrigin = $parts['scheme'] . '://' . $parts['host'] . (isset($parts['port']) ? ':' . $parts['port'] : '');
        if (Services::adminAuth()->isAllowedAdminOrigin($sourceOrigin, $request)) {
            return null;
        }

        return $response->setStatusCode(403)->setJSON([
            'success' => false,
            'error'   => 'Cross-origin administrative requests are not allowed.',
        ]);
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        return null;
    }
}
