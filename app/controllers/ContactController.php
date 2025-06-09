<?php

namespace Uniengine\app\controllers;

use Uniengine\system\core\Controller;



class ContactController extends Controller
{
    public function index(string $lang = null)
    {
        if (!$lang) {
            return $this->response->redirect('/' . app('default_lang') . $this->request->getPath(), 301);
        }
        $this->data->language = $this->load->language("$lang.contact");
        $this->data->lang = $lang;
        $this->data->title = $this->data->language['contact_heading'];
        $this->data->url = $this->request->getFullUrl();
        $this->data->slug = 'contact';

        $content = $this->load->view('contact', ['data' => $this->data]);
        $this->response->setOutput($content);
        return $this->response->output();
    }

    public function send(string $lang = null)
    {
        if (!$lang) {
            $lang = app('default_lang');
        }

        $post = $this->request->post();

        $validator = $this->request->validator()
            ->setLocale($lang)
            ->validate($post, [
                'name'    => 'required|min:3|max:30',
                'email'   => 'required|email|max:80',
                'message' => 'required|min:10'
            ]);



        if ($validator->fails()) {
            $this->session->setFlash('errors', $validator->errors());
            $this->session->setFlash('old_input', $post);
            return $this->response->back();
        }

        $language = $this->load->language("$lang.contact");
        $this->session->setFlash('success', $language['contact_success']);
        return $this->response->back();
    }
}
