<?php

namespace Uniengine\app\controller;

use Uniengine\system\core\Controller;
use Uniengine\system\core\Event;



class RegisterController extends Controller
{
    public function index()
    {
        $this->data->title = 'Register';

        $user = ['id' => 1, 'name' => 'Cavid'];
        $this->data->event = Event::dispatch('user.registered', $user);

        return $this->load->view('register', ['data' => $this->data]);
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

        if ($validate->fails()) {
            $this->session->setFlash('errors', $validate->errors());
            return $this->response->redirect('/register');
        }

        $this->session->setFlash('success', 'You have registered successfully!');
        return $this->response->redirect('/register');
    }
}
