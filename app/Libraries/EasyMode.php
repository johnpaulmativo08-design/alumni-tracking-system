<?php

namespace App\Libraries;

/**
 * Easy test mode: simple sign-up (no Registrar match, no strong-password rules, auto-verified)
 * and one-click demo logins. ONLY works when CI_ENVIRONMENT = development AND .env has
 * `app.easyAuth = true`. A production site ignores it completely.
 */
class EasyMode
{
    public static function on(): bool
    {
        return ENVIRONMENT === 'development' && filter_var(env('app.easyAuth', false), FILTER_VALIDATE_BOOLEAN);
    }
}
