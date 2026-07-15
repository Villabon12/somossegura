<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'user_token';
    protected $useAutoIncrement = false;
    protected $returnType = 'object';
    protected $useSoftDeletes = true;
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $deletedField = 'deleted_at';
    protected $allowedFields = [
        'user_token', 'email', 'user', 'password_hash', 'full_name', 'phone', 'eps', 'fecha_nacimiento',
        'health_consent', 'security_code', 'login_attempts', 'is_locked', 'is_active', 'cargo', 'photo_perfil'
    ];

}