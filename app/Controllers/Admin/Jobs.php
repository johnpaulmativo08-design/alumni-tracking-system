<?php

namespace App\Controllers\Admin;

use App\Controllers\Alumni\Jobs as AlumniJobs;
use App\Controllers\BaseController;
use App\Libraries\Audit;
use App\Libraries\Mailer;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;

/**
 * Alumni Office reviews job posts before they appear on the board.
 */
class Jobs extends BaseController
{
    public function index(): string
    {
        $status = $this->request->getGet('status') ?: 'pending';
        $status = in_array($status, ['pending', 'approved', 'rejected', 'closed'], true) ? $status : 'pending';
        $db     = db_connect();

        return view('admin/jobs/index', [
            'title'  => 'Job board',
            'status' => $status,
            'counts' => array_column($db->table('job_posts')->select('status, COUNT(*) AS n')->groupBy('status')->get()->getResultArray(), 'n', 'status'),
            'rows'   => $db->table('job_posts j')->select('j.*, i.name AS industry, ai.secret AS poster_email')
                ->join('industries i', 'i.id = j.industry_id', 'left')
                ->join('auth_identities ai', "ai.user_id = j.posted_by AND ai.type = 'email_password'", 'left')
                ->where('j.status', $status)->orderBy('j.created_at', $status === 'pending' ? 'ASC' : 'DESC')->limit(100)->get()->getResult(),
        ]);
    }

    public function show(int $id): string
    {
        return view('admin/jobs/show', ['title' => 'Review job post', 'j' => $this->find($id), 'types' => AlumniJobs::TYPES]);
    }

    public function moderate(int $id, string $action): RedirectResponse
    {
        $j      = $this->find($id);
        $status = ['approve' => 'approved', 'reject' => 'rejected', 'close' => 'closed'][$action];
        db_connect()->table('job_posts')->where('id', $id)->update(['status' => $status, 'reviewed_by' => auth()->id(), 'updated_at' => date('Y-m-d H:i:s')]);
        Audit::log('job.' . $action, 'job_posts', $id);
        if ($j->posted_by && $action !== 'close') {
            \App\Libraries\Notify::user((int) $j->posted_by, 'job', $status === 'approved' ? "Your job post \"{$j->title}\" is live" : "Your job post \"{$j->title}\" was not approved",
                $status === 'approved' ? 'Thank you for opening doors for fellow alumni.' : (trim((string) $this->request->getPost('reason')) ?: null), '/alumni/jobs/mine');
        }

        if ($j->poster_email && $action !== 'close') {
            Mailer::send($j->poster_email, $status === 'approved' ? 'Your job post is live' : 'About your job post', 'job_review',
                ['j' => $j, 'status' => $status, 'reason' => trim((string) $this->request->getPost('reason'))], (int) $j->posted_by, 'job_review', $id);
        }

        return redirect()->to('admin/jobs?status=pending')->with('message', "“{$j->title}” {$status}.");
    }

    private function find(int $id): object
    {
        $j = db_connect()->table('job_posts j')->select('j.*, i.name AS industry, ai.secret AS poster_email, ap.id AS poster_alumni_id, ap.first_name, ap.last_name, ap.batch_year')
            ->join('industries i', 'i.id = j.industry_id', 'left')
            ->join('auth_identities ai', "ai.user_id = j.posted_by AND ai.type = 'email_password'", 'left')
            ->join('alumni_profiles ap', 'ap.user_id = j.posted_by', 'left')
            ->where('j.id', $id)->get()->getRow();
        if (! $j) {
            throw PageNotFoundException::forPageNotFound();
        }

        return $j;
    }
}
