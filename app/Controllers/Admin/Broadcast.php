<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Libraries\Audit;
use App\Libraries\Notify;
use CodeIgniter\HTTP\RedirectResponse;

/**
 * Send an in-app notification (the portal bell) to all verified alumni, one batch, or one program.
 */
class Broadcast extends BaseController
{
    public function index(): string
    {
        $db = db_connect();

        return view('admin/broadcast/index', [
            'title'    => 'Broadcast notifications',
            'programs' => array_column($db->table('programs')->orderBy('code')->get()->getResultArray(), 'code', 'id'),
            'recent'   => $db->table('audit_logs')->where('action', 'notifications.broadcast')->orderBy('id', 'DESC')->limit(8)->get()->getResult(),
        ]);
    }

    public function send(): RedirectResponse
    {
        $rules = ['title' => 'required|max_length[200]', 'body' => 'permit_empty|max_length[500]', 'url' => 'permit_empty|max_length[255]',
            'batch' => 'permit_empty|is_natural|less_than_equal_to[' . date('Y') . ']', 'program' => 'permit_empty|is_not_unique[programs.id]'];
        $errors = $this->validate($rules) ? [] : $this->validator->getErrors();
        $url    = trim((string) $this->request->getPost('url'));
        if ($url !== '' && ! preg_match('#^/[a-z0-9/_\-?=&]*$#i', $url)) {
            $errors['url'] = 'Use a page on this site, like /alumni/surveys.';
        }
        if ($errors) {
            return redirect()->back()->withInput()->with('field_errors', $errors)->with('error', 'Please fix the highlighted fields.');
        }
        $b = db_connect()->table('alumni_profiles')->select('user_id')->where('verification_status', 'verified')->where('deleted_at', null);
        if ($batch = (int) $this->request->getPost('batch')) {
            $b->where('batch_year', $batch);
        }
        if ($program = (int) $this->request->getPost('program')) {
            $b->where('program_id', $program);
        }
        $ids = array_column($b->get()->getResultArray(), 'user_id');
        if (! $ids) {
            return redirect()->back()->withInput()->with('error', 'No verified alumni match that audience.');
        }
        $title = trim((string) $this->request->getPost('title'));
        $n     = Notify::many($ids, 'broadcast', $title, trim((string) $this->request->getPost('body')) ?: null, trim((string) $this->request->getPost('url')) ?: null);
        Audit::log('notifications.broadcast', null, null, ['title' => $title, 'batch' => $batch ?: 'all', 'program' => $program ?: 'all', 'recipients' => $n]);

        return redirect()->to('admin/notifications')->with('message', "Sent to {$n} alumni.");
    }
}
