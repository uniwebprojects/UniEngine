<?php

namespace Uniengine\app\controller;

use Uniengine\system\core\Controller;



class CategoryController extends Controller
{
    public function index(string $lang = null, string $seocat, int $newsid, string $seourl)
    {
        $data = new \StdClass;
        if( $lang ) {
            $data->lang = $lang;
        }
        $data->seocat = $seocat;
        $data->newsid = $newsid;
        $data->seourl = $seourl;
        return $this->load->view('category', ['data' => $data]);
    }
}
