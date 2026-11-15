<?php

namespace App\Controllers\Alumni;

use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;

/**
 * Alumni browse published events and RSVP (verified accounts), and read announcements.
 */
class Events extends AlumniController
{
    public function index(): string|RedirectResponse
    {
        if (! $p = $this->profile()) {
            return $this->noProfile();
        }
        $db  = db_connect();
        $now = date('Y-m-d H:i:s');
        $q   = static fn () => $db->table('events e')
            ->select("e.*, (SELECT COUNT(*) FROM event_rsvps x WHERE x.event_id = e.id AND x.status = 'going') AS going, r.status AS my_rsvp")
            ->join('event_rsvps r', 'r.event_id = e.id AND r.alumni_id = ' . (int) $p->id, 'left')
            ->whereIn('e.status', ['published', 'cancelled']);

        return view('alumni/events/index', [
            'title'         => 'Events',
            'upcoming'      => $q()->where('e.starts_at >=', $now)->orderBy('e.starts_at')->get()->getResult(),
            'past'          => $q()->where('e.starts_at <', $now)->orderBy('e.starts_at', 'DESC')->limit(6)->get()->getResult(),
            'announcements' => $db->table('announcements')->where('published_at <=', $now)->whereIn('audience', ['all', 'alumni'])
                ->orderBy('is_pinned', 'DESC')->orderBy('published_at', 'DESC')->limit(10)->get()->getResult(),
        ]);
    }

    public function show(int $id): string|RedirectResponse
    {
        if (! $p = $this->profile()) {
            return $this->noProfile();
        }
        $db = db_connect();
        $e  = $db->table('events')->where('id', $id)->whereIn('status', ['published', 'cancelled'])->get()->getRow();
        if (! $e) {
            throw PageNotFoundException::forPageNotFound();
        }
        $going = $db->table('event_rsvps')->where('event_id', $id)->where('status', 'going')->countAllResults();
        $mine  = $db->table('event_rsvps')->where('event_id', $id)->where('alumni_id', $p->id)->get()->getRow();
        $batch = $db->table('event_rsvps r')->select('ap.id, ap.first_name, ap.last_name, ap.photo_path')
            ->join('alumni_profiles ap', 'ap.id = r.alumni_id')->where('r.event_id', $id)->where('r.status', 'going')
            ->where('ap.batch_year', $p->batch_year)->where('ap.privacy_show_in_directory', 1)->where('ap.id !=', $p->id)->limit(8)->get()->getResult();

        return view('alumni/events/show', [
            'title' => $e->title, 'e' => $e, 'going' => $going, 'mine' => $mine, 'batchmates' => $batch,
            'canRsvp' => $p->verification_status === 'verified' && $e->status === 'published' && $e->starts_at > date('Y-m-d H:i:s'),
            'full' => $e->capacity && $going >= $e->capacity, 'profile' => $p,
        ]);
    }

    public function rsvp(int $id): RedirectResponse
    {
        if (! $p = $this->profile()) {
            return $this->noProfile();
        }
        $status = (string) $this->request->getPost('status');
        if (! in_array($status, ['going', 'maybe', 'not_going'], true)) {
            return redirect()->back()->with('error', 'Choose Going, Maybe or Can\'t go.');
        }
        $db = db_connect();
        $e  = $db->table('events')->where('id', $id)->where('status', 'published')->where('starts_at >', date('Y-m-d H:i:s'))->get()->getRow();
        if (! $e || $p->verification_status !== 'verified') {
            return redirect()->back()->with('error', 'RSVP is not available for this event.');
        }

        $db->transStart();
        $mine = $db->table('event_rsvps')->where('event_id', $id)->where('alumni_id', $p->id)->get()->getRow();
        if ($status === 'going' && $e->capacity && ($mine->status ?? null) !== 'going') {
            // Lock the event row so two last-seat RSVPs can't both get in
            $db->query('SELECT id FROM events WHERE id = ? FOR UPDATE', [$id]);
            $going = $db->table('event_rsvps')->where('event_id', $id)->where('status', 'going')->countAllResults();
            if ($going >= $e->capacity) {
                $db->transComplete();

                return redirect()->back()->with('error', 'Sorry, this event is full. You can mark Maybe to stay posted.');
            }
        }
        $now = date('Y-m-d H:i:s');
        if ($mine) {
            $db->table('event_rsvps')->where('id', $mine->id)->update(['status' => $status, 'updated_at' => $now]);
        } else {
            $db->table('event_rsvps')->insert(['event_id' => $id, 'alumni_id' => $p->id, 'status' => $status, 'created_at' => $now, 'updated_at' => $now]);
        }
        $db->transComplete();

        return redirect()->to("alumni/events/{$id}")->with('message', ['going' => 'See you there!', 'maybe' => 'Got it — we\'ll keep you posted.', 'not_going' => 'Thanks for letting us know.'][$status]);
    }

    public function announcement(int $id): string|RedirectResponse
    {
        $a = db_connect()->table('announcements')->where('id', $id)->where('published_at <=', date('Y-m-d H:i:s'))->whereIn('audience', ['all', 'alumni'])->get()->getRow();
        if (! $a) {
            throw PageNotFoundException::forPageNotFound();
        }

        return view('alumni/events/announcement', ['title' => $a->title, 'a' => $a]);
    }
}
