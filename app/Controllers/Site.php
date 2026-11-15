<?php

namespace App\Controllers;

use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;

/**
 * Public alumni website (no login): about, stories, news, events, careers, public directory,
 * contact. Only published / approved / opted-in content is shown.
 */
class Site extends BaseController
{
    public function about(): string
    {
        return view('site/about', ['title' => 'About the Alumni Association', 'facts' => $this->facts()]);
    }

    public function stories(): string
    {
        $db = db_connect();

        return view('site/stories', [
            'title'   => 'Alumni stories',
            'stories' => $db->table('alumni_stories s')->select('s.*, p.code AS program')->join('programs p', 'p.id = s.program_id', 'left')
                ->where('s.status', 'published')->where('s.published_at <=', date('Y-m-d H:i:s'))
                ->orderBy('s.is_featured', 'DESC')->orderBy('s.published_at', 'DESC')->get()->getResult(),
        ]);
    }

    public function story(string $slug): string
    {
        $db = db_connect();
        $s  = $db->table('alumni_stories s')->select('s.*, p.name AS program_name, p.code AS program')->join('programs p', 'p.id = s.program_id', 'left')
            ->where('s.slug', $slug)->where('s.status', 'published')->where('s.published_at <=', date('Y-m-d H:i:s'))->get()->getRow();
        if (! $s) {
            throw PageNotFoundException::forPageNotFound();
        }

        return view('site/story', ['title' => $s->title, 's' => $s,
            'more' => $db->table('alumni_stories')->where('status', 'published')->where('id !=', $s->id)->where('published_at <=', date('Y-m-d H:i:s'))
                ->orderBy('published_at', 'DESC')->limit(3)->get()->getResult()]);
    }

    public function news(): string
    {
        return view('site/news', ['title' => 'News and announcements',
            'items' => db_connect()->table('announcements')->where('audience', 'all')->where('published_at <=', date('Y-m-d H:i:s'))
                ->orderBy('is_pinned', 'DESC')->orderBy('published_at', 'DESC')->limit(30)->get()->getResult()]);
    }

    public function newsItem(int $id): string
    {
        $a = db_connect()->table('announcements')->where('id', $id)->where('audience', 'all')->where('published_at <=', date('Y-m-d H:i:s'))->get()->getRow();
        if (! $a) {
            throw PageNotFoundException::forPageNotFound();
        }

        return view('site/news_item', ['title' => $a->title, 'a' => $a]);
    }

    public function events(): string
    {
        $db  = db_connect();
        $now = date('Y-m-d H:i:s');
        $q   = static fn () => $db->table('events e')->select("e.*, (SELECT COUNT(*) FROM event_rsvps r WHERE r.event_id = e.id AND r.status = 'going') AS going")
            ->whereIn('e.status', ['published', 'cancelled']);

        return view('site/events', ['title' => 'Events and reunions',
            'upcoming' => $q()->where('e.starts_at >=', $now)->orderBy('e.starts_at')->get()->getResult(),
            'past'     => $q()->where('e.starts_at <', $now)->orderBy('e.starts_at', 'DESC')->limit(6)->get()->getResult()]);
    }

    public function event(int $id): string
    {
        $e = db_connect()->table('events')->where('id', $id)->whereIn('status', ['published', 'cancelled'])->get()->getRow();
        if (! $e) {
            throw PageNotFoundException::forPageNotFound();
        }
        $going = db_connect()->table('event_rsvps')->where('event_id', $id)->where('status', 'going')->countAllResults();

        return view('site/event', ['title' => $e->title, 'e' => $e, 'going' => $going]);
    }

    public function careers(): string
    {
        $q = trim((string) $this->request->getGet('q'));
        $b = db_connect()->table('job_posts j')->select('j.*, i.name AS industry')->join('industries i', 'i.id = j.industry_id', 'left')
            ->where('j.status', 'approved')->groupStart()->where('j.expires_at', null)->orWhere('j.expires_at >=', date('Y-m-d'))->groupEnd();
        if ($q !== '') {
            $b->groupStart()->like('j.title', $q)->orLike('j.company', $q)->orLike('j.location', $q)->groupEnd();
        }

        return view('site/careers', ['title' => 'Career opportunities', 'q' => $q, 'rows' => $b->orderBy('j.created_at', 'DESC')->limit(60)->get()->getResult()]);
    }

