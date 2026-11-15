<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

/**
 * Read-only audit log of staff and privacy actions.
 */
class Audit extends BaseController
{
    public function index(): string
    {
        $action = trim((string) $this->request->getGet('action'));
        $page   = max(1, (int) $this->request->getGet('page'));
        $b      = static function () use ($action) {
            $q = db_connect()->table('audit_logs a')->join('users u', 'u.id = a.user_id', 'left')
                ->join('auth_identities ai', "ai.user_id = a.user_id AND ai.type = 'email_password'", 'left');
            if ($action !== '') {
                $q->like('a.action', $action, 'after');
            }

            return $q;
        };
        $total = $b()->countAllResults();

        return view('admin/audit/index', [
            'title'   => 'Audit log',
            'rows'    => $b()->select('a.*, u.username, ai.secret AS email')->orderBy('a.id', 'DESC')->limit(50, ($page - 1) * 50)->get()->getResult(),
            'actions' => array_column(db_connect()->table('audit_logs')->select("SUBSTRING_INDEX(action, '.', 1) AS a", false)->distinct()->get()->getResultArray(), 'a'),
            'action'  => $action, 'page' => $page, 'pages' => max(1, (int) ceil($total / 50)), 'total' => $total,
        ]);
    }
}
