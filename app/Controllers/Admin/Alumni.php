<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Libraries\Audit;
use App\Libraries\Mailer;
use App\Libraries\Scope;
use CodeIgniter\Database\BaseBuilder;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;

/**
 * Staff view of alumni accounts: search/filter list, detail page, and the verification actions
 * (approve / reject / bulk-approve). Deans only see their own college (Scope).
 */
class Alumni extends BaseController
{
    private const PER_PAGE = 25;

    public function index(): string
    {
        $f = [
            'status'  => (string) $this->request->getGet('status'),
            'program' => (int) $this->request->getGet('program'),
            'batch'   => (int) $this->request->getGet('batch'),
            'q'       => trim((string) $this->request->getGet('q')),
            'sort'    => in_array($s = (string) $this->request->getGet('sort'), ['reviewed', 'recent', 'name', 'oldest'], true) ? $s : '',
        ];
        $page = max(1, (int) $this->request->getGet('page'));

        // Default order: oldest sign-ups first in the pending queue, latest approvals on Verified, A–Z elsewhere.
        $sort  = $f['sort'] ?: (['pending' => 'oldest', 'verified' => 'reviewed'][$f['status']] ?? 'name');
        $total = $this->filtered($f)->countAllResults();
        $b     = $this->filtered($f)
            ->select('ap.id, ap.student_no, ap.first_name, ap.last_name, ap.batch_year, ap.verification_status, ap.created_at, ap.verified_at, ap.graduate_record_id, p.code AS program, ai.secret AS email');
        match ($sort) {
            // verified_at = when staff approved (or rejected) the account; never-reviewed accounts go last
            'reviewed' => $b->orderBy('ap.verified_at IS NULL', 'ASC', false)->orderBy('ap.verified_at', 'DESC')->orderBy('ap.id', 'DESC'),
            'recent' => $b->orderBy('ap.created_at', 'DESC')->orderBy('ap.id', 'DESC'),
            'oldest' => $b->orderBy('ap.created_at', 'ASC')->orderBy('ap.id', 'ASC'),
            default  => $b->orderBy('ap.last_name', 'ASC')->orderBy('ap.first_name', 'ASC'),
        };
        $rows = $b->limit(self::PER_PAGE, ($page - 1) * self::PER_PAGE)->get()->getResult();

        $db     = db_connect();
        $counts = Scope::apply($db->table('alumni_profiles ap')->join('programs p', 'p.id = ap.program_id')->where('ap.deleted_at', null))
            ->select('ap.verification_status, COUNT(*) AS n')->groupBy('ap.verification_status')->get()->getResultArray();

        return view('admin/alumni/index', [
            'title'    => $f['status'] === 'pending' ? 'Verification queue' : 'Alumni records',
            'rows'     => $rows,
            'filters'  => $f,
            'page'     => $page,
            'pages'    => max(1, (int) ceil($total / self::PER_PAGE)),
            'total'    => $total,
            'counts'   => array_column($counts, 'n', 'verification_status'),
            'programs' => $this->programOptions(),
            'canVerify' => auth()->user()->can('alumni.verify'),
        ]);
    }

