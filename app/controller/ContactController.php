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
        $post = $this->request->post();

        $validator = $this->request->validate($post, [
            'name'    => 'required|min:3|max:30',
            'email'   => 'required|email|max:80',
            'message' => 'required|min:10'
        ], [
            'email.email'   => 'E-poçt formatı səhvdir!',
            'message.min'   => 'Mesaj minimum :min simvol olmalıdır!'
        ]);

        if ($validator->fails()) {
            $this->session->setFlash('errors', $validator->errors());
            return $this->response->redirect('/contact');
        }

        $language = $this->load->language("en.contact");
        $this->session->setFlash('success', $language['contact_success']);
        return $this->response->redirect('/contact');
    }
}
