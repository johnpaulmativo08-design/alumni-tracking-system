<?php

namespace App\Controllers\Alumni;

use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;

class Notifications extends AlumniController
{
    public function index(): string
    {
        return view('alumni/notifications', [
            'title' => 'Notifications',
            'items' => db_connect()->table('notifications')->where('user_id', auth()->id())->orderBy('created_at', 'DESC')->limit(60)->get()->getResult(),
        ]);
    }

    /** Mark as read and go to the linked page. */
    public function open(int $id): RedirectResponse
    {
        $db = db_connect();
        $n  = $db->table('notifications')->where('id', $id)->where('user_id', auth()->id())->get()->getRow();
        if (! $n) {
            throw PageNotFoundException::forPageNotFound();
        }
        if (! $n->read_at) {
            $db->table('notifications')->where('id', $id)->update(['read_at' => date('Y-m-d H:i:s')]);
        }
        $url = $n->url && str_starts_with($n->url, '/') && ! str_starts_with($n->url, '//') ? $n->url : '/alumni/notifications';

        return redirect()->to(site_url(ltrim($url, '/')));
    }

    public function readAll(): RedirectResponse
    {
        db_connect()->table('notifications')->where('user_id', auth()->id())->where('read_at', null)->update(['read_at' => date('Y-m-d H:i:s')]);

        return redirect()->to('alumni/notifications')->with('message', 'All caught up.');
    }
}
