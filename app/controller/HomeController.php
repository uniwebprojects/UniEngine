<?php

namespace Uniengine\app\controller;

use Uniengine\system\core\Controller;



class HomeController extends Controller
{
    public function index(string $name = null)
    {
        $data = new \StdClass;
        $data->title = 'Kateqoriya';
        $data->name = $name;
        return $this->load->view('main', ['data' => $data]);
    }
}
