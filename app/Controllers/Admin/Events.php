<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Libraries\Audit;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Staff manage alumni events and see who RSVP'd.
 */
class Events extends BaseController
{
    public function index(): string
    {
        $when = $this->request->getGet('when') === 'past' ? 'past' : 'upcoming';
        $now  = date('Y-m-d H:i:s');
        $rows = db_connect()->table('events e')
            ->select("e.*, SUM(r.status = 'going') AS going, SUM(r.status = 'maybe') AS maybe")
            ->join('event_rsvps r', 'r.event_id = e.id', 'left')
            ->where($when === 'past' ? 'e.starts_at <' : 'e.starts_at >=', $now)
            ->groupBy('e.id')->orderBy('e.starts_at', $when === 'past' ? 'DESC' : 'ASC')->get()->getResult();

        return view('admin/events/index', ['title' => 'Events', 'rows' => $rows, 'when' => $when]);
    }

    public function show(int $id): string
    {
        $e   = $this->find($id);
        $att = db_connect()->table('event_rsvps r')
            ->select('r.status, r.updated_at, ap.id AS alumni_id, ap.first_name, ap.last_name, ap.batch_year, p.code AS program')
            ->join('alumni_profiles ap', 'ap.id = r.alumni_id')->join('programs p', 'p.id = ap.program_id')
            ->where('r.event_id', $id)->orderBy("FIELD(r.status, 'going', 'maybe', 'not_going')", '', false)->orderBy('ap.last_name')
            ->get()->getResult();

        return view('admin/events/show', ['title' => $e->title, 'e' => $e, 'attendees' => $att]);
    }

    public function form(?int $id = null): string
    {
        return view('admin/events/form', ['title' => $id ? 'Edit event' : 'New event', 'e' => $id ? $this->find($id) : null]);
    }

    public function save(?int $id = null): RedirectResponse
    {
        if ($id) {
            $this->find($id);
        }
        $rules = [
            'title'       => 'required|max_length[200]',
            'description' => 'permit_empty|max_length[5000]',
            'venue'       => 'required|max_length[200]',
            'starts_at'   => 'required|valid_date[Y-m-d\TH:i]',
            'ends_at'     => 'permit_empty|valid_date[Y-m-d\TH:i]',
            'capacity'    => 'permit_empty|is_natural_no_zero|less_than[100000]',
            'status'      => 'required|in_list[draft,published,cancelled]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('field_errors', $this->validator->getErrors())->with('error', 'Please fix the highlighted fields.');
        }
        $p     = fn ($k) => ($v = trim((string) $this->request->getPost($k))) === '' ? null : $v;
        $start = str_replace('T', ' ', $p('starts_at')) . ':00';
        $end   = $p('ends_at') ? str_replace('T', ' ', $p('ends_at')) . ':00' : null;
        if ($end && $end <= $start) {
            return redirect()->back()->withInput()->with('field_errors', ['ends_at' => 'End must be after the start.']);
        }
        $data = ['title' => $p('title'), 'description' => $p('description'), 'venue' => $p('venue'), 'starts_at' => $start, 'ends_at' => $end,
            'capacity' => $p('capacity'), 'status' => $p('status'), 'updated_at' => date('Y-m-d H:i:s')];
        $db = db_connect();
        if ($id) {
            $db->table('events')->where('id', $id)->update($data);
        } else {
            $db->table('events')->insert($data + ['created_by' => auth()->id(), 'created_at' => date('Y-m-d H:i:s')]);
            $id = (int) $db->insertID();
        }
        Audit::log('event.save', 'events', $id, ['status' => $data['status']]);

        return redirect()->to("admin/events/{$id}")->with('message', 'Event saved.');
    }

    public function attendees(int $id): ResponseInterface
    {
        $e    = $this->find($id);
        $rows = db_connect()->table('event_rsvps r')
            ->select('r.status, ap.student_no, ap.last_name, ap.first_name, p.code AS program, ap.batch_year, ai.secret AS email, ap.contact_no')
            ->join('alumni_profiles ap', 'ap.id = r.alumni_id')->join('programs p', 'p.id = ap.program_id')
            ->join('auth_identities ai', "ai.user_id = ap.user_id AND ai.type = 'email_password'", 'left')
            ->where('r.event_id', $id)->whereIn('r.status', ['going', 'maybe'])->orderBy('ap.last_name')->get()->getResultArray();
        $out = fopen('php://temp', 'w+');
        fwrite($out, "\xEF\xBB\xBF");
        fputcsv($out, ['RSVP', 'Student no.', 'Last name', 'First name', 'Program', 'Batch', 'Email', 'Mobile']);
        foreach ($rows as $r) {
            fputcsv($out, array_values($r));
        }
        rewind($out);
        Audit::log('event.export_attendees', 'events', $id);

        return $this->response->download(url_title($e->title, '-', true) . '-attendees.csv', stream_get_contents($out))->setContentType('text/csv');
    }

    private function find(int $id): object
    {
        $e = db_connect()->table('events')->where('id', $id)->get()->getRow();
        if (! $e) {
            throw PageNotFoundException::forPageNotFound();
        }

        return $e;
    }
}
