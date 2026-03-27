<?php

namespace App\Models;

use CodeIgniter\Model;

class AuthUserModel extends Model
{
    protected $table            = 'auth_user';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['email', 'first_name', 'last_name', 'password'];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Validation
    protected $validationRules = [
        'email'      => 'required|valid_email|is_unique[auth_user.email]',
        'first_name' => 'required|min_length[2]',
        'last_name'  => 'required|min_length[2]',
        'password'   => 'required|min_length[6]',
    ];

    public function getUserWithTeacher($userId)
    {
        return $this->select('auth_user.*, teachers.*')
            ->join('teachers', 'teachers.user_id = auth_user.id', 'left')
            ->where('auth_user.id', $userId)
            ->first();
    }
}
