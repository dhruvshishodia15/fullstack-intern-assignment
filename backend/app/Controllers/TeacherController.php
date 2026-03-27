<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;
use App\Models\TeacherModel;

class TeacherController extends ResourceController
{
    protected $format = 'json';

    public function getAllTeachers()
    {
        $teacherModel = new TeacherModel();
        $teachers = $teacherModel->select('teachers.id, teachers.user_id, teachers.university_name, 
                                          teachers.gender, teachers.year_joined, 
                                          auth_user.email, auth_user.first_name, auth_user.last_name')
            ->join('auth_user', 'auth_user.id = teachers.user_id')
            ->findAll();

        return $this->respond([
            'message' => 'Teachers retrieved successfully',
            'data'    => $teachers,
        ], 200);
    }

    public function getTeacher($id)
    {
        $teacherModel = new TeacherModel();
        $teacher = $teacherModel->select('teachers.id, teachers.user_id, teachers.university_name, 
                                         teachers.gender, teachers.year_joined, 
                                         auth_user.email, auth_user.first_name, auth_user.last_name')
            ->join('auth_user', 'auth_user.id = teachers.user_id')
            ->where('teachers.id', $id)
            ->first();

        if (!$teacher) {
            return $this->respond([
                'message' => 'Teacher not found',
            ], 404);
        }

        return $this->respond([
            'message' => 'Teacher retrieved successfully',
            'data'    => $teacher,
        ], 200);
    }
}
