<?php

namespace Uniengine\app\controller;

use Uniengine\system\core\Controller;



class CategoryController extends Controller
{
    public function index(string $lang = null, string $seocat, int $newsid = null, string $seourl = null)
    {
        $data = new \StdClass;
        if( $lang ) {
            $data->lang = $lang;
        }

        if ($newsid == null || $seourl == null) {
            $categoryList = explode('/', $seocat);
            return end($categoryList);
        } else {
            $newsTitle = str_replace('-', ' ', $seourl);
            return $newsid . ' - ' . ucwords($newsTitle);
        }

        $data->seocat = $seocat;
        $data->newsid = $newsid;
        $data->seourl = $seourl;
        return $this->load->view('category', ['data' => $data]);
    }
}
