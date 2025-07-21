<?php

namespace Uniengine\app\controllers\Admin;

use Uniengine\system\core\Controller;



class AuthController extends Controller
{
    public function index()
    {
        return $this->load->view('admin.login');
    }

    public function login()
    {
        $username = trim($this->request->post('username')) ?? '';
        $password = trim($this->request->post('password')) ?? '';

        if($username == 'admin' && $password == 'admin') {
            $this->session->set('admin', 'admin');
            return $this->response->redirect(app('admin_path') . '/');
        }
        
        $this->session->setFlash('old_input', $this->request->post());
        $this->session->setFlash('error', 'Wrong username or password!');
        return $this->response->back();
    }

    public function logout()
    {
        $this->session->remove('admin');
        return $this->response->redirect(app('admin_path') . '/login');
    }
}
