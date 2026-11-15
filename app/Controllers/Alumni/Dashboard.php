<?php

namespace App\Controllers\Alumni;

use App\Controllers\BaseController;

class Dashboard extends BaseController
{
    public function index(): string
    {
        $db      = db_connect();
        $profile = $db->table('alumni_profiles ap')
            ->select('ap.*, p.code AS program_code, p.name AS program_name')
            ->join('programs p', 'p.id = ap.program_id')
            ->where('ap.user_id', auth()->id())
            ->where('ap.deleted_at', null)
            ->get()->getRow();

        $job = null;
        if ($profile) {
            $job = $db->table('employment_records')
                ->where('alumni_id', $profile->id)
                ->where('is_current', 1)
                ->orderBy('start_date', 'DESC')
                ->get()->getRow();
        }

        return view('alumni/dashboard', [
            'title'   => 'Home',
            'profile' => $profile,
            'job'     => $job,
        ]);
    }
}
