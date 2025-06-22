<?php

namespace Uniengine\app\controllers;

use Uniengine\system\core\Controller;
use Uniengine\system\core\Event\Event;



class RegisterController extends Controller
{
    public function index(string $lang = null)
    {
        if (!$lang) {
            return $this->response->redirect('/' . app('default_lang') . $this->request->getPath(), 301);
        }
        $this->data->title = 'Register';
        $this->data->lang = $lang;
        $user = ['id' => 1, 'name' => 'Cavid'];

        return $this->load->view('register', ['data' => $this->data]);
    }

    public function register()
    {
        $post = $this->request->post();

        $validate = $this->request->validator()->setLocale('az')->validate($post, [
            'username'    => 'required|between:3,50',
            'email'       => 'required|email|between:10,80',
            'password'    => 'required|min:8',
            'password2'   => 'required|same:password'
        ]);

        if ($validate->fails()) {
            $this->session->setFlash('errors', $validate->errors());
            return $this->response->back();
        }

        try {
            Event::dispatch('before:user.registered', $post['username']);
            
            // register

            Event::dispatch('after:user.registered', $post['username']);

            $this->session->setFlash('success', 'User registered successfully!');
        } catch (\Exception $e) {
            $this->session->setFlash('errors', ['extension_error' => $e->getMessage()]);
        }

        return $this->response->back();
    }


}
