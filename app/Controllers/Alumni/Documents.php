<?php

namespace App\Controllers\Alumni;

use App\Libraries\Audit;
use CodeIgniter\HTTP\RedirectResponse;

/**
 * Document requests: alumni certificates and copies of records, processed by the Registrar /
 * Alumni Office. Alumni see each request's progress; staff updates send a notification.
 */
class Documents extends AlumniController
{
    public const TYPES = [
        'alumni_certificate' => ['Certificate of alumni membership', 'Proof that you are a verified member of the Alumni Association.'],
        'good_moral'         => ['Certificate of good moral character', 'Often required for employment and further studies.'],
        'transcript_copy'    => ['Certified copy of transcript of records', 'Issued by the Registrar. Fees are paid on release.'],
        'diploma_copy'       => ['Certified true copy of diploma', 'Issued by the Registrar.'],
        'alumni_id_card'     => ['Alumni ID card', 'Grants library and campus access. Bring a valid ID on pickup.'],
    ];
    public const DELIVERY = ['pickup' => 'Pick up at the Alumni Office', 'courier' => 'Courier (fees on delivery)', 'email' => 'Email (digital copy, where allowed)'];
    public const STATUS   = ['pending' => 'Received', 'processing' => 'Being prepared', 'ready' => 'Ready for release', 'released' => 'Released', 'declined' => 'Declined'];

    public function index(): string|RedirectResponse
    {
        if (! $p = $this->profile()) {
            return $this->noProfile();
        }

        return view('alumni/documents', [
            'title' => 'Document requests', 'profile' => $p,
            'rows'  => db_connect()->table('document_requests')->where('alumni_id', $p->id)->orderBy('created_at', 'DESC')->get()->getResult(),
        ]);
    }

    public function request(): RedirectResponse
    {
        if (! $p = $this->profile()) {
            return $this->noProfile();
        }
        if ($p->verification_status !== 'verified') {
            return redirect()->back()->with('error', 'Document requests open once your account is verified.');
        }
        $rules = [
            'document_type' => 'required|in_list[' . implode(',', array_keys(self::TYPES)) . ']',
            'purpose'       => 'required|min_length[3]|max_length[255]',
            'copies'        => 'required|is_natural_no_zero|less_than_equal_to[5]',
            'delivery'      => 'required|in_list[' . implode(',', array_keys(self::DELIVERY)) . ']',
        ];
        if (! $this->validate($rules)) {
            return $this->invalid($this->validator->getErrors());
        }
        $db = db_connect();
        $open = $db->table('document_requests')->where('alumni_id', $p->id)->where('document_type', $this->request->getPost('document_type'))
            ->whereIn('status', ['pending', 'processing'])->countAllResults();
        if ($open) {
            return redirect()->back()->with('error', 'You already have an open request for this document.');
        }
        $now = date('Y-m-d H:i:s');
        $db->table('document_requests')->insert([
            'alumni_id' => $p->id, 'document_type' => $this->request->getPost('document_type'), 'purpose' => trim((string) $this->request->getPost('purpose')),
            'copies' => (int) $this->request->getPost('copies'), 'delivery' => $this->request->getPost('delivery'), 'created_at' => $now, 'updated_at' => $now,
        ]);
        Audit::log('documents.request', 'document_requests', (int) $db->insertID());

        return redirect()->to('alumni/documents')->with('message', 'Request received. We\'ll notify you as it moves along — usually 3–5 working days.');
    }

    public function cancel(int $id): RedirectResponse
    {
        if (! $p = $this->profile()) {
            return $this->noProfile();
        }
        db_connect()->table('document_requests')->where('id', $id)->where('alumni_id', $p->id)->where('status', 'pending')->delete();

        return redirect()->to('alumni/documents')->with('message', 'Request cancelled.');
    }
}
