<?php

namespace Uniengine\app\controller;

use Uniengine\system\core\Controller;



class ContactController extends Controller
{
    public function index()
    {
        $language = $this->load->language('en/contact');
        $content = $this->load->view('contact', compact('language'));
        $this->response->setOutput($content);
        return $this->response->output();
    }

    public function send()
    {
        if($this->request->post('message'))
        {
            $this->session->setFlash('success', $this->request->post('message'));
            return $this->response->redirect('/contact');
        }
    }
}
