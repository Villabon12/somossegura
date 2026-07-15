<?php

namespace App\Models;

use CodeIgniter\Model;

class CreditBalanceModel extends Model
{
    protected $table = 'credit_balances';
    protected $primaryKey = 'credit_id';
    protected $useAutoIncrement = true;
    protected $returnType = 'object';
    protected $useSoftDeletes = true;
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $deletedField = 'deleted_at';
    protected $allowedFields = [
        'user_token', 'amount', 'reason', 'sede_id', 'is_redeemed', 'redeemed_at', 'payment_id'
    ];
}