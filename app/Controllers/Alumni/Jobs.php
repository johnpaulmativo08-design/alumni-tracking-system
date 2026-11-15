<?php

namespace App\Controllers\Alumni;

use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;

/**
 * Alumni job board: browse approved, unexpired posts; verified alumni can post openings, which
 * go to the Alumni Office for approval (edits send them back for review).
 */
class Jobs extends AlumniController
{
    public const TYPES = ['full_time' => 'Full-time', 'part_time' => 'Part-time', 'contractual' => 'Contractual', 'internship' => 'Internship', 'remote' => 'Remote'];

    public function index(): string|RedirectResponse
    {
        if (! $p = $this->profile()) {
            return $this->noProfile();
        }
        $f = ['q' => trim((string) $this->request->getGet('q')), 'industry' => (int) $this->request->getGet('industry'),
            'type' => (string) $this->request->getGet('type'), 'mine' => $this->request->getGet('for') === 'me'];
        $b = db_connect()->table('job_posts j')->select('j.*, i.name AS industry')->join('industries i', 'i.id = j.industry_id', 'left')
            ->where('j.status', 'approved')->groupStart()->where('j.expires_at', null)->orWhere('j.expires_at >=', date('Y-m-d'))->groupEnd();
        if ($f['q'] !== '') {
            $b->groupStart()->like('j.title', $f['q'])->orLike('j.company', $f['q'])->orLike('j.location', $f['q'])->orLike('j.description', $f['q'])->groupEnd();
        }
        if ($f['industry']) {
            $b->where('j.industry_id', $f['industry']);
        }
        if (isset(self::TYPES[$f['type']])) {
            $b->where('j.employment_type', $f['type']);
        }
        if ($f['mine']) {
            $b->like('j.program_tags', $p->program_code);
        }

        return view('alumni/jobs/index', [
            'title' => 'Jobs', 'rows' => $b->orderBy('j.created_at', 'DESC')->limit(60)->get()->getResult(), 'filters' => $f, 'profile' => $p,
            'industries' => array_column(db_connect()->table('industries')->orderBy('name')->get()->getResultArray(), 'name', 'id'),
        ]);
    }

    public function show(int $id): string|RedirectResponse
    {
        if (! $p = $this->profile()) {
            return $this->noProfile();
        }
        $j = db_connect()->table('job_posts j')->select('j.*, i.name AS industry, ap.first_name, ap.last_name, ap.batch_year, pr.code AS poster_program')
            ->join('industries i', 'i.id = j.industry_id', 'left')
            ->join('alumni_profiles ap', 'ap.user_id = j.posted_by', 'left')->join('programs pr', 'pr.id = ap.program_id', 'left')
            ->where('j.id', $id)->get()->getRow();
        if (! $j || ($j->status !== 'approved' && (int) $j->posted_by !== (int) auth()->id())) {
            throw PageNotFoundException::forPageNotFound();
        }

        return view('alumni/jobs/show', ['title' => $j->title, 'j' => $j, 'mine' => (int) $j->posted_by === (int) auth()->id()]);
    }

    public function mine(): string|RedirectResponse
    {
        if (! $this->profile()) {
            return $this->noProfile();
        }

        return view('alumni/jobs/mine', ['title' => 'My job posts',
            'rows' => db_connect()->table('job_posts')->where('posted_by', auth()->id())->orderBy('created_at', 'DESC')->get()->getResult()]);
    }

    public function form(?int $id = null): string|RedirectResponse
    {
        if (! $p = $this->profile()) {
            return $this->noProfile();
        }
        if ($p->verification_status !== 'verified') {
            return redirect()->to('alumni/jobs')->with('error', 'Posting jobs opens once your account is verified.');
        }

        return view('alumni/jobs/form', [
            'title' => $id ? 'Edit job post' : 'Post a job', 'j' => $id ? $this->own($id) : null,
            'industries' => array_column(db_connect()->table('industries')->orderBy('name')->get()->getResultArray(), 'name', 'id'),
            'programs' => array_column(db_connect()->table('programs')->orderBy('code')->get()->getResultArray(), 'code', 'code'),
        ]);
    }

    public function save(?int $id = null): RedirectResponse
    {
        if (! $p = $this->profile()) {
            return $this->noProfile();
        }
        if ($p->verification_status !== 'verified') {
            return redirect()->to('alumni/jobs')->with('error', 'Posting jobs opens once your account is verified.');
        }
        if ($id) {
            $this->own($id);
        }
        $rules = [
            'title'           => 'required|max_length[150]',
            'company'         => 'required|max_length[150]',
            'description'     => 'required|min_length[40]|max_length[8000]',
            'industry_id'     => 'permit_empty|is_not_unique[industries.id]',
            'location'        => 'required|max_length[150]',
            'employment_type' => 'required|in_list[' . implode(',', array_keys(self::TYPES)) . ']',
            'apply_url'       => 'permit_empty|valid_url_strict[https,http]|max_length[255]',
            'apply_email'     => 'permit_empty|valid_email|max_length[150]',
            'expires_at'      => 'permit_empty|valid_date[Y-m-d]',
        ];
        if (! $this->validate($rules, ['description' => ['min_length' => 'Describe the role in at least a few sentences.']])) {
            return $this->invalid($this->validator->getErrors());
        }
        $post = fn ($k) => ($v = trim((string) $this->request->getPost($k))) === '' ? null : $v;
        if (! $post('apply_url') && ! $post('apply_email')) {
            return $this->invalid(['apply_email' => 'Give applicants a link or an email to apply.']);
        }
        if ($post('expires_at') && $post('expires_at') < date('Y-m-d')) {
            return $this->invalid(['expires_at' => 'Pick a date in the future.']);
        }
        $tags = array_intersect((array) $this->request->getPost('program_tags'), array_column(db_connect()->table('programs')->get()->getResultArray(), 'code'));
        $data = [
            'title' => $post('title'), 'company' => $post('company'), 'description' => $post('description'), 'industry_id' => $post('industry_id'),
            'location' => $post('location'), 'employment_type' => $post('employment_type'), 'apply_url' => $post('apply_url'), 'apply_email' => $post('apply_email'),
            'program_tags' => $tags ? implode(',', $tags) : null, 'expires_at' => $post('expires_at') ?? date('Y-m-d', strtotime('+45 days')),
            'status' => 'pending', 'reviewed_by' => null, 'updated_at' => date('Y-m-d H:i:s'),
        ];
        $db = db_connect();
        if ($id) {
            $db->table('job_posts')->where('id', $id)->where('posted_by', auth()->id())->update($data);
        } else {
            $db->table('job_posts')->insert($data + ['posted_by' => auth()->id(), 'created_at' => date('Y-m-d H:i:s')]);
        }

        return redirect()->to('alumni/jobs/mine')->with('message', 'Sent to the Alumni Office for review. It goes live once approved.');
    }

    public function close(int $id): RedirectResponse
    {
        $this->own($id);
        db_connect()->table('job_posts')->where('id', $id)->update(['status' => 'closed', 'updated_at' => date('Y-m-d H:i:s')]);

        return redirect()->to('alumni/jobs/mine')->with('message', 'Job post closed.');
    }

    private function own(int $id): object
    {
        $j = db_connect()->table('job_posts')->where('id', $id)->where('posted_by', auth()->id())->get()->getRow();
        if (! $j) {
            throw PageNotFoundException::forPageNotFound();
        }

        return $j;
    }
}
