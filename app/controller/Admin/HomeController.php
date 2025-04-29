<?php

namespace Uniengine\app\controller\Admin;

use Uniengine\system\core\Controller;



class HomeController extends Controller
{
    public function index()
    {
        $data = new \StdClass;
        $data->title = 'Admin Panel';
        return $this->load->view('main', ['data' => $data]);
    }
}
