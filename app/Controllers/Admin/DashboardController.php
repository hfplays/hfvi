<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class DashboardController extends BaseController
{
    public function hfAdminRedirect()
    {
        return redirect()->to('/admin');
    }

    public function index()
    {
        return redirect()->to('/admin/launchers');
    }

    public function gamesRedirect()
    {
        return redirect()->to('/admin/launchers');
    }

    public function commentsRedirect()
    {
        return redirect()->to('/admin/launcher-comments');
    }
}
