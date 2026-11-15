<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Libraries\Audit;
use App\Libraries\GraduateImport;
use App\Libraries\Invites;
use App\Libraries\Scope;
use CodeIgniter\Database\BaseBuilder;
use CodeIgniter\HTTP\DownloadResponse;
use CodeIgniter\HTTP\RedirectResponse;

/**
 * The Registrar's official graduate list: browse/search, import from Excel/CSV (with a preview
 * step), and create alumni accounts + email invites for graduates who haven't signed up.
 */
class Graduates extends BaseController
{
    private const PER_PAGE = 30;

    public function index(): string
    {
        $f = [
            'program' => (int) $this->request->getGet('program'),
            'batch'   => (int) $this->request->getGet('batch'),
            'account' => (string) $this->request->getGet('account'),
            'q'       => trim((string) $this->request->getGet('q')),
        ];
        $page  = max(1, (int) $this->request->getGet('page'));
        $total = $this->filtered($f)->countAllResults();
        $rows  = $this->filtered($f)
            ->select('g.*, p.code AS program, ap.id AS alumni_id, ap.verification_status')
            ->orderBy('g.year_graduated', 'DESC')->orderBy('g.last_name')
            ->limit(self::PER_PAGE, ($page - 1) * self::PER_PAGE)->get()->getResult();

        $invitable = $this->filtered(['account' => 'none'] + $f)->where('g.email IS NOT NULL')->countAllResults();

        return view('admin/graduates/index', [
            'title'     => 'Graduate list',
            'rows'      => $rows,
            'filters'   => $f,
            'page'      => $page,
            'pages'     => max(1, (int) ceil($total / self::PER_PAGE)),
            'total'     => $total,
            'invitable' => $invitable,
            'programs'  => array_column(db_connect()->table('programs')->orderBy('code')->get()->getResultArray(), 'code', 'id'),
            'canInvite' => auth()->user()->can('alumni.edit'),
        ]);
    }

    public function importForm(): string
    {
        return view('admin/graduates/import', ['title' => 'Import graduates', 'preview' => null]);
    }

    public function importPreview(): string|RedirectResponse
    {
        $file = $this->request->getFile('file');
        if (! $this->validateData([], ['file' => 'uploaded[file]|max_size[file,5120]|ext_in[file,xlsx,xls,csv]'])) {
            return redirect()->back()->with('error', 'Choose an .xlsx, .xls or .csv file up to 5 MB.');
        }

        try {
            $preview = (new GraduateImport())->parse($file->getTempName(), $file->getClientExtension());
        } catch (\Throwable $e) {
            log_message('error', 'Graduate import parse failed: ' . $e->getMessage());

            return redirect()->back()->with('error', 'Could not read that file. Use the template and save as .xlsx or .csv.');
        }
        if (isset($preview['fatal'])) {
            return redirect()->back()->with('error', $preview['fatal']);
        }

        // Keep the parsed rows server-side until the registrar confirms
        $token = bin2hex(random_bytes(16));
        $dir   = WRITEPATH . 'imports';
        is_dir($dir) || mkdir($dir, 0775, true);
        file_put_contents("{$dir}/{$token}.json", json_encode(['user' => auth()->id(), 'rows' => $preview['rows'], 'name' => $file->getClientName()]));

        return view('admin/graduates/import', ['title' => 'Import graduates', 'preview' => $preview, 'token' => $token, 'fileName' => $file->getClientName()]);
    }

    public function importConfirm(): RedirectResponse
    {
        $token = (string) $this->request->getPost('token');
        $path  = WRITEPATH . 'imports/' . $token . '.json';
        if (! preg_match('/^[a-f0-9]{32}$/', $token) || ! is_file($path)) {
            return redirect()->to('admin/graduates/import')->with('error', 'That import expired. Please upload the file again.');
        }
        $data = json_decode(file_get_contents($path), true);
        @unlink($path);
        if ((int) $data['user'] !== (int) auth()->id()) {
            return redirect()->to('admin/graduates/import')->with('error', 'That import belongs to another user.');
        }

        [$inserted, $updated] = (new GraduateImport())->apply($data['rows'], (int) auth()->id());
        Audit::log('graduates.import', 'graduate_records', null, ['file' => $data['name'], 'inserted' => $inserted, 'updated' => $updated]);

        return redirect()->to('admin/graduates')->with('message', "Import done: {$inserted} added, {$updated} updated.");
    }

    public function template(): DownloadResponse
    {
        $csv = "student_no,last_name,first_name,middle_name,sex,birthdate,program_code,year_graduated,semester,honors,email\n"
            . "2022-00101,Dela Cruz,Juan,Santos,male,2004-02-17,BSIT,2026,2nd,,juan.delacruz@example.test\n";

        return $this->response->download('graduate-list-template.csv', $csv);
    }

    /** Create accounts + send invites: for ticked rows, or for every invitable graduate in the current filter. */
    public function invite(): RedirectResponse
    {
        if (! auth()->user()->can('alumni.edit')) {
            return redirect()->back()->with('error', 'You do not have permission to create alumni accounts.');
        }

        $ids = array_filter(array_map('intval', (array) $this->request->getPost('ids')));
        if ($this->request->getPost('scope') === 'filtered') {
            $f   = ['program' => (int) $this->request->getPost('program'), 'batch' => (int) $this->request->getPost('batch'), 'account' => 'none', 'q' => trim((string) $this->request->getPost('q'))];
            $ids = array_column($this->filtered($f)->select('g.id')->where('g.email IS NOT NULL')->limit(500)->get()->getResultArray(), 'id');
        }
        if (! $ids) {
            return redirect()->back()->with('error', 'Select graduates who have an email and no account yet.');
        }

        $result = (new Invites())->createForGraduates($ids, (int) auth()->id());
        $msg    = "{$result['created']} account(s) created and invited.";
        if ($result['skipped']) {
            $msg .= " {$result['skipped']} skipped (already has an account, no email, or email in use).";
        }

        return redirect()->back()->with('message', $msg);
    }

    private function filtered(array $f): BaseBuilder
    {
        $b = db_connect()->table('graduate_records g')
            ->join('programs p', 'p.id = g.program_id')
            ->join('alumni_profiles ap', 'ap.graduate_record_id = g.id AND ap.deleted_at IS NULL', 'left');
        Scope::apply($b);
        if ($f['program']) {
            $b->where('g.program_id', $f['program']);
        }
        if ($f['batch']) {
            $b->where('g.year_graduated', $f['batch']);
        }
        if ($f['account'] === 'none') {
            $b->where('ap.id', null);
        } elseif ($f['account'] === 'has') {
            $b->where('ap.id IS NOT NULL');
        }
        if ($f['q'] !== '') {
            $b->groupStart()->like('g.last_name', $f['q'])->orLike('g.first_name', $f['q'])->orLike('g.student_no', $f['q'])->orLike('g.email', $f['q'])->groupEnd();
        }

        return $b;
    }
}
