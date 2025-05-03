<?php

namespace Uniengine\app\controller;

use Uniengine\system\core\Controller;



class HomeController extends Controller
{
    public function index(string $lang = null)
    {
        $data = new \StdClass;
        $data->lang = $lang;
        return $this->load->view('main', ['data' => $data]);
    }
}