    public function career(int $id): string
    {
        $j = db_connect()->table('job_posts j')->select('j.*, i.name AS industry')->join('industries i', 'i.id = j.industry_id', 'left')
            ->where('j.id', $id)->where('j.status', 'approved')->get()->getRow();
        if (! $j) {
            throw PageNotFoundException::forPageNotFound();
        }

        return view('site/career', ['title' => $j->title, 'j' => $j]);
    }

    public function directory(): string
    {
        $f = ['q' => trim((string) $this->request->getGet('q')), 'program' => (int) $this->request->getGet('program'), 'batch' => (int) $this->request->getGet('batch')];
        $b = db_connect()->table('alumni_profiles ap')->select('ap.id, ap.first_name, ap.last_name, ap.batch_year, ap.headline, p.code AS program, p.name AS program_name')
            ->join('programs p', 'p.id = ap.program_id')
            ->where('ap.verification_status', 'verified')->where('ap.privacy_public', 1)->where('ap.deleted_at', null);
        if ($f['q'] !== '') {
            $b->groupStart()->like('ap.first_name', $f['q'])->orLike('ap.last_name', $f['q'])->orLike('ap.headline', $f['q'])->groupEnd();
        }
        if ($f['program']) {
            $b->where('ap.program_id', $f['program']);
        }
        if ($f['batch']) {
            $b->where('ap.batch_year', $f['batch']);
        }

        return view('site/directory', ['title' => 'Alumni directory', 'filters' => $f,
            'rows' => $b->orderBy('ap.last_name')->limit(120)->get()->getResult(),
            'programs' => array_column(db_connect()->table('programs')->where('is_active', 1)->orderBy('code')->get()->getResultArray(), 'code', 'id')]);
    }

    public function contact(): string
    {
        return view('site/contact', ['title' => 'Contact and support']);
    }

    public function sendContact(): RedirectResponse
    {
        if (trim((string) $this->request->getPost('website')) !== '') {
            return redirect()->to('contact')->with('message', 'Thank you — your message was sent.'); // honeypot: silently drop bots
        }
        $rules = [
            'name'    => 'required|max_length[120]',
            'email'   => 'required|valid_email|max_length[150]',
            'topic'   => 'required|in_list[general,account,records,events,partnership]',
            'message' => 'required|min_length[10]|max_length[4000]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('field_errors', $this->validator->getErrors())->with('error', 'Please check the highlighted fields.');
        }
        db_connect()->table('contact_messages')->insert([
            'name' => trim((string) $this->request->getPost('name')), 'email' => strtolower(trim((string) $this->request->getPost('email'))),
            'topic' => $this->request->getPost('topic'), 'message' => trim((string) $this->request->getPost('message')),
            'ip_address' => $this->request->getIPAddress(), 'created_at' => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to('contact')->with('message', 'Thank you — your message reached the Alumni Office. We reply within 2 working days.');
    }

    /** Real figures for the public pages (no invented numbers). */
    public static function facts(): array
    {
        $db       = db_connect();
        $verified = $db->table('alumni_profiles')->where('verification_status', 'verified')->where('deleted_at', null)->countAllResults();
        $working  = $db->table('alumni_profiles ap')->join('employment_records e', 'e.alumni_id = ap.id AND e.is_current = 1')
            ->where('ap.verification_status', 'verified')->whereIn('e.employment_status', ['employed', 'self_employed'])->countAllResults();
        $labor    = $db->table('alumni_profiles ap')->join('employment_records e', 'e.alumni_id = ap.id AND e.is_current = 1')
            ->where('ap.verification_status', 'verified')->whereIn('e.employment_status', ['employed', 'self_employed', 'unemployed'])->countAllResults();

        return [
            'graduates' => $db->table('graduate_records')->countAllResults(),
            'members'   => $verified,
            'programs'  => $db->table('programs')->where('is_active', 1)->countAllResults(),
            'colleges'  => $db->table('colleges')->countAllResults(),
            'rate'      => $labor ? round($working / $labor * 100) : null,
            'abroad'    => $db->table('alumni_profiles ap')->join('employment_records e', 'e.alumni_id = ap.id AND e.is_current = 1')
                ->where('ap.verification_status', 'verified')->where('e.location_type', 'abroad')->select('e.country')->distinct()->countAllResults(),
            'batches'   => (int) $db->table('graduate_records')->select('COUNT(DISTINCT year_graduated) AS n', false)->get()->getRow()->n,
        ];
    }
}
