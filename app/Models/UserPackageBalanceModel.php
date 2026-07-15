<?php

namespace App\Models;

use CodeIgniter\Model;

class UserPackageBalanceModel extends Model
{
    protected $table = 'user_package_balances';
    protected $primaryKey = 'balance_id';
    protected $useAutoIncrement = true;
    protected $returnType = 'object';
    protected $useSoftDeletes = true;
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $deletedField = 'deleted_at';
    protected $allowedFields = [
        'user_token', 'package_id', 'purchased_at', 'remaining_units',
        'expires_at', 'is_active', 'sede_id'
    ];
}