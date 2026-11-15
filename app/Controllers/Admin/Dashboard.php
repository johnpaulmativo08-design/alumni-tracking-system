<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Libraries\Scope;

/**
 * Staff home: headline numbers, employment by program, sign-up trend, and items needing attention.
 * Everything is limited to the dean's college when the user can't view all colleges.
 */
class Dashboard extends BaseController
{
    public function index(): string
    {
        $db = db_connect();
        $ap = static fn () => Scope::apply($db->table('alumni_profiles ap')->join('programs p', 'p.id = ap.program_id')->where('ap.deleted_at', null));

        $verified = $ap()->where('ap.verification_status', 'verified')->countAllResults();
        $pending  = $ap()->where('ap.verification_status', 'pending')->countAllResults();
        $grads    = Scope::apply($db->table('graduate_records g')->join('programs p', 'p.id = g.program_id'))->countAllResults();

        // Current status of verified alumni, per program
        $byProgram = $ap()->select("p.code, COUNT(*) AS total,
                SUM(e.employment_status IN ('employed','self_employed')) AS working,
                SUM(e.location_type = 'abroad') AS abroad")
            ->join('employment_records e', 'e.alumni_id = ap.id AND e.is_current = 1', 'left')
            ->where('ap.verification_status', 'verified')
            ->groupBy('p.code')->orderBy('p.code')->get()->getResultArray();
        $working = array_sum(array_column($byProgram, 'working'));
        $abroad  = array_sum(array_column($byProgram, 'abroad'));

        // Sign-ups per month, last 12 months
        $since   = date('Y-m-01', strtotime('-11 months'));
        $signups = array_column($ap()->select("DATE_FORMAT(ap.created_at, '%Y-%m') AS ym, COUNT(*) AS n")
            ->where('ap.created_at >=', $since)->groupBy('ym')->get()->getResultArray(), 'n', 'ym');
        $months  = [];
        for ($i = 11; $i >= 0; $i--) {
            $ym          = date('Y-m', strtotime("-{$i} months", strtotime(date('Y-m-01'))));
            $months[$ym] = (int) ($signups[$ym] ?? 0);
        }

        $statusMix = array_column($ap()->select('e.employment_status AS s, COUNT(*) AS n')
            ->join('employment_records e', 'e.alumni_id = ap.id AND e.is_current = 1')
            ->where('ap.verification_status', 'verified')->groupBy('e.employment_status')->get()->getResultArray(), 'n', 's');

        $recentPending = auth()->user()->can('alumni.verify')
            ? $ap()->select('ap.id, ap.first_name, ap.last_name, ap.created_at, p.code')->where('ap.verification_status', 'pending')
                ->orderBy('ap.created_at', 'DESC')->limit(5)->get()->getResult()
            : [];

        // "Your to-do": only what this role can act on, with live counts
        $u     = auth()->user();
        $now   = date('Y-m-d H:i:s');
        $todos = [];
        if ($u->can('alumni.verify')) {
            $todos[] = ['user-check', 'Verify new sign-ups', $pending, 'waiting', 'admin/alumni?status=pending', 'Review'];
        }
        if ($u->can('jobs.moderate')) {
            $todos[] = ['briefcase', 'Review job posts', $db->table('job_posts')->where('status', 'pending')->countAllResults(), 'in review', 'admin/jobs', 'Review'];
        }
        if ($u->can('settings.manage')) {
            $todos[] = ['shield-lock', 'Answer privacy requests', $db->table('privacy_requests')->where('status', 'pending')->countAllResults(), 'open', 'admin/privacy-requests', 'Respond'];
        }
        if ($u->can('surveys.manage')) {
            $todos[] = ['clipboard-list', 'Surveys closing soon', $db->table('surveys')->where('status', 'open')->where('closes_at >=', $now)->where('closes_at <=', date('Y-m-d H:i:s', strtotime('+21 days')))->countAllResults(), 'within 3 weeks', 'admin/surveys', 'Check'];
        }
        if ($u->can('graduates.manage') && $u->can('alumni.edit')) {
            $todos[] = ['mail-forward', 'Invite graduates', Scope::apply($db->table('graduate_records g')->join('programs p', 'p.id = g.program_id')
                ->join('alumni_profiles ap', 'ap.graduate_record_id = g.id', 'left')->where('ap.id', null)->where('g.email IS NOT NULL'))->countAllResults(), 'with email, no account', 'admin/graduates?account=none', 'Invite'];
        }
        if ($u->can('events.manage')) {
            $todos[] = ['calendar-event', 'Events this week', $db->table('events')->where('status', 'published')->where('starts_at >=', $now)->where('starts_at <=', date('Y-m-d H:i:s', strtotime('+7 days')))->countAllResults(), 'coming up', 'admin/events', 'Prepare'];
        }
        if ($u->can('documents.manage')) {
            $todos[] = ['file-certificate', 'Process document requests', $db->table('document_requests')->whereIn('status', ['pending', 'processing'])->countAllResults(), 'open', 'admin/documents', 'Process'];
        }
        if ($u->can('inbox.manage')) {
            $todos[] = ['inbox', 'Answer contact messages', $db->table('contact_messages')->where('status', 'new')->countAllResults(), 'new', 'admin/inbox', 'Read'];
        }
        if ($u->can('community.moderate')) {
            $todos[] = ['flag', 'Review reported posts', $db->table('community_posts')->where('status', 'visible')->where('report_count >', 0)->countAllResults(), 'reported', 'admin/community', 'Review'];
        }
        // Tasks that block alumni come first; "radar" items are informational
        $urgent = ['Verify new sign-ups', 'Process document requests', 'Answer privacy requests', 'Review reported posts', 'Review job posts', 'Answer contact messages'];

        return view('admin/dashboard', [
            'hideMasthead' => true,
            'urgentLabels' => $urgent,
            'todos'      => $todos,
            'title'      => 'Dashboard',
            'scopeLabel' => Scope::label(),
            'stats'      => [
                ['users', 'Verified alumni', number_format($verified), 'of ' . number_format($grads) . ' graduates on record'],
                ['user-check', 'Waiting for verification', number_format($pending), 'sign-ups to review'],
                ['briefcase', 'Employment rate', $verified ? round($working / $verified * 100, 1) . '%' : '—', 'employed or self-employed'],
                ['world', 'Working abroad', $working ? round($abroad / $working * 100, 1) . '%' : '—', 'of working alumni'],
            ],
            'byProgram'     => $byProgram,
            'months'        => $months,
            'statusMix'     => $statusMix,
            'recentPending' => $recentPending,
            'upcoming'      => $db->tableExists('events') ? $db->table('events')->where('status', 'published')->where('starts_at >=', date('Y-m-d H:i:s'))->orderBy('starts_at')->limit(3)->get()->getResult() : [],
        ]);
    }
}
