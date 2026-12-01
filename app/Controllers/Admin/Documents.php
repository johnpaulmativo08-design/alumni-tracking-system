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

    /** Icon per document type (Tabler icon names), used in the list and the detail page. */
    public const ICONS = ['alumni_certificate' => 'certificate', 'good_moral' => 'shield-check', 'transcript_copy' => 'file-text', 'diploma_copy' => 'school', 'alumni_id_card' => 'id-badge-2'];

    /** Full request: who asked, what, how it is delivered, and every status change so far (from the audit log). */
    public function show(int $id): string
    {
        $db = db_connect();
        $r  = $db->table('document_requests d')
            ->select('d.*, ap.first_name, ap.last_name, ap.student_no, ap.batch_year, ap.contact_no, ap.city, ap.id AS alumni_id, p.code AS program, p.name AS program_name, ai.secret AS email, hu.username AS handled_by_name')
            ->join('alumni_profiles ap', 'ap.id = d.alumni_id')->join('programs p', 'p.id = ap.program_id')
            ->join('auth_identities ai', "ai.user_id = ap.user_id AND ai.type = 'email_password'", 'left')
            ->join('users hu', 'hu.id = d.handled_by', 'left')
            ->where('d.id', $id)->get()->getRow();
        if (! $r) {
            throw PageNotFoundException::forPageNotFound();
        }
        $history = $db->table('audit_logs l')->select('l.details, l.created_at, u.username')->join('users u', 'u.id = l.user_id', 'left')
            ->where('l.action', 'documents.status')->where('l.entity', 'document_requests')->where('l.entity_id', $id)
            ->orderBy('l.created_at')->get()->getResult();

        return view('admin/documents/show', ['title' => 'Document request #' . $id, 'r' => $r, 'history' => $history]);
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
