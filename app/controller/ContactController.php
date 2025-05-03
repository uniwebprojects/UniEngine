<?php

namespace Uniengine\app\controller;

use Uniengine\system\core\Controller;



class ContactController extends Controller
{
    public function index()
    {
        $data = new \StdClass;
        $language = $this->load->language("en.contact");

        $data->title = $language['contact_heading'];

        $content = $this->load->view('contact', ['data' => $data]);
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
