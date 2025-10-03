<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function __construct()
    {
        parent::__construct();
    }

    public function index()
    {
        $this->loadView('home', [
            'title' => 'Homepage'
        ]);
    }
}