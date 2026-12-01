<?php

namespace App\Controllers;

use App\Libraries\EasyMode;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;

/**
 * Test mode only: one-click sign-in as a demo account (POST, CSRF-protected).
 * 404 unless EasyMode::on().
 */
class DevLogin extends BaseController
{
    public const ACCOUNTS = [
        'admin'      => ['Admin', 'admin@northbridge.test', 'crown'],
        'registrar'  => ['Registrar', 'registrar@northbridge.test', 'school'],
        'dean'       => ['Dean (Main Campus)', 'dean.ccs@northbridge.test', 'building'],
        'alumni'     => ['Alumni (Maria)', 'maria.santos@example.test', 'user'],
    ];

    public function login(string $who): RedirectResponse
    {
        if (! EasyMode::on() || ! isset(self::ACCOUNTS[$who])) {
            throw PageNotFoundException::forPageNotFound();
        }
        $user = auth()->getProvider()->findByCredentials(['email' => self::ACCOUNTS[$who][1]]);
        if (! $user) {
            return redirect()->to('login')->with('error', 'That demo account does not exist. Run: php spark demo:reset --yes');
        }
        if (auth()->loggedIn()) {
            auth()->logout();
        }
        auth()->login($user);

        return redirect()->to('dashboard');
    }
}
