<?php

namespace App\Models;

use CodeIgniter\Model;

class UserRoleModel extends Model
{
    protected $table = 'user_roles';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'object';
    protected $useSoftDeletes = true;
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $deletedField = 'deleted_at'; // no updated_at
    protected $allowedFields = ['user_token', 'role_id', 'sede_id'];
    protected $validationRules = [
        'user_token' => 'required',
        'role_id' => 'required|integer',
        'sede_id' => 'required|integer',
    ];
}