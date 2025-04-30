<?php

namespace Uniengine\app\controller;

use Uniengine\system\core\Controller;



class HomeController extends Controller
{
    public function index(string $name = null)
    {
        return view('main');
    }
}
