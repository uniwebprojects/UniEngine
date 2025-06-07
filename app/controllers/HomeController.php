<?php

namespace Uniengine\app\controllers;

use Uniengine\system\core\Controller;



class HomeController extends Controller
{
    public function index(string $lang = null)
    {
        if (!$lang) {
            return $this->response->redirect('/' . app('default_lang'), 301);
        }
        $this->data->lang = $lang;
        $this->data->title = 'Main page';
        $this->data->categories = [
            [
                'id' => 1,
                'name' => 'Elektronik',
                'children' => [
                    [
                        'id' => 2,
                        'name' => 'Bilgisayarlar',
                        'children' => [
                            ['id' => 3, 'name' => 'Dizüstü Bilgisayarlar', 'children' => []],
                            ['id' => 4, 'name' => 'Masaüstü Bilgisayarlar', 'children' => []],
                        ],
                    ],
                    [
                        'id' => 5,
                        'name' => 'Telefonlar',
                        'children' => [
                            ['id' => 6, 'name' => 'Akıllı Telefonlar', 'children' => []],
                            ['id' => 7, 'name' => 'Sabit Telefonlar', 'children' => []],
                        ],
                    ],
                ],
            ],
            [
                'id' => 8,
                'name' => 'Ev & Yaşam',
                'children' => [
                    [
                        'id' => 9,
                        'name' => 'Mobilya',
                        'children' => [
                            ['id' => 10, 'name' => 'Yatak Odası', 'children' => []],
                            ['id' => 11, 'name' => 'Oturma Odası', 'children' => []],
                        ],
                    ],
                    [
                        'id' => 12,
                        'name' => 'Mutfak',
                        'children' => [
                            ['id' => 13, 'name' => 'Mutfak Gereçleri', 'children' => []],
                            ['id' => 14, 'name' => 'Beyaz Eşya', 'children' => []],
                        ],
                    ],
                ],
            ],
        ];

        return $this->load->view('main', ['data' => $this->data]);
    }
}
