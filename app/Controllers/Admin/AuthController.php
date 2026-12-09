<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use Config\Services;

class AuthController extends BaseController
{
    private function wantsJson(): bool
    {
        return $this->request->isAJAX()
            || str_contains($this->request->getHeaderLine('Accept'), 'application/json');
    }

    public function loginForm()
    {
        $authService = Services::adminAuth();
        $authStatus  = $authService->getAdminAuthStatus($this->request, $this->response);
        if ($authStatus['isAuthenticated'] && $authStatus['isAuthorized']) {
            return redirect()->to('/admin');
        }

        $safeReturn = $authService->validateReturnTo($this->request->getGet('returnTo'));

        return view('admin/login', [
            'pageTitle'      => 'Admin Login — HF VI',
            'activeAdminTab' => 'login',
            'currentUrl'     => '/admin/login',
            'returnTo'       => $safeReturn,
            'error'          => $this->request->getGet('error'),
            'required'       => $this->request->getGet('required'),
            'loggedOut'      => $this->request->getGet('loggedOut'),
            'prevUsername'   => (string) ($this->request->getGet('username') ?? ''),
            'activeNav'      => '',
        ]);
    }

    public function login()
    {
        $authService = Services::adminAuth();

        $rawUsername = $this->request->getPost('username');
        $rawPassword = $this->request->getPost('password');
        $rawReturnTo = $this->request->getPost('returnTo');

        // Also support JSON payload login requests
        if ($rawUsername === null && str_contains($this->request->getHeaderLine('Content-Type'), 'application/json')) {
            $json = $this->request->getJSON(true);
            if (is_array($json)) {
                $rawUsername = $json['username'] ?? null;
                $rawPassword = $json['password'] ?? null;
                $rawReturnTo = $json['returnTo'] ?? null;
            }
        }

        $trimmedUser = is_string($rawUsername) ? trim($rawUsername) : '';
        $trimmedPass = is_string($rawPassword) ? $rawPassword : '';
        $safeReturn  = $authService->validateReturnTo(is_string($rawReturnTo) ? $rawReturnTo : null);

        if ($trimmedUser === '' || $trimmedPass === '') {
            $errorMsg = 'Please fill in all required fields.';
            if ($this->wantsJson()) {
                return $this->response->setStatusCode(400)->setJSON([
                    'success'   => false,
                    'error'     => $errorMsg,
                    'csrfToken' => csrf_hash(),
                ]);
            }

            return $this->response->setStatusCode(400)->setBody(view('admin/login', [
                'pageTitle'      => 'Admin Login — HF VI',
                'activeAdminTab' => 'login',
                'currentUrl'     => '/admin/login',
                'returnTo'       => $safeReturn,
                'error'          => $errorMsg,
                'required'       => null,
                'loggedOut'      => null,
                'prevUsername'   => $trimmedUser,
                'activeNav'      => '',
            ]));
        }

        if (! $authService->verifyAdminCredentials($trimmedUser, $trimmedPass)) {
            $errorMsg = 'Invalid username, email, or password. Please verify your credentials.';
            if ($this->wantsJson()) {
                return $this->response->setStatusCode(401)->setJSON([
                    'success'   => false,
                    'error'     => $errorMsg,
                    'csrfToken' => csrf_hash(),
                ]);
            }

            return $this->response->setStatusCode(401)->setBody(view('admin/login', [
                'pageTitle'      => 'Admin Login — HF VI',
                'activeAdminTab' => 'login',
                'currentUrl'     => '/admin/login',
                'returnTo'       => $safeReturn,
                'error'          => $errorMsg,
                'required'       => null,
                'loggedOut'      => null,
                'prevUsername'   => $trimmedUser,
                'activeNav'      => '',
            ]));
        }

        $authService->createAdminSession($this->request, $this->response, $trimmedUser);

        if ($this->wantsJson()) {
            return $this->response->setJSON([
                'success'     => true,
                'message'     => 'Login successful. Redirecting to admin dashboard...',
                'redirectUrl' => $safeReturn,
            ]);
        }

        return redirect()->to($safeReturn);
    }

    public function logout()
    {
        Services::adminAuth()->clearAdminSession($this->request, $this->response);

        return redirect()->to('/admin/login?loggedOut=1');
    }

    public function sessionStatus()
    {
        $authStatus = Services::adminAuth()->getAdminAuthStatus($this->request, $this->response);
        if ($authStatus['isAuthenticated'] && $authStatus['isAuthorized']) {
            return $this->response->setJSON([
                'authenticated' => true,
                'isAuthorized'  => true,
                'user'          => $authStatus['user'],
            ]);
        }

        return $this->response->setStatusCode(401)->setJSON([
            'authenticated' => false,
            'isAuthorized'  => false,
            'error'         => 'Session invalid or expired',
        ]);
    }
}
