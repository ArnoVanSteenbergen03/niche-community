<?php

namespace App\Controllers;

class AboutController extends BaseController
{
    public function __construct()
    {
        parent::__construct();
    }

    public function about()
    {

        self::loadView('/about', [
            'title' => 'About Us'
        ]);
    }

}