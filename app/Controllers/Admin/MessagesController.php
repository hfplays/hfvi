<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ContactMessageModel;

class MessagesController extends BaseController
{
    public function index(): string
    {
        $messages = (new ContactMessageModel())
            ->orderBy('created_at', 'DESC')
            ->findAll();

        return view('admin/messages', [
            'pageTitle'      => 'Contact Submissions — HF VI Admin',
            'messages'       => $messages,
            'activeAdminTab' => 'messages',
            'activeNav'      => '',
            'adminNav'       => hfvi_admin_nav_counts(),
        ]);
    }

    public function delete(string $idRaw)
    {
        $id = (int) $idRaw;
        if (! ctype_digit($idRaw) || $id < 1) {
            return $this->response->setStatusCode(400)->setBody('Invalid ID');
        }

        (new ContactMessageModel())->delete($id);

        return redirect()->to('/admin/messages');
    }

    public function toggleRead(string $idRaw)
    {
        $id = (int) $idRaw;
        if (! ctype_digit($idRaw) || $id < 1) {
            return $this->response->setStatusCode(400)->setBody('Invalid ID');
        }

        (new ContactMessageModel())->toggleRead($id);

        return redirect()->to('/admin/messages');
    }
}
