<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class Dashboard extends BaseController
{
    public function index(): string
    {
        $user = auth()->user();
        $db   = db_connect();

        // Deans without reports.view-all only see their own college(s)
        $collegeIds = null;
        $scopeLabel = 'All colleges';
        if (! $user->can('reports.view-all')) {
            $rows       = $db->table('dean_assignments da')->select('c.id, c.name')->join('colleges c', 'c.id = da.college_id')
                ->where('da.user_id', $user->id)->get()->getResult();
            $collegeIds = array_column($rows, 'id') ?: [0];
            $scopeLabel = implode(', ', array_column($rows, 'name')) ?: 'No college assigned';
        }

        $alumni = static function () use ($db, $collegeIds) {
            $b = $db->table('alumni_profiles ap')->join('programs p', 'p.id = ap.program_id')->where('ap.deleted_at', null);
            if ($collegeIds !== null) {
                $b->whereIn('p.college_id', $collegeIds);
            }

            return $b;
        };

        $grads = $db->table('graduate_records g')->join('programs p', 'p.id = g.program_id');
        if ($collegeIds !== null) {
            $grads->whereIn('p.college_id', $collegeIds);
        }

        $verified = $alumni()->where('ap.verification_status', 'verified')->countAllResults();
        $employed = $alumni()->where('ap.verification_status', 'verified')
            ->join('employment_records e', 'e.alumni_id = ap.id AND e.is_current = 1')
            ->whereIn('e.employment_status', ['employed', 'self_employed'])
            ->countAllResults();

        $stats = [
            ['Verified alumni', number_format($verified), 'Accounts approved by the alumni office'],
            ['Pending verification', number_format($alumni()->where('ap.verification_status', 'pending')->countAllResults()), 'Sign-ups waiting for review'],
            ['Graduate records', number_format($grads->countAllResults()), "Registrar's official list"],
            ['Employment rate', $verified ? round($employed / $verified * 100, 1) . '%' : '—', 'Employed or self-employed, verified alumni'],
        ];

        return view('admin/dashboard', [
            'title'      => 'Dashboard',
            'stats'      => $stats,
            'scopeLabel' => $scopeLabel,
        ]);
    }
}
