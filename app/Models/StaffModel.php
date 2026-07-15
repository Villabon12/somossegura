<?php

namespace App\Models;

use CodeIgniter\Model;

class StaffModel extends Model
{
    protected $table = 'staff';
    protected $primaryKey = 'staff_id';
    protected $useAutoIncrement = true;
    protected $returnType = 'int';
    protected $useSoftDeletes = true;
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $deletedField = 'deleted_at';
    protected $allowedFields = ['user_token', 'specialty', 'is_active'];
    protected $validationRules = [
        'user_token' => 'required|is_unique[staff.user_token, staff_id, {staff_id}]',
    ];
}