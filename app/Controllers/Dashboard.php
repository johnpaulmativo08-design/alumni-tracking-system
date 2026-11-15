<?php

namespace App\Controllers;

use CodeIgniter\HTTP\RedirectResponse;

/**
 * Landing point after login/registration: staff go to /admin, alumni to /alumni.
 */
class Dashboard extends BaseController
{
    public function index(): RedirectResponse
    {
        $user = auth()->user();

        if ($user->can('admin.access')) {
            return redirect()->to('admin');
        }
        if ($user->inGroup('alumni')) {
            return redirect()->to('alumni');
        }

        auth()->logout();

        return redirect()->to('login')->with('error', 'Your account has no role yet. Please contact the alumni office.');
    }
}
