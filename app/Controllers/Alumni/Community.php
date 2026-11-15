<?php

namespace App\Controllers\Alumni;

use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;

/**
 * Alumni community feed: verified alumni share updates, achievements, questions and opportunities.
 * Posts can be reported; the Alumni Office moderates. Hidden posts disappear from the feed.
 */
class Community extends AlumniController
{
    public const KINDS = ['update' => ['Update', 'message-circle'], 'achievement' => ['Achievement', 'award'], 'question' => ['Question', 'help-circle'], 'opportunity' => ['Opportunity', 'briefcase']];

    public function index(): string|RedirectResponse
    {
        if (! $p = $this->profile()) {
            return $this->noProfile();
        }
        $kind = (string) $this->request->getGet('kind');
        $mine = $this->request->getGet('show') === 'mine';
        $b    = db_connect()->table('community_posts c')
            ->select('c.*, ap.first_name, ap.last_name, ap.batch_year, ap.photo_path, ap.id AS author_id, pr.code AS program,
                (SELECT COUNT(*) FROM community_reports r WHERE r.post_id = c.id AND r.reporter_id = ' . (int) $p->id . ') AS i_reported', false)
            ->join('alumni_profiles ap', 'ap.id = c.alumni_id')->join('programs pr', 'pr.id = ap.program_id')
            ->where('c.status', 'visible');
        if (isset(self::KINDS[$kind])) {
            $b->where('c.kind', $kind);
        }
        if ($mine) {
            $b->where('c.alumni_id', $p->id);
        }

        return view('alumni/community', [
            'title' => 'Community', 'me' => $p, 'kind' => $kind, 'mine' => $mine,
            'posts' => $b->orderBy('c.created_at', 'DESC')->limit(40)->get()->getResult(),
            'batchCount' => db_connect()->table('alumni_profiles')->where('batch_year', $p->batch_year)->where('program_id', $p->program_id)->where('verification_status', 'verified')->countAllResults(),
        ]);
    }

    public function post(): RedirectResponse
    {
        if (! $p = $this->profile()) {
            return $this->noProfile();
        }
        if ($p->verification_status !== 'verified') {
            return redirect()->back()->with('error', 'Posting opens once your account is verified.');
        }
        if (! $this->validate(['body' => 'required|min_length[5]|max_length[2000]', 'kind' => 'required|in_list[' . implode(',', array_keys(self::KINDS)) . ']'])) {
            return redirect()->back()->withInput()->with('error', 'Write at least a few words (up to 2,000 characters).');
        }
        $recent = db_connect()->table('community_posts')->where('alumni_id', $p->id)->where('created_at >', date('Y-m-d H:i:s', strtotime('-1 minute')))->countAllResults();
        if ($recent) {
            return redirect()->back()->withInput()->with('error', 'Please wait a minute before posting again.');
        }
        $now = date('Y-m-d H:i:s');
        db_connect()->table('community_posts')->insert(['alumni_id' => $p->id, 'kind' => $this->request->getPost('kind'),
            'body' => trim((string) $this->request->getPost('body')), 'created_at' => $now, 'updated_at' => $now]);

        return redirect()->to('alumni/community')->with('message', 'Posted to the community.');
    }

    public function report(int $id): RedirectResponse
    {
        if (! $p = $this->profile()) {
            return $this->noProfile();
        }
        $db   = db_connect();
        $post = $db->table('community_posts')->where('id', $id)->where('status', 'visible')->get()->getRow();
        if (! $post || (int) $post->alumni_id === (int) $p->id) {
            throw PageNotFoundException::forPageNotFound();
        }
        $reason = mb_substr(trim((string) $this->request->getPost('reason')) ?: 'Inappropriate content', 0, 255);
        if (! $db->table('community_reports')->where('post_id', $id)->where('reporter_id', $p->id)->countAllResults()) {
            $db->table('community_reports')->insert(['post_id' => $id, 'reporter_id' => $p->id, 'reason' => $reason, 'created_at' => date('Y-m-d H:i:s')]);
            $db->table('community_posts')->where('id', $id)->set('report_count', 'report_count + 1', false)->update();
        }

        return redirect()->back()->with('message', 'Thanks — the Alumni Office will review this post.');
    }

    public function delete(int $id): RedirectResponse
    {
        if (! $p = $this->profile()) {
            return $this->noProfile();
        }
        $n = db_connect()->table('community_posts')->where('id', $id)->where('alumni_id', $p->id)->delete();

        return redirect()->back()->with('message', 'Your post was deleted.');
    }
}
