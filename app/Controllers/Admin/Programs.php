<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Libraries\Audit;
use CodeIgniter\HTTP\RedirectResponse;

/**
 * Colleges and their degree programs. Programs are deactivated rather than deleted, because
 * graduates and reports refer to them.
 */
class Programs extends BaseController
{
    public function index(): string
    {
        $db = db_connect();
        $programs = $db->table('programs p')
            ->select('p.*, (SELECT COUNT(*) FROM graduate_records g WHERE g.program_id = p.id) AS graduates, (SELECT COUNT(*) FROM alumni_profiles ap WHERE ap.program_id = p.id) AS alumni')
            ->orderBy('p.code')->get()->getResult();
        $byCollege = [];
        foreach ($programs as $p) {
            $byCollege[$p->college_id][] = $p;
        }

        return view('admin/programs/index', [
            'title' => 'Campuses and programs',
            'colleges' => $db->table('colleges')->orderBy('name')->get()->getResult(),
            'byCollege' => $byCollege,
        ]);
    }

    public function saveCollege(?int $id = null): RedirectResponse
    {
        $rules = ['code' => 'required|alpha_dash|max_length[20]|is_unique[colleges.code,id,' . (int) $id . ']', 'name' => 'required|max_length[150]'];
        if (! $this->validate($rules)) {
            return redirect()->back()->with('error', implode(' ', $this->validator->getErrors()));
        }
        $data = ['code' => strtoupper(trim((string) $this->request->getPost('code'))), 'name' => trim((string) $this->request->getPost('name')), 'updated_at' => date('Y-m-d H:i:s')];
        $db   = db_connect();
        $id ? $db->table('colleges')->where('id', $id)->update($data) : $db->table('colleges')->insert($data + ['created_at' => date('Y-m-d H:i:s')]);
        Audit::log('college.save', 'colleges', $id ?: (int) $db->insertID(), $data);

        return redirect()->to('admin/programs')->with('message', 'College saved.');
    }

    public function saveProgram(?int $id = null): RedirectResponse
    {
        $rules = [
            'college_id'   => 'required|is_not_unique[colleges.id]',
            'code'         => 'required|regex_match[/^[A-Za-z0-9-]{2,20}$/]|is_unique[programs.code,id,' . (int) $id . ']',
            'name'         => 'required|max_length[150]',
            'degree_level' => 'required|in_list[bachelor,master,doctorate]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->with('error', implode(' ', $this->validator->getErrors()));
        }
        $data = [
            'college_id' => (int) $this->request->getPost('college_id'), 'code' => strtoupper(trim((string) $this->request->getPost('code'))),
            'name' => trim((string) $this->request->getPost('name')), 'degree_level' => $this->request->getPost('degree_level'),
            'is_active' => (int) ($this->request->getPost('is_active') ?? 1), 'updated_at' => date('Y-m-d H:i:s'),
        ];
        $db = db_connect();
        $id ? $db->table('programs')->where('id', $id)->update($data) : $db->table('programs')->insert($data + ['created_at' => date('Y-m-d H:i:s')]);
        Audit::log('program.save', 'programs', $id ?: (int) $db->insertID(), $data);

        return redirect()->to('admin/programs')->with('message', 'Program saved.');
    }
}
