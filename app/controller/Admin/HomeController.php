<?php

namespace Uniengine\app\controller\Admin;

use Uniengine\system\core\Controller;



class HomeController extends Controller
{
    public function index()
    {
        return $this->load->view('admin.contact');
    }
}