    /** Excel export of the alumni list with the same filters as the screen (dean-scoped). */
    public function export(): \CodeIgniter\HTTP\ResponseInterface
    {
        $f = [
            'status'  => (string) $this->request->getGet('status'),
            'program' => (int) $this->request->getGet('program'),
            'batch'   => (int) $this->request->getGet('batch'),
            'q'       => trim((string) $this->request->getGet('q')),
        ];
        $rows = $this->filtered($f)
            ->select("ap.student_no, ap.last_name, ap.first_name, p.code AS program, ap.batch_year, ap.verification_status, ai.secret AS email, ap.contact_no, ap.city,
                e.employment_status, e.position, e.employer_name, e.location_type, e.country, ap.created_at", false)
            ->join('employment_records e', 'e.alumni_id = ap.id AND e.is_current = 1', 'left')
            ->orderBy('ap.last_name')->get()->getResultArray();

        $book  = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $book->getActiveSheet()->setTitle('Alumni');
        $head  = ['Student no.', 'Last name', 'First name', 'Program', 'Batch', 'Account', 'Email', 'Mobile', 'City', 'Current status', 'Position', 'Employer', 'Local/abroad', 'Country', 'Signed up'];
        $sheet->fromArray($head, null, 'A1');
        $data = array_map(static fn ($r) => [
            $r['student_no'], $r['last_name'], $r['first_name'], $r['program'], (int) $r['batch_year'], ucfirst($r['verification_status']),
            $r['email'], $r['contact_no'], $r['city'], ui_label('employmentStatus', $r['employment_status']), $r['position'], $r['employer_name'],
            $r['location_type'] ? ui_label('locationType', $r['location_type']) : null, $r['country'], substr((string) $r['created_at'], 0, 10),
        ], $rows);
        $sheet->fromArray($data, null, 'A2');
        $sheet->getStyle('A1:O1')->getFont()->setBold(true)->getColor()->setRGB('FFFFFF');
        $sheet->getStyle('A1:O1')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('272D3C');
        foreach (range('A', 'O') as $c) {
            $sheet->getColumnDimension($c)->setAutoSize(true);
        }
        $sheet->freezePane('C2');
        $sheet->setAutoFilter('A1:O' . (count($data) + 1));

        $tmp = tempnam(sys_get_temp_dir(), 'alm');
        (new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($book))->save($tmp);
        $bin = file_get_contents($tmp);
        @unlink($tmp);
        Audit::log('alumni.export', null, null, $f + ['rows' => count($data)]);

        return $this->response->download('alumni-' . ($f['status'] ?: 'all') . '-' . date('Y-m-d') . '.xlsx', $bin)
            ->setContentType('application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    }

    public function show(int $id): string
    {
        $a  = $this->find($id);
        $db = db_connect();

        return view('admin/alumni/show', [
            'title'   => "{$a->first_name} {$a->last_name}",
            'a'       => $a,
            'grad'    => $a->graduate_record_id ? $db->table('graduate_records')->where('id', $a->graduate_record_id)->get()->getRow() : null,
            'jobs'    => $db->table('employment_records e')->select('e.*, i.name AS industry')->join('industries i', 'i.id = e.industry_id', 'left')
                ->where('e.alumni_id', $a->id)->orderBy('e.is_current', 'DESC')->orderBy('e.start_date', 'DESC')->get()->getResult(),
            'studies' => $db->table('further_education')->where('alumni_id', $a->id)->get()->getResult(),
            'eligs'   => $db->table('eligibilities')->where('alumni_id', $a->id)->get()->getResult(),
            'consent' => $db->table('consents')->where('user_id', $a->user_id)->orderBy('accepted_at', 'DESC')->get()->getRow(),
            'verifier' => $a->verified_by ? $db->table('users')->select('username')->where('id', $a->verified_by)->get()->getRow() : null,
            'canVerify' => auth()->user()->can('alumni.verify'),
        ]);
    }

    public function approve(int $id): RedirectResponse
    {
        $a = $this->find($id);
        if ($a->verification_status === 'verified') {
            return redirect()->back()->with('message', 'Already verified.');
        }
        $this->setStatus($a, 'verified', null);

        return redirect()->to($this->nextUrl())->with('message', "{$a->first_name} {$a->last_name} verified.");
    }

    public function reject(int $id): RedirectResponse
    {
        $a      = $this->find($id);
        $reason = trim((string) $this->request->getPost('reason'));
        if (mb_strlen($reason) < 5 || mb_strlen($reason) > 255) {
            return redirect()->back()->with('error', 'Please give a short reason (5–255 characters). The alumnus will see it.');
        }
        $this->setStatus($a, 'rejected', $reason);

        return redirect()->to($this->nextUrl())->with('message', "{$a->first_name} {$a->last_name} rejected.");
    }

    /** Approve several pending accounts at once — only those matched to a graduate record. */
    public function bulkApprove(): RedirectResponse
    {
        $ids = array_filter(array_map('intval', (array) $this->request->getPost('ids')));
        if (! $ids) {
            return redirect()->back()->with('error', 'Select at least one account.');
        }
        $done = 0;
        foreach ($ids as $id) {
            $a = $this->find($id, false);
            if ($a && $a->verification_status === 'pending' && $a->graduate_record_id) {
                $this->setStatus($a, 'verified', null);
                $done++;
            }
        }
        $skipped = count($ids) - $done;

        return redirect()->back()->with('message', "{$done} account(s) verified." . ($skipped ? " {$skipped} skipped (not pending or no registrar match)." : ''));
    }

    private function setStatus(object $a, string $status, ?string $reason): void
    {
        $now = date('Y-m-d H:i:s');
        db_connect()->table('alumni_profiles')->where('id', $a->id)->update([
            'verification_status' => $status, 'rejection_reason' => $reason,
            'verified_by' => auth()->id(), 'verified_at' => $now, 'updated_at' => $now,
        ]);
        Audit::log($status === 'verified' ? 'alumni.verify' : 'alumni.reject', 'alumni_profiles', (int) $a->id, $reason ? ['reason' => $reason] : []);
        \App\Libraries\Notify::user((int) $a->user_id, 'verification',
            $status === 'verified' ? 'Welcome! Your alumni account is verified.' : 'We couldn\'t verify your alumni account',
            $status === 'verified' ? 'Surveys, events, the directory and document requests are now open to you.' : $reason, '/alumni');

        if ($a->email) {
            Mailer::send($a->email, $status === 'verified' ? 'Your Northbridge alumni account is verified' : 'About your Northbridge alumni account',
                'verification_result', ['a' => $a, 'status' => $status, 'reason' => $reason], (int) $a->user_id, 'verification', (int) $a->id);
        }
    }

    private function nextUrl(): string
    {
        $back = (string) $this->request->getPost('return');

        return str_starts_with($back, '/admin/') ? $back : '/admin/alumni?status=pending';
    }

    private function base(): BaseBuilder
    {
        $b = db_connect()->table('alumni_profiles ap')
            ->join('programs p', 'p.id = ap.program_id')
            ->join('auth_identities ai', "ai.user_id = ap.user_id AND ai.type = 'email_password'", 'left')
            ->where('ap.deleted_at', null);

        return Scope::apply($b);
    }

    private function filtered(array $f): BaseBuilder
    {
        $b = $this->base();
        if (in_array($f['status'], ['pending', 'verified', 'rejected'], true)) {
            $b->where('ap.verification_status', $f['status']);
        }
        if ($f['program']) {
            $b->where('ap.program_id', $f['program']);
        }
        if ($f['batch']) {
            $b->where('ap.batch_year', $f['batch']);
        }
        if ($f['q'] !== '') {
            $b->groupStart()
                ->like('ap.last_name', $f['q'])->orLike('ap.first_name', $f['q'])
                ->orLike('ap.student_no', $f['q'])->orLike('ai.secret', $f['q'])
                ->orWhere("CONCAT(ap.first_name, ' ', ap.last_name) LIKE " . db_connect()->escape('%' . db_connect()->escapeLikeString($f['q']) . '%'), null, false)
                ->groupEnd();
        }

        return $b;
    }

    private function find(int $id, bool $fail = true): ?object
    {
        $a = $this->base()
            ->select('ap.*, p.code AS program_code, p.name AS program_name, ai.secret AS email, ai.last_used_at')
            ->where('ap.id', $id)->get()->getRow();
        if (! $a && $fail) {
            throw PageNotFoundException::forPageNotFound();
        }

        return $a;
    }

    private function programOptions(): array
    {
        $b = db_connect()->table('programs p')->select('p.id, p.code')->orderBy('p.code');

        return array_column(Scope::apply($b)->get()->getResultArray(), 'code', 'id');
    }
}
