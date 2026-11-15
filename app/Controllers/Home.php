<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        $db  = db_connect();
        $now = date('Y-m-d H:i:s');

        $stories = $db->table('alumni_stories s')->select('s.*, p.code AS program')->join('programs p', 'p.id = s.program_id', 'left')
            ->where('s.status', 'published')->where('s.published_at <=', $now)
            ->orderBy('s.is_featured', 'DESC')->orderBy('s.published_at', 'DESC')->limit(4)->get()->getResult();

        return view('home', [
            'title'    => 'Home',
            'facts'    => Site::facts(),
            'featured' => $stories[0] ?? null,
            'stories'  => array_slice($stories, 1, 3),
            'news'     => $db->table('announcements')->where('audience', 'all')->where('published_at <=', $now)->orderBy('is_pinned', 'DESC')->orderBy('published_at', 'DESC')->limit(3)->get()->getResult(),
            'events'   => $db->table('events')->where('status', 'published')->where('starts_at >=', $now)->orderBy('starts_at')->limit(3)->get()->getResult(),
            'jobs'     => $db->table('job_posts')->where('status', 'approved')->groupStart()->where('expires_at', null)->orWhere('expires_at >=', date('Y-m-d'))->groupEnd()->countAllResults(),
        ]);
    }

    public function privacy(): string
    {
        return view('privacy', ['title' => 'Data Privacy Notice']);
    }
}
