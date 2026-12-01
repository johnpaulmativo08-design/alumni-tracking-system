<?php

namespace App\Controllers\Admin;

use App\Controllers\Alumni\Jobs as AlumniJobs;
use App\Controllers\BaseController;
use App\Libraries\Audit;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;

/**
 * Job posting from the staff area — every staff level (admin, registrar, dean) can share openings.
 * Admins (who moderate the board) publish straight away; registrar and dean posts go to the
 * Job board review queue like alumni posts do.
 */
class JobPosts extends BaseController
{
    public function index(): string
    {
        return view('admin/job_posts/index', [
            'title' => 'My job posts', 'types' => AlumniJobs::TYPES,
            'rows'  => db_connect()->table('job_posts')->where('posted_by', auth()->id())->orderBy('created_at', 'DESC')->get()->getResult(),
        ]);
    }

    public function form(?int $id = null): string
    {
        $db = db_connect();

        return view('admin/job_posts/form', [
            'title'      => $id ? 'Edit job post' : 'Post a job',
            'j'          => $id ? $this->own($id) : null,
            'publishes'  => $this->publishes(),
            'industries' => array_column($db->table('industries')->orderBy('name')->get()->getResultArray(), 'name', 'id'),
            'programs'   => array_column($db->table('programs')->orderBy('code')->get()->getResultArray(), 'code', 'code'),
        ]);
    }

    public function save(?int $id = null): RedirectResponse
    {
        if ($id) {
            $this->own($id);
        }
        $rules = [
            'title'           => 'required|max_length[150]',
            'company'         => 'required|max_length[150]',
            'description'     => 'required|min_length[40]|max_length[8000]',
            'industry_id'     => 'permit_empty|is_not_unique[industries.id]',
            'location'        => 'required|max_length[150]',
            'employment_type' => 'required|in_list[' . implode(',', array_keys(AlumniJobs::TYPES)) . ']',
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
        $publish = $this->publishes();
        $tags    = array_intersect((array) $this->request->getPost('program_tags'), array_column(db_connect()->table('programs')->get()->getResultArray(), 'code'));
        $now     = date('Y-m-d H:i:s');
        $data    = [
            'title' => $post('title'), 'company' => $post('company'), 'description' => $post('description'), 'industry_id' => $post('industry_id'),
            'location' => $post('location'), 'employment_type' => $post('employment_type'), 'apply_url' => $post('apply_url'), 'apply_email' => $post('apply_email'),
            'program_tags' => $tags ? implode(',', $tags) : null, 'expires_at' => $post('expires_at') ?? date('Y-m-d', strtotime('+45 days')),
            'status' => $publish ? 'approved' : 'pending', 'reviewed_by' => $publish ? auth()->id() : null, 'updated_at' => $now,
        ];
        $db = db_connect();
        if ($id) {
            $db->table('job_posts')->where('id', $id)->where('posted_by', auth()->id())->update($data);
        } else {
            $db->table('job_posts')->insert($data + ['posted_by' => auth()->id(), 'created_at' => $now]);
            $id = (int) $db->insertID();
        }
        Audit::log('job.post', 'job_posts', $id, ['status' => $data['status']]);

        return redirect()->to('admin/job-posts')->with('message', $publish ? 'Published on the job board.' : 'Sent to the Alumni Office for review. It goes live once approved.');
    }

    public function close(int $id): RedirectResponse
    {
        $this->own($id);
        db_connect()->table('job_posts')->where('id', $id)->update(['status' => 'closed', 'updated_at' => date('Y-m-d H:i:s')]);

        return redirect()->to('admin/job-posts')->with('message', 'Job post closed.');
    }

    /** Admins moderate the board, so their own posts need no review. */
    private function publishes(): bool
    {
        return auth()->user()->can('jobs.moderate');
    }

    private function own(int $id): object
    {
        $j = db_connect()->table('job_posts')->where('id', $id)->where('posted_by', auth()->id())->get()->getRow();
        if (! $j) {
            throw PageNotFoundException::forPageNotFound();
        }

        return $j;
    }

    private function invalid(array $errors): RedirectResponse
    {
        return redirect()->back()->withInput()->with('field_errors', $errors)->with('error', 'Please fix the highlighted fields.');
    }
}
