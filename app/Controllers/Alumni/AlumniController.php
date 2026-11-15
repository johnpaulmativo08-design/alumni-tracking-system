<?php

namespace App\Controllers\Alumni;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\RedirectResponse;

/**
 * Base for member-portal controllers: loads the signed-in alumnus' profile.
 * Every record lookup in child controllers is scoped to this profile's id.
 */
abstract class AlumniController extends BaseController
{
    private ?object $profileRow = null;

    protected function profile(): ?object
    {
        if ($this->profileRow === null) {
            $this->profileRow = db_connect()->table('alumni_profiles ap')
                ->select('ap.*, p.code AS program_code, p.name AS program_name')
                ->join('programs p', 'p.id = ap.program_id')
                ->where('ap.user_id', auth()->id())
                ->where('ap.deleted_at', null)
                ->get()->getRow();
        }

        return $this->profileRow;
    }

    protected function noProfile(): RedirectResponse
    {
        return redirect()->to('alumni')->with('error', 'Your alumni profile is not set up yet. Please contact the Alumni Office.');
    }

    /** Redirect back to the form with per-field errors. */
    protected function invalid(array $errors): RedirectResponse
    {
        return redirect()->back()->withInput()
            ->with('field_errors', $errors)
            ->with('error', 'Please fix the highlighted fields.');
    }
}
