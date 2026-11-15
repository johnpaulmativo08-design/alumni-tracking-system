<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        return view('home', ['title' => 'Home']);
    }

    public function privacy(): string
    {
        return view('privacy', ['title' => 'Data Privacy Notice']);
    }
}
