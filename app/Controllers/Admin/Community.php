<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Libraries\Audit;
use App\Libraries\Notify;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;

/**
 * Community moderation: reported posts first; hide, restore or delete.
 */
class Community extends BaseController
{
    public function index(): string
    {
        $view = $this->request->getGet('view') ?: 'reported';
        $b    = db_connect()->table('community_posts c')
            ->select("c.*, ap.first_name, ap.last_name, ap.batch_year, ap.id AS author_id, p.code AS program,
                (SELECT GROUP_CONCAT(DISTINCT r.reason SEPARATOR '; ') FROM community_reports r WHERE r.post_id = c.id) AS reasons", false)
            ->join('alumni_profiles ap', 'ap.id = c.alumni_id')->join('programs p', 'p.id = ap.program_id');
        match ($view) {
            'hidden' => $b->where('c.status', 'hidden'),
            'all'    => $b->where('c.status', 'visible'),
            default  => $b->where('c.status', 'visible')->where('c.report_count >', 0),
        };
        $db = db_connect();

        return view('admin/community/index', [
            'title' => 'Community', 'view' => $view,
            'rows'  => $b->orderBy($view === 'reported' ? 'c.report_count' : 'c.created_at', 'DESC')->limit(80)->get()->getResult(),
            'counts' => [
                'reported' => $db->table('community_posts')->where('status', 'visible')->where('report_count >', 0)->countAllResults(),
                'all'      => $db->table('community_posts')->where('status', 'visible')->countAllResults(),
                'hidden'   => $db->table('community_posts')->where('status', 'hidden')->countAllResults(),
            ],
        ]);
    }

    public function moderate(int $id, string $action): RedirectResponse
    {
        $db   = db_connect();
        $post = $db->table('community_posts c')->select('c.*, ap.user_id')->join('alumni_profiles ap', 'ap.id = c.alumni_id')->where('c.id', $id)->get()->getRow();
        if (! $post) {
            throw PageNotFoundException::forPageNotFound();
        }
        if ($action === 'delete') {
            $db->table('community_posts')->where('id', $id)->delete();
        } else {
            $db->table('community_posts')->where('id', $id)->update([
                'status' => $action === 'hide' ? 'hidden' : 'visible', 'moderated_by' => auth()->id(), 'updated_at' => date('Y-m-d H:i:s'),
                'report_count' => $action === 'restore' ? 0 : $post->report_count,
            ]);
            if ($action === 'restore') {
                $db->table('community_reports')->where('post_id', $id)->delete();
            }
        }
        if ($action !== 'restore') {
            Notify::user((int) $post->user_id, 'community', 'Your community post was removed', 'It did not meet the community guidelines. Contact the Alumni Office if you think this is a mistake.', '/alumni/community');
        }
        Audit::log('community.' . $action, 'community_posts', $id);

        return redirect()->back()->with('message', ['hide' => 'Post hidden.', 'restore' => 'Post restored and reports cleared.', 'delete' => 'Post deleted.'][$action]);
    }
}
