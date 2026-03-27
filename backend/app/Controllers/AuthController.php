<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;
use App\Models\AuthUserModel;
use App\Libraries\JWT;

class AuthController extends ResourceController
{
    protected $modelName = 'App\Models\AuthUserModel';
    protected $format    = 'json';

    public function register()
    {
        $model = new AuthUserModel();
        
        $data = [
            'email'      => $this->request->getPost('email'),
            'first_name' => $this->request->getPost('first_name'),
            'last_name'  => $this->request->getPost('last_name'),
            'password'   => password_hash($this->request->getPost('password'), PASSWORD_BCRYPT),
        ];

        if (!$model->validate($data)) {
            return $this->respond([
                'message' => 'Validation failed',
                'errors'  => $model->errors(),
            ], 400);
        }

        if ($model->save($data)) {
            $userId = $model->getInsertID();
            return $this->respond([
                'message' => 'User registered successfully',
                'user_id' => $userId,
            ], 201);
        }

        return $this->respond([
            'message' => 'Failed to register user',
        ], 500);
    }

    public function login()
    {
        $email    = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        if (!$email || !$password) {
            return $this->respond([
                'message' => 'Email and password are required',
            ], 400);
        }

        $model = new AuthUserModel();
        $user  = $model->where('email', $email)->first();

        if (!$user || !password_verify($password, $user['password'])) {
            return $this->respond([
                'message' => 'Invalid email or password',
            ], 401);
        }

        $jwt = new JWT();
        $token = $jwt->generateToken([
            'id'    => $user['id'],
            'email' => $user['email'],
            'name'  => $user['first_name'] . ' ' . $user['last_name'],
        ]);

        return $this->respond([
            'message' => 'Login successful',
            'token'   => $token,
            'user'    => [
                'id'         => $user['id'],
                'email'      => $user['email'],
                'first_name' => $user['first_name'],
                'last_name'  => $user['last_name'],
            ],
        ], 200);
    }
}
