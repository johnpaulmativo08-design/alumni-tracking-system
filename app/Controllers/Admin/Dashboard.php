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

        return view('admin/dashboard', [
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
