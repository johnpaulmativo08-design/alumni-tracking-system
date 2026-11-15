<?php

namespace App\Controllers\Auth;

use App\Controllers\BaseController;
use App\Libraries\Invites;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\Shield\Validation\ValidationRules;

/**
 * /invite/{token}: a graduate invited by staff sets their password, accepts the privacy notice,
 * and is signed in.
 */
class InviteController extends BaseController
{
    public function show(string $token): string|RedirectResponse
    {
        $invite = (new Invites())->findValid($token);
        if (! $invite) {
            return redirect()->to('login')->with('error', 'This invite link is invalid, already used or expired. Ask the Alumni Office for a new one, or use "Forgot password".');
        }
        if (auth()->loggedIn()) {
            auth()->logout();
        }
        $user = auth()->getProvider()->findById($invite->user_id);

        return view('auth/invite', ['token' => $token, 'email' => $user->email]);
    }

    public function accept(string $token): RedirectResponse
    {
        $invites = new Invites();
        $invite  = $invites->findValid($token);
        if (! $invite) {
            return redirect()->to('login')->with('error', 'This invite link is invalid, already used or expired.');
        }
        $users = auth()->getProvider();
        $user  = $users->findById($invite->user_id);

        $rules = new ValidationRules();
        $pw    = $rules->getPasswordRules();
        $pw['rules'][] = 'strong_password[]';
        $data = $this->request->getPost(['password', 'password_confirm', 'consent']) + ['email' => $user->email];
        if (! $this->validateData($data, [
            'password'         => $pw,
            'password_confirm' => $rules->getPasswordConfirmRules(),
            'consent'          => ['rules' => 'required', 'errors' => ['required' => 'Please agree to the Data Privacy Notice to continue.']],
        ])) {
            return redirect()->back()->with('errors', $this->validator->getErrors());
        }

        $db  = db_connect();
        $now = date('Y-m-d H:i:s');
        $db->transStart();
        $user->setPassword($data['password']);
        $users->save($user);
        $db->table('account_invites')->where('id', $invite->id)->where('used_at', null)->update(['used_at' => $now]);
        $db->table('consents')->insert(['user_id' => $user->id, 'version' => config('Alumni')->consentVersion, 'accepted_at' => $now, 'ip_address' => $this->request->getIPAddress()]);
        $db->transComplete();

        auth()->login($user);

        return redirect()->to('alumni')->with('message', 'Welcome! Your password is set. Take a minute to update your career details.');
    }
}
