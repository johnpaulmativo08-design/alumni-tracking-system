<?php

namespace App\Controllers\Auth;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\RedirectResponse;
use League\OAuth2\Client\Provider\Google;

/**
 * "Continue with Google" for existing accounts. Google is only a way to log in: it never creates
 * an alumni account (that needs the student number check) and never skips verification.
 * Enabled when GOOGLE_CLIENT_ID and GOOGLE_CLIENT_SECRET are set in .env.
 */
class GoogleController extends BaseController
{
    public static function enabled(): bool
    {
        return (string) env('GOOGLE_CLIENT_ID') !== '' && (string) env('GOOGLE_CLIENT_SECRET') !== '';
    }

    public function redirect(): RedirectResponse
    {
        if (! self::enabled()) {
            return redirect()->to('login')->with('error', 'Google sign-in is not set up on this site yet.');
        }
        $provider = $this->provider();
        $url      = $provider->getAuthorizationUrl(['scope' => ['openid', 'email', 'profile'], 'prompt' => 'select_account']);
        session()->set('oauth_state', $provider->getState());

        return redirect()->to($url);
    }

    public function callback(): RedirectResponse
    {
        if (! self::enabled()) {
            return redirect()->to('login');
        }
        $state = (string) $this->request->getGet('state');
        $saved = (string) session('oauth_state');
        session()->remove('oauth_state');
        if ($state === '' || ! hash_equals($saved, $state) || $this->request->getGet('error')) {
            return redirect()->to('login')->with('error', 'Google sign-in was cancelled or expired. Please try again.');
        }

        try {
            $provider = $this->provider();
            $token    = $provider->getAccessToken('authorization_code', ['code' => (string) $this->request->getGet('code')]);
            $owner    = $provider->getResourceOwner($token)->toArray();
        } catch (\Throwable $e) {
            log_message('error', 'Google OAuth failed: ' . $e->getMessage());

            return redirect()->to('login')->with('error', 'We couldn\'t reach Google. Please try again or log in with your password.');
        }

        $googleId = (string) ($owner['sub'] ?? '');
        $email    = strtolower((string) ($owner['email'] ?? ''));
        if ($googleId === '' || $email === '' || empty($owner['email_verified'])) {
            return redirect()->to('login')->with('error', 'Your Google account email is not verified.');
        }

        $db    = db_connect();
        $users = auth()->getProvider();
        $link  = $db->table('user_oauth')->where('provider', 'google')->where('provider_id', $googleId)->get()->getRow();
        $user  = $link ? $users->findById($link->user_id) : $users->findByCredentials(['email' => $email]);

        if (! $user) {
            return redirect()->to('register')->with('error', "There's no Northbridge account for {$email} yet. Create one with your student number first — then you can use Google to log in.");
        }
        if ($user->isBanned() || ! $user->active) {
            return redirect()->to('login')->with('error', 'This account is disabled. Please contact the Alumni Office.');
        }
        if (! $link) {
            $db->table('user_oauth')->insert(['user_id' => $user->id, 'provider' => 'google', 'provider_id' => $googleId, 'created_at' => date('Y-m-d H:i:s')]);
        }

        auth('session')->login($user);

        return redirect()->to('dashboard');
    }

    private function provider(): Google
    {
        return new Google([
            'clientId'     => env('GOOGLE_CLIENT_ID'),
            'clientSecret' => env('GOOGLE_CLIENT_SECRET'),
            'redirectUri'  => site_url('auth/google/callback'),
        ]);
    }
}
