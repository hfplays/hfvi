<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Services;

class AdminAuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (! $request instanceof IncomingRequest) {
            return null;
        }

        $authService = Services::adminAuth();
        $response    = service('response');
        $authStatus  = $authService->getAdminAuthStatus($request, $response);

        if ($authStatus['isAuthenticated'] && $authStatus['isAuthorized']) {
            $request->setHeader('X-HFVI-Admin-User', (string) $authStatus['user']);
            $request->setHeader('X-HFVI-Admin-AuthType', (string) $authStatus['authType']);
            return null;
        }

        $wantsJson = $request->isAJAX() || str_contains($request->getHeaderLine('Accept'), 'application/json');

        if ($authStatus['isAuthenticated'] && ! $authStatus['isAuthorized']) {
            $authService->clearAdminSession($request, $response);
            if ($wantsJson) {
                return $response->setStatusCode(403)->setJSON([
                    'success' => false,
                    'error'   => 'Access denied: You do not have permission to access the administration panel.',
                ]);
            }

            return redirect()->to('/admin/login?error=' . rawurlencode('Access denied: Admin privileges required') . '&required=1');
        }

        if ($wantsJson) {
            return $response->setStatusCode(401)->setJSON([
                'success' => false,
                'error'   => 'Authentication required. Please sign in to access this area.',
            ]);
        }

        $uri        = $request->getUri();
        $rawTarget  = '/' . ltrim($uri->getPath(), '/') . ($uri->getQuery() !== '' ? '?' . $uri->getQuery() : '');
        $targetPath = $authService->validateReturnTo($rawTarget);

        return redirect()->to('/admin/login?returnTo=' . rawurlencode($targetPath) . '&required=1');
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        return null;
    }
}
