<?php

namespace App\Controllers\Alumni;

use App\Libraries\Audit;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * "My data and privacy": consent history, download everything we hold about you (JSON), and ask
 * the office to correct or delete your data (RA 10173 rights).
 */
class Privacy extends AlumniController
{
    public function index(): string
    {
        $db = db_connect();

        return view('alumni/privacy', [
            'title'    => 'My data and privacy',
            'consents' => $db->table('consents')->where('user_id', auth()->id())->orderBy('accepted_at', 'DESC')->get()->getResult(),
            'requests' => $db->table('privacy_requests')->where('user_id', auth()->id())->orderBy('created_at', 'DESC')->get()->getResult(),
            'profile'  => $this->profile(),
        ]);
    }

    public function download(): ResponseInterface
    {
        $db  = db_connect();
        $uid = auth()->id();
        $p   = $this->profile();
        $aid = $p->id ?? 0;

        $answers = $db->table('survey_answers a')->select('s.title AS survey, q.question_text AS question, COALESCE(o.label, a.answer_text) AS answer, r.submitted_at')
            ->join('survey_responses r', 'r.id = a.response_id')->join('surveys s', 's.id = r.survey_id')
            ->join('survey_questions q', 'q.id = a.question_id')->join('survey_options o', 'o.id = a.option_id', 'left')
            ->where('r.alumni_id', $aid)->orderBy('r.submitted_at')->orderBy('q.sort_order')->get()->getResultArray();

        $data = [
            'exported_at'       => date('c'),
            'account'           => ['email' => auth()->user()->email, 'created_at' => (string) auth()->user()->created_at],
            'profile'           => $p ? array_diff_key((array) $p, array_flip(['photo_path', 'verified_by'])) : null,
            'employment'        => $db->table('employment_records')->where('alumni_id', $aid)->get()->getResultArray(),
            'further_education' => $db->table('further_education')->where('alumni_id', $aid)->get()->getResultArray(),
            'eligibilities'     => $db->table('eligibilities')->where('alumni_id', $aid)->get()->getResultArray(),
            'survey_answers'    => $answers,
            'event_rsvps'       => $db->table('event_rsvps r')->select('e.title, e.starts_at, r.status')->join('events e', 'e.id = r.event_id')->where('r.alumni_id', $aid)->get()->getResultArray(),
            'job_posts'         => $db->table('job_posts')->select('title, company, status, created_at')->where('posted_by', $uid)->get()->getResultArray(),
            'consents'          => $db->table('consents')->select('version, accepted_at, ip_address')->where('user_id', $uid)->get()->getResultArray(),
            'emails_sent'       => $db->table('notifications_log')->select('type, sent_at')->where('user_id', $uid)->get()->getResultArray(),
        ];
        Audit::log('privacy.download', 'users', (int) $uid);

        return $this->response->download('my-northbridge-data-' . date('Y-m-d') . '.json', json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES))
            ->setContentType('application/json');
    }

    public function request(): RedirectResponse
    {
        $type    = (string) $this->request->getPost('type');
        $details = trim((string) $this->request->getPost('details'));
        if (! in_array($type, ['correction', 'deletion'], true)) {
            return redirect()->back()->with('error', 'Choose what you would like us to do.');
        }
        if ($type === 'correction' && mb_strlen($details) < 10) {
            return redirect()->back()->withInput()->with('error', 'Tell us what needs correcting.');
        }
        $db = db_connect();
        if ($db->table('privacy_requests')->where('user_id', auth()->id())->where('type', $type)->where('status', 'pending')->countAllResults()) {
            return redirect()->back()->with('error', 'You already have a pending request of this kind.');
        }
        $db->table('privacy_requests')->insert(['user_id' => auth()->id(), 'type' => $type, 'details' => mb_substr($details, 0, 2000) ?: null, 'created_at' => date('Y-m-d H:i:s')]);
        Audit::log('privacy.request', 'privacy_requests', (int) $db->insertID(), ['type' => $type]);

        return redirect()->to('alumni/privacy')->with('message', 'Request sent. The Data Protection Officer will respond within 15 working days.');
    }
}
