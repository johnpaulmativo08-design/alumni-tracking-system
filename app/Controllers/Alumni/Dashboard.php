<?php

namespace App\Controllers\Alumni;

use App\Libraries\SurveyTargets;

class Dashboard extends AlumniController
{
    public function index(): string
    {
        $profile = $this->profile();
        $db      = db_connect();
        $job     = $open = [];
        $job     = null;

        if ($profile) {
            $job = $db->table('employment_records')->where('alumni_id', $profile->id)->where('is_current', 1)
                ->orderBy('start_date', 'DESC')->get()->getRow();
            $open = $profile->verification_status === 'verified' ? SurveyTargets::openFor($profile) : [];
        }

        return view('alumni/dashboard', [
            'title'          => 'Home',
            'profile'        => $profile,
            'job'            => $job,
            'openSurveys'    => array_slice($open, 0, 2),
            'pendingSurveys' => count($open),
            'hasRsvp'        => $profile ? $db->table('event_rsvps')->where('alumni_id', $profile->id)->whereIn('status', ['going', 'maybe'])->countAllResults() > 0 : false,
            'events'         => $db->table('events')->where('status', 'published')->where('starts_at >=', date('Y-m-d H:i:s'))
                ->orderBy('starts_at')->limit(3)->get()->getResult(),
            'announcements'  => $db->table('announcements')->where('published_at <=', date('Y-m-d H:i:s'))->whereIn('audience', ['all', 'alumni'])
                ->orderBy('is_pinned', 'DESC')->orderBy('published_at', 'DESC')->limit(4)->get()->getResult(),
        ]);
    }
}
