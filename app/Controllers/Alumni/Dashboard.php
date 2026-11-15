<?php

namespace App\Controllers\Alumni;

use App\Libraries\SurveyTargets;

/**
 * Alumni portal home: personal welcome, next step, service widgets, Alumni Office news and the
 * member's batch at a glance. Everything shown comes from the member's own data or published content.
 */
class Dashboard extends AlumniController
{
    public function index(): string
    {
        $profile = $this->profile();
        $db      = db_connect();
        $now     = date('Y-m-d H:i:s');
        $job     = null;
        $open    = [];
        $batch   = ['count' => 0, 'going' => 0, 'event' => null];

        if ($profile) {
            $job  = $db->table('employment_records')->where('alumni_id', $profile->id)->where('is_current', 1)->orderBy('start_date', 'DESC')->get()->getRow();
            $open = $profile->verification_status === 'verified' ? SurveyTargets::openFor($profile) : [];
            $batch['count'] = $db->table('alumni_profiles')->where('batch_year', $profile->batch_year)->where('verification_status', 'verified')->where('deleted_at', null)->countAllResults();
            $batch['event'] = $db->table('events')->where('status', 'published')->where('starts_at >=', $now)->orderBy('starts_at')->get()->getRow();
            if ($batch['event']) {
                $batch['going'] = $db->table('event_rsvps r')->join('alumni_profiles ap', 'ap.id = r.alumni_id')
                    ->where('r.event_id', $batch['event']->id)->where('r.status', 'going')->where('ap.batch_year', $profile->batch_year)->countAllResults();
            }
        }

        return view('alumni/dashboard', [
            'title'          => 'Alumni portal',
            'profile'        => $profile,
            'job'            => $job,
            'openSurveys'    => array_slice($open, 0, 2),
            'pendingSurveys' => count($open),
            'hasRsvp'        => $profile ? $db->table('event_rsvps')->where('alumni_id', $profile->id)->whereIn('status', ['going', 'maybe'])->countAllResults() > 0 : false,
            'events'         => $db->table('events')->where('status', 'published')->where('starts_at >=', $now)->orderBy('starts_at')->limit(3)->get()->getResult(),
            'announcements'  => $db->table('announcements')->where('published_at <=', $now)->whereIn('audience', ['all', 'alumni'])
                ->orderBy('is_pinned', 'DESC')->orderBy('published_at', 'DESC')->limit(4)->get()->getResult(),
            'documents'      => $profile ? $db->table('document_requests')->where('alumni_id', $profile->id)->orderBy('created_at', 'DESC')->limit(2)->get()->getResult() : [],
            'posts'          => $db->table('community_posts c')->select('c.*, ap.first_name, ap.last_name, ap.batch_year, ap.id AS author_id, ap.photo_path')
                ->join('alumni_profiles ap', 'ap.id = c.alumni_id')->where('c.status', 'visible')->orderBy('c.created_at', 'DESC')->limit(2)->get()->getResult(),
            'story'          => $db->table('alumni_stories')->where('status', 'published')->where('published_at <=', $now)
                ->orderBy('is_featured', 'DESC')->orderBy('published_at', 'DESC')->get()->getRow(),
            'batch'          => $batch,
        ]);
    }
}
