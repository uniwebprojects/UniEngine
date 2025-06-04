<?php

namespace Uniengine\app\controllers;

use Uniengine\system\core\Controller;



class UserController extends Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->response->setHeader('Content-Type','application/json');
    }

    public array $users = [
            ['id' => 1, 'name' => 'Ali'],
            ['id' => 2, 'name' => 'Ayşe'],
            ['id' => 3, 'name' => 'Mehmet'],
        ];

    public function index()
    {
        $this->response->setOutput(json_encode(['status' => 'success', 'data' => $this->users]));
        return $this->response->output();
    }

    public function get()
    {
        $id = $this->request->post('id');

        if (!$id) {
            return null;
        }

        $filteredUsers = array_filter($this->users, function($user) use ($id) {
            return $user['id'] == $id;
        });

        $user = reset($filteredUsers);
        $this->response->setOutput(json_encode(['status' => 'success', 'data' => $user]));

        return $this->response->output();
    }
}
