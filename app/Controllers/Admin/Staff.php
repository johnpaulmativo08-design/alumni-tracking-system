<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Libraries\Audit;
use App\Libraries\Invites;
use App\Libraries\Mailer;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\Shield\Entities\User;

/**
 * Super admin manages staff accounts: create (with an invite link), change role, enable/disable.
 */
class Staff extends BaseController
{
    private const ROLES = ['superadmin', 'officer', 'registrar', 'dean'];

    public function index(): string
    {
        $db   = db_connect();
        $rows = $db->table('users u')
            ->select("u.id, u.username, u.active, u.status, u.last_active, u.created_at, ai.secret AS email, g.group, GROUP_CONCAT(c.code SEPARATOR ', ') AS colleges, GROUP_CONCAT(c.id) AS college_ids", false)
            ->join('auth_groups_users g', 'g.user_id = u.id')
            ->join('auth_identities ai', "ai.user_id = u.id AND ai.type = 'email_password'", 'left')
            ->join('dean_assignments da', 'da.user_id = u.id', 'left')->join('colleges c', 'c.id = da.college_id', 'left')
            ->whereIn('g.group', self::ROLES)->where('u.deleted_at', null)
            ->groupBy('u.id, g.group, ai.secret')->orderBy("FIELD(g.group, 'superadmin', 'officer', 'registrar', 'dean')", '', false)->get()->getResult();

        return view('admin/staff/index', [
            'title' => 'Staff accounts', 'rows' => $rows, 'groups' => setting('AuthGroups.groups'),
            'colleges' => array_column($db->table('colleges')->orderBy('name')->get()->getResultArray(), 'name', 'id'),
        ]);
    }

    public function create(): RedirectResponse
    {
        $rules = [
            'email'      => 'required|valid_email|max_length[150]|is_unique[auth_identities.secret]',
            'username'   => 'required|alpha_numeric_punct|min_length[3]|max_length[30]|is_unique[users.username]',
            'role'       => 'required|in_list[' . implode(',', self::ROLES) . ']',
            'college_id' => 'permit_empty|is_not_unique[colleges.id]',
        ];
        if (! $this->validate($rules, ['email' => ['is_unique' => 'That email already has an account.'], 'username' => ['is_unique' => 'That username is taken.']])) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }
        $role = (string) $this->request->getPost('role');
        if ($role === 'dean' && ! $this->request->getPost('college_id')) {
            return redirect()->back()->withInput()->with('error', 'Choose the college this dean is responsible for.');
        }

        $users = auth()->getProvider();
        $db    = db_connect();
        $db->transStart();
        $user = new User(['username' => trim((string) $this->request->getPost('username')), 'email' => strtolower(trim((string) $this->request->getPost('email'))), 'password' => bin2hex(random_bytes(24))]);
        $users->save($user);
        $user = $users->findById($users->getInsertID());
        $user->addGroup($role);
        $user->activate();
        if ($role === 'dean') {
            $db->table('dean_assignments')->insert(['user_id' => $user->id, 'college_id' => (int) $this->request->getPost('college_id')]);
        }
        $token = (new Invites())->issue((int) $user->id, (int) auth()->id());
        $db->transComplete();

        Mailer::send($user->email, 'Your Northbridge Alumni Office staff account', 'staff_invite',
            ['name' => $user->username, 'role' => setting('AuthGroups.groups')[$role]['title'], 'url' => site_url('invite/' . $token), 'days' => Invites::LIFETIME_DAYS],
            (int) $user->id, 'invite', (int) $user->id);
        Audit::log('staff.create', 'users', (int) $user->id, ['role' => $role]);

        return redirect()->to('admin/staff')->with('message', "Account created for {$user->email}. An invite link was emailed.");
    }

    public function role(int $id): RedirectResponse
    {
        $user = $this->staff($id);
        if ((int) $id === (int) auth()->id()) {
            return redirect()->back()->with('error', 'You can\'t change your own role.');
        }
        $role = (string) $this->request->getPost('role');
        if (! in_array($role, self::ROLES, true)) {
            return redirect()->back()->with('error', 'Unknown role.');
        }
        $db = db_connect();
        $db->transStart();
        $user->syncGroups($role);
        $db->table('dean_assignments')->where('user_id', $id)->delete();
        if ($role === 'dean') {
            $cid = (int) $this->request->getPost('college_id');
            if (! $cid) {
                $db->transRollback();

                return redirect()->back()->with('error', 'Choose a college for the dean.');
            }
            $db->table('dean_assignments')->insert(['user_id' => $id, 'college_id' => $cid]);
        }
        $db->transComplete();
        Audit::log('staff.role', 'users', $id, ['role' => $role]);

        return redirect()->to('admin/staff')->with('message', 'Role updated.');
    }

    public function toggle(int $id): RedirectResponse
    {
        $user = $this->staff($id);
        if ((int) $id === (int) auth()->id()) {
            return redirect()->back()->with('error', 'You can\'t disable your own account.');
        }
        if ($user->isBanned()) {
            $user->unBan();
            $msg = 'Account enabled.';
        } else {
            $user->ban('Disabled by an administrator.');
            $msg = 'Account disabled. They can no longer log in.';
        }
        Audit::log($user->isBanned() ? 'staff.disable' : 'staff.enable', 'users', $id);

        return redirect()->to('admin/staff')->with('message', $msg);
    }

    private function staff(int $id): User
    {
        $user = auth()->getProvider()->findById($id);
        if (! $user || ! array_intersect($user->getGroups(), self::ROLES)) {
            throw PageNotFoundException::forPageNotFound();
        }

        return $user;
    }
}
