<?php

namespace Uniengine\app\controller;

use Uniengine\system\core\Controller;



class HomeController extends Controller
{
    public function index()
    {
        $data = new \StdClass;
        $data->title = 'Kateqoriya';
        return $this->load->view('main', ['data' => $data]);
    }
}
