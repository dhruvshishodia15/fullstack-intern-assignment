<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;
use App\Models\AuthUserModel;
use App\Models\TeacherModel;

class UserController extends ResourceController
{
    protected $format = 'json';

    public function create()
    {
        $db = \Config\Database::connect();
        $db->transStart();

        try {
            // Validate input
            $rules = [
                'email'           => 'required|valid_email|is_unique[auth_user.email]',
                'first_name'      => 'required|min_length[2]',
                'last_name'       => 'required|min_length[2]',
                'password'        => 'required|min_length[6]',
                'university_name' => 'required|min_length[3]',
                'gender'          => 'required|in_list[Male,Female,Other]',
                'year_joined'     => 'required|numeric|greater_than[1900]|less_than_equal_to[' . date('Y') . ']',
            ];

            if (!$this->validate($rules)) {
                return $this->respond([
                    'message' => 'Validation failed',
                    'errors'  => $this->validator->getErrors(),
                ], 400);
            }

            $userModel    = new AuthUserModel();
            $teacherModel = new TeacherModel();

            // Create user
            $userData = [
                'email'      => $this->request->getPost('email'),
                'first_name' => $this->request->getPost('first_name'),
                'last_name'  => $this->request->getPost('last_name'),
                'password'   => password_hash($this->request->getPost('password'), PASSWORD_BCRYPT),
            ];

            if (!$userModel->save($userData)) {
                throw new \Exception('Failed to create user');
            }

            $userId = $userModel->getInsertID();

            // Create teacher record
            $teacherData = [
                'user_id'         => $userId,
                'university_name' => $this->request->getPost('university_name'),
                'gender'          => $this->request->getPost('gender'),
                'year_joined'     => $this->request->getPost('year_joined'),
            ];

            if (!$teacherModel->save($teacherData)) {
                throw new \Exception('Failed to create teacher record');
            }

            $db->transComplete();

            if ($db->transStatus() === false) {
                return $this->respond([
                    'message' => 'Transaction failed',
                ], 500);
            }

            return $this->respond([
                'message'   => 'User and teacher record created successfully',
                'user_id'   => $userId,
                'teacher_id' => $teacherModel->getInsertID(),
            ], 201);

        } catch (\Exception $e) {
            $db->transRollback();
            return $this->respond([
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function getAllUsers()
    {
        $userModel = new AuthUserModel();
        $users = $userModel->select('id, email, first_name, last_name, created_at')->findAll();

        return $this->respond([
            'message' => 'Users retrieved successfully',
            'data'    => $users,
        ], 200);
    }

    public function getUser($id)
    {
        $userModel = new AuthUserModel();
        $user = $userModel->select('auth_user.id, auth_user.email, auth_user.first_name, auth_user.last_name, 
                                    teachers.university_name, teachers.gender, teachers.year_joined')
            ->join('teachers', 'teachers.user_id = auth_user.id', 'left')
            ->where('auth_user.id', $id)
            ->first();

        if (!$user) {
            return $this->respond([
                'message' => 'User not found',
            ], 404);
        }

        return $this->respond([
            'message' => 'User retrieved successfully',
            'data'    => $user,
        ], 200);
    }
}
