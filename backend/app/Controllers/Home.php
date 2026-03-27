<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index()
    {
        return $this->response->setJSON([
            'message' => 'CodeIgniter API Server Running',
            'version' => '1.0.0',
            'endpoints' => [
                'auth' => [
                    'post' => '/api/auth/register',
                    'post' => '/api/auth/login',
                ],
                'users' => [
                    'post' => '/api/users/create',
                    'get' => '/api/users/all',
                    'get' => '/api/users/{id}',
                ],
                'teachers' => [
                    'get' => '/api/teachers/all',
                    'get' => '/api/teachers/{id}',
                ],
            ],
        ]);
    }
}
