<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Libraries\Audit;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;

/**
 * News posts from the Alumni Office. Scheduled posts appear once their publish time passes.
 */
class Announcements extends BaseController
{
    public function index(): string
    {
        return view('admin/announcements/index', [
            'title' => 'Announcements',
            'rows'  => db_connect()->table('announcements')->orderBy('is_pinned', 'DESC')->orderBy('published_at', 'DESC')->get()->getResult(),
        ]);
    }

    public function form(?int $id = null): string
    {
        return view('admin/announcements/form', ['title' => $id ? 'Edit announcement' : 'New announcement', 'a' => $id ? $this->find($id) : null]);
    }

    public function save(?int $id = null): RedirectResponse
    {
        if ($id) {
            $this->find($id);
        }
        $rules = [
            'title'        => 'required|max_length[200]',
            'body'         => 'required|max_length[10000]',
            'audience'     => 'required|in_list[all,alumni,staff]',
            'published_at' => 'permit_empty|valid_date[Y-m-d\TH:i]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('field_errors', $this->validator->getErrors())->with('error', 'Please fix the highlighted fields.');
        }
        $pub  = trim((string) $this->request->getPost('published_at'));
        $data = [
            'title' => trim((string) $this->request->getPost('title')), 'body' => trim((string) $this->request->getPost('body')),
            'audience' => $this->request->getPost('audience'), 'is_pinned' => (int) $this->request->getPost('is_pinned'),
            'published_at' => $this->request->getPost('draft') ? null : ($pub ? str_replace('T', ' ', $pub) . ':00' : date('Y-m-d H:i:s')),
            'updated_at' => date('Y-m-d H:i:s'),
        ];
        $db = db_connect();
        if ($id) {
            $db->table('announcements')->where('id', $id)->update($data);
        } else {
            $db->table('announcements')->insert($data + ['created_by' => auth()->id(), 'created_at' => date('Y-m-d H:i:s')]);
            $id = (int) $db->insertID();
        }
        Audit::log('announcement.save', 'announcements', $id);

        return redirect()->to('admin/announcements')->with('message', 'Announcement saved.');
    }

    public function delete(int $id): RedirectResponse
    {
        $this->find($id);
        db_connect()->table('announcements')->where('id', $id)->delete();
        Audit::log('announcement.delete', 'announcements', $id);

        return redirect()->to('admin/announcements')->with('message', 'Announcement deleted.');
    }

    private function find(int $id): object
    {
        $a = db_connect()->table('announcements')->where('id', $id)->get()->getRow();
        if (! $a) {
            throw PageNotFoundException::forPageNotFound();
        }

        return $a;
    }
}
