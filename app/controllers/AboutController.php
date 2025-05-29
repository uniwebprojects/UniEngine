<?php

namespace Uniengine\app\controllers;

use Uniengine\system\core\Controller;



class AboutController extends Controller
{
    public function index(string $lang = null)
    {
        if (!$lang) {
            return $this->response->redirect('/' . app('default_lang') . $this->request->getPath(), 301);
        }
        $this->data->lang = $lang;
        $this->data->title = 'About';
        $this->data->url = $this->request->getFullUrl();

        $content = $this->load->view('about', ['data' => $this->data]);
        $this->response->setOutput($content);
        return $this->response->output();
    }
}
