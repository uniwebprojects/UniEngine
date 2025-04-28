<?php

namespace Uniengine\app\controller;

use Uniengine\system\core\Controller;



class ContactController extends Controller
{
    public function index()
    {
        $language = $this->load->language("en.contact");
        $content = $this->load->view('contact');
        $this->response->setOutput($content);
        return $this->response->output();
    }

    public function send()
    {
        if($this->request->post('message'))
        {
            $language = $this->load->language("en.contact");
            $this->session->setFlash('success', $language['contact_success']);
            return $this->response->redirect('/contact');
        }
    }
}
