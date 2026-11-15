<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Libraries\Audit;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;

/**
 * Messages from the public contact form.
 */
class Inbox extends BaseController
{
    public const TOPICS = ['general' => 'General', 'account' => 'Account', 'records' => 'Records', 'events' => 'Events', 'partnership' => 'Partnership'];

    public function index(): string
    {
        $status = $this->request->getGet('status') ?: 'new';
        $b      = db_connect()->table('contact_messages');
        if ($status !== 'all') {
            $b->where('status', $status);
        }

        return view('admin/inbox/index', ['title' => 'Contact inbox', 'status' => $status,
            'counts' => array_column(db_connect()->table('contact_messages')->select('status, COUNT(*) AS n')->groupBy('status')->get()->getResultArray(), 'n', 'status'),
            'rows'   => $b->orderBy('created_at', 'DESC')->limit(100)->get()->getResult()]);
    }

    public function show(int $id): string
    {
        $db = db_connect();
        $m  = $db->table('contact_messages')->where('id', $id)->get()->getRow();
        if (! $m) {
            throw PageNotFoundException::forPageNotFound();
        }
        if ($m->status === 'new') {
            $db->table('contact_messages')->where('id', $id)->update(['status' => 'read']);
            $m->status = 'read';
        }

        return view('admin/inbox/show', ['title' => 'Message from ' . $m->name, 'm' => $m]);
    }

    public function status(int $id): RedirectResponse
    {
        $s = (string) $this->request->getPost('status');
        if (! in_array($s, ['new', 'read', 'replied'], true)) {
            return redirect()->back();
        }
        db_connect()->table('contact_messages')->where('id', $id)->update(['status' => $s]);
        Audit::log('inbox.' . $s, 'contact_messages', $id);

        return redirect()->to('admin/inbox')->with('message', $s === 'replied' ? 'Marked as replied.' : 'Updated.');
    }
}
