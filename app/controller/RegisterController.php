<?php

namespace Uniengine\app\controller;

use Uniengine\system\core\Controller;



class RegisterController extends Controller
{
    public function index()
    {
        $data = new \StdClass;
        $data->title = 'Register';
        return $this->load->view('register', ['data' => $data]);
    }

    public function register()
    {
    	$post = $this->request->post();

    	$validate = $this->request->validate($post, [
    		'username'    => 'required|between:3,50',
    		'email'       => 'required|email|between:10,80',
    		'password'    => 'required|min:8',
    		'password2'   => 'required|same:password'
    	]);

        // exit;

        if ($validate->fails()) {
            $this->session->setFlash('errors', $validate->errors());
            return $this->response->redirect('/register');
        }

        $this->session->setFlash('success', 'You have registered successfully!');
        return $this->response->redirect('/register');
    }
}
