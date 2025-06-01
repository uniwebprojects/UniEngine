<?php

namespace Uniengine\app\controllers;

use Uniengine\system\core\Controller;



class CategoryController extends Controller
{
    public function index(string $lang = null, string $seocat, int $newsid = null, string $seourl = null)
    {
        // return '<br>lang: ' . $lang . '<br>seocat: ' . $seocat . '<br>id: ' . $newsid . '<br>seourl: ' . $seourl;
        if (!$lang) {
            return $this->response->redirect('/' . app('default_lang') . $this->request->getPath(), 301);
        }
        $data = new \StdClass;
        if( $lang ) {
            $data->lang = $lang;
        }

        if ($newsid == null || $seourl == null) {
            $categoryList = explode('/', $seocat);
            return end($categoryList) . '<br>lang: ' . $lang . '<br>seocat: ' . $seocat . '<br>id: ' . $newsid . '<br>seourl: ' . $seourl;
        } else {
            $newsTitle = str_replace('-', ' ', $seourl);
            return $newsid . ' - ' . ucwords($newsTitle) . '<br>lang: ' . $lang . '<br>seocat: ' . $seocat . '<br>id: ' . $newsid . '<br>seourl: ' . $seourl;
        }

        $data->seocat = $seocat;
        $data->newsid = $newsid;
        $data->seourl = $seourl;
        return $this->load->view('category', ['data' => $data]);
    }
}
