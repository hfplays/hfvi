<?php

namespace App\Controllers;

use App\Models\ContactMessageModel;
use Config\Services;

class ContactController extends BaseController
{
    public function index(): string
    {
        $adminEmail = Services::hfviConfig()->contactEmail;

        return view('pages/contact', [
            'pageTitle'       => 'Contact HF VI',
            'pageDescription' => 'Contact HF VI about launcher project information, tutorials, corrections, or feedback.',
            'adminEmail'      => $adminEmail,
            'success'         => $this->request->getGet('success') === '1',
            'error'           => $this->request->getGet('error') ?: null,
            'formData'        => [],
            'activeNav'       => 'contact',
        ]);
    }

    public function submit()
    {
        $honeypot = $this->request->getPost('honeypot');
        if (is_string($honeypot) && $honeypot !== '') {
            return redirect()->to('/contact?success=1');
        }

        $name    = $this->request->getPost('name');
        $email   = $this->request->getPost('email');
        $subject = $this->request->getPost('subject');
        $message = $this->request->getPost('message');

        $errors = [];
        if (! is_string($name) || mb_strlen(trim($name)) < 2) {
            $errors[] = 'Please enter a valid name (at least 2 characters).';
        }
        if (! is_string($email) || ! str_contains($email, '@') || ! str_contains($email, '.')) {
            $errors[] = 'Please enter a valid email address.';
        }
        if (! is_string($subject) || mb_strlen(trim($subject)) < 3) {
            $errors[] = 'Please provide a subject line.';
        }
        if (! is_string($message) || mb_strlen(trim($message)) < 10) {
            $errors[] = 'Please enter a message with at least 10 characters.';
        }

        if ($errors !== []) {
            return view('pages/contact', [
                'pageTitle'       => 'Contact HF VI',
                'pageDescription' => 'Contact HF VI about launcher projects and documentation.',
                'adminEmail'      => Services::hfviConfig()->contactEmail,
                'success'         => false,
                'error'           => implode(' ', $errors),
                'formData'        => [
                    'name'    => is_string($name) ? $name : '',
                    'email'   => is_string($email) ? $email : '',
                    'subject' => is_string($subject) ? $subject : '',
                    'message' => is_string($message) ? $message : '',
                ],
                'activeNav' => 'contact',
            ]);
        }

        $contactModel = new ContactMessageModel();
        $contactModel->insert([
            'name'       => trim((string) $name),
            'email'      => trim((string) $email),
            'subject'    => trim((string) $subject),
            'message'    => trim((string) $message),
            'ip_address' => (string) $this->request->getIPAddress(),
        ]);

        return redirect()->to('/contact?success=1');
    }
}
