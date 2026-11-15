<?php

namespace App\Controllers;

use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\Shield\Validation\ValidationRules;

/**
 * Change password for any signed-in user. After a "forgot password" login link the current
 * password isn't asked (Shield marks that session with magicLogin).
 */
class Account extends BaseController
{
    public function password(): string
    {
        $layout = auth()->user()->can('admin.access') ? 'layouts/admin' : 'layouts/alumni';

        return view('account/password', ['title' => 'Change password', 'layout' => $layout, 'viaLink' => $this->viaLink()]);
    }

    public function updatePassword(): RedirectResponse
    {
        $users = auth()->getProvider();
        $user  = auth()->user();
        $rules = new ValidationRules();
        $pw    = $rules->getPasswordRules();
        $pw['rules'][] = 'strong_password[]';

        $v = ['password' => $pw, 'password_confirm' => $rules->getPasswordConfirmRules()];
        if (! $this->viaLink()) {
            $v['current_password'] = ['label' => 'Current password', 'rules' => 'required'];
        }
        if (! $this->validate($v)) {
            return redirect()->back()->with('errors', $this->validator->getErrors());
        }

        if (! $this->viaLink()) {
            $check = auth()->check(['email' => $user->email, 'password' => (string) $this->request->getPost('current_password')]);
            if (! $check->isOK()) {
                return redirect()->back()->with('error', 'Your current password is incorrect.');
            }
        }

        $user->setPassword((string) $this->request->getPost('password'));
        $users->save($user);
        session()->removeTempdata('magicLogin');

        return redirect()->to('account/password')->with('message', 'Password changed.');
    }

    private function viaLink(): bool
    {
        return (bool) session()->getTempdata('magicLogin');
    }
}
