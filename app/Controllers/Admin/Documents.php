<?php

namespace App\Controllers\Admin;

use App\Controllers\Alumni\Documents as AlumniDocuments;
use App\Controllers\BaseController;
use App\Libraries\Audit;
use App\Libraries\Notify;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;

/**
 * Document request processing: move each request along; the alumnus is notified each time.
 */
class Documents extends BaseController
{
    public function index(): string
    {
        $status = $this->request->getGet('status') ?: 'open';
        $b = db_connect()->table('document_requests d')
            ->select('d.*, ap.first_name, ap.last_name, ap.student_no, ap.batch_year, ap.id AS alumni_id, p.code AS program')
            ->join('alumni_profiles ap', 'ap.id = d.alumni_id')->join('programs p', 'p.id = ap.program_id');
        $status === 'open' ? $b->whereIn('d.status', ['pending', 'processing', 'ready']) : $b->where('d.status', $status);
        $counts = array_column(db_connect()->table('document_requests')->select('status, COUNT(*) AS n')->groupBy('status')->get()->getResultArray(), 'n', 'status');

        return view('admin/documents/index', [
            'title' => 'Document requests', 'status' => $status, 'counts' => $counts,
            'rows'  => $b->orderBy("FIELD(d.status, 'pending', 'processing', 'ready', 'released', 'declined')", '', false)->orderBy('d.created_at')->limit(150)->get()->getResult(),
        ]);
    }

    public function status(int $id): RedirectResponse
    {
        $db = db_connect();
        $r  = $db->table('document_requests d')->select('d.*, ap.user_id')->join('alumni_profiles ap', 'ap.id = d.alumni_id')->where('d.id', $id)->get()->getRow();
        if (! $r) {
            throw PageNotFoundException::forPageNotFound();
        }
        $new  = (string) $this->request->getPost('status');
        $note = mb_substr(trim((string) $this->request->getPost('note')), 0, 255) ?: null;
        if (! isset(AlumniDocuments::STATUS[$new])) {
            return redirect()->back()->with('error', 'Unknown status.');
        }
        if ($new === 'declined' && ! $note) {
            return redirect()->back()->with('error', 'Add a short note explaining why the request was declined.');
        }
        $db->table('document_requests')->where('id', $id)->update(['status' => $new, 'staff_note' => $note ?? $r->staff_note, 'handled_by' => auth()->id(), 'updated_at' => date('Y-m-d H:i:s')]);
        $doc = AlumniDocuments::TYPES[$r->document_type][0];
        Notify::user((int) $r->user_id, 'document', "{$doc}: " . AlumniDocuments::STATUS[$new], $note ?? ($new === 'ready' ? 'Bring a valid ID when you pick it up.' : null), '/alumni/documents');
        Audit::log('documents.status', 'document_requests', $id, ['status' => $new]);

        return redirect()->back()->with('message', 'Request updated and the alumnus was notified.');
    }
}
