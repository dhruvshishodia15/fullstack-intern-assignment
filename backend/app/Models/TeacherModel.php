<?php

namespace App\Models;

use CodeIgniter\Model;

class TeacherModel extends Model
{
    protected $table            = 'teachers';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['user_id', 'university_name', 'gender', 'year_joined'];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'user_id'         => 'required|numeric',
        'university_name' => 'required|min_length[3]',
        'gender'          => 'required|in_list[Male,Female,Other]',
        'year_joined'     => 'required|numeric|greater_than[1900]|less_than_equal_to[' . date('Y') . ']',
    ];

    public function getTeacherWithUser($teacherId)
    {
        return $this->select('teachers.*, auth_user.email, auth_user.first_name, auth_user.last_name')
            ->join('auth_user', 'auth_user.id = teachers.user_id')
            ->where('teachers.id', $teacherId)
            ->first();
    }
}
