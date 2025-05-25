<?php

namespace Uniengine\app\controller;

use Uniengine\system\core\Controller;



class HomeController extends Controller
{
    public function index(string $lang = null)
    {
        $this->data->lang = $lang;
        $this->data->title = 'Main page';
        return $this->load->view('main', ['data' => $this->data]);
    }
}
