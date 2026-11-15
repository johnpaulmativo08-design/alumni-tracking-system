<?php

namespace App\Controllers\Alumni;

use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;

/**
 * Verified alumni can find other verified alumni who chose to be listed. Contact details appear
 * only when that person allowed it. Nothing here is visible to unverified accounts.
 */
class Directory extends AlumniController
{
    private const PER_PAGE = 24;

    public function index(): string|RedirectResponse
    {
        if (! $p = $this->profile()) {
            return $this->noProfile();
        }
        if ($p->verification_status !== 'verified') {
            return view('alumni/directory/index', ['title' => 'Directory', 'locked' => true]);
        }
        $f = ['q' => trim((string) $this->request->getGet('q')), 'program' => (int) $this->request->getGet('program'),
            'batch' => (int) $this->request->getGet('batch'), 'industry' => (int) $this->request->getGet('industry')];
        $page = max(1, (int) $this->request->getGet('page'));

        $total = $this->listed($f)->countAllResults();
        $rows  = $this->listed($f)
            ->select('ap.id, ap.first_name, ap.last_name, ap.batch_year, ap.photo_path, ap.city, p.code AS program, e.position, e.employer_name, e.location_type, e.country')
            ->orderBy('ap.batch_year', 'DESC')->orderBy('ap.last_name')
            ->limit(self::PER_PAGE, ($page - 1) * self::PER_PAGE)->get()->getResult();

        return view('alumni/directory/index', [
            'title' => 'Directory', 'locked' => false, 'rows' => $rows, 'filters' => $f, 'page' => $page,
            'pages' => max(1, (int) ceil($total / self::PER_PAGE)), 'total' => $total, 'me' => $p,
            'programs' => array_column(db_connect()->table('programs')->orderBy('code')->get()->getResultArray(), 'code', 'id'),
            'industries' => array_column(db_connect()->table('industries')->orderBy('name')->get()->getResultArray(), 'name', 'id'),
        ]);
    }

    public function show(int $id): string|RedirectResponse
    {
        if (! $p = $this->profile()) {
            return $this->noProfile();
        }
        if ($p->verification_status !== 'verified') {
            return redirect()->to('alumni/directory');
        }
        $a = $this->listed([])->select('ap.*, p.name AS program_name, p.code AS program, ai.secret AS email')
            ->join('auth_identities ai', "ai.user_id = ap.user_id AND ai.type = 'email_password'", 'left')
            ->where('ap.id', $id)->get()->getRow();
        if (! $a) {
            throw PageNotFoundException::forPageNotFound();
        }
        $db = db_connect();

        return view('alumni/directory/show', [
            'title' => "{$a->first_name} {$a->last_name}", 'a' => $a,
            'jobs'  => $db->table('employment_records e')->select('e.*, i.name AS industry')->join('industries i', 'i.id = e.industry_id', 'left')
                ->where('e.alumni_id', $id)->whereIn('e.employment_status', ['employed', 'self_employed'])->orderBy('e.is_current', 'DESC')->orderBy('e.start_date', 'DESC')->get()->getResult(),
            'eligs' => $db->table('eligibilities')->select('name, date_passed')->where('alumni_id', $id)->get()->getResult(),
        ]);
    }

    private function listed(array $f)
    {
        $b = db_connect()->table('alumni_profiles ap')
            ->join('programs p', 'p.id = ap.program_id')
            ->join('employment_records e', 'e.alumni_id = ap.id AND e.is_current = 1', 'left')
            ->where('ap.verification_status', 'verified')->where('ap.privacy_show_in_directory', 1)->where('ap.deleted_at', null);
        if (! empty($f['q'])) {
            $q = db_connect()->escapeLikeString($f['q']);
            $b->groupStart()->like('ap.first_name', $f['q'])->orLike('ap.last_name', $f['q'])
                ->orWhere("CONCAT(ap.first_name, ' ', ap.last_name) LIKE '%{$q}%' ESCAPE '!'", null, false)
                ->orLike('e.employer_name', $f['q'])->orLike('e.position', $f['q'])->groupEnd();
        }
        if (! empty($f['program'])) {
            $b->where('ap.program_id', $f['program']);
        }
        if (! empty($f['batch'])) {
            $b->where('ap.batch_year', $f['batch']);
        }
        if (! empty($f['industry'])) {
            $b->where('e.industry_id', $f['industry']);
        }

        return $b;
    }
}
