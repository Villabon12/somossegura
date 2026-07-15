<?php

namespace App\Models;

use CodeIgniter\Model;

class PaymentModel extends Model
{
    protected $table = 'payments';
    protected $primaryKey = 'payment_id';
    protected $useAutoIncrement = true;
    protected $returnType = 'object';
    protected $useSoftDeletes = true;
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $deletedField = 'deleted_at';
    protected $allowedFields = [
        'booking_id', 'balance_id', 'amount', 'payment_method_id',
        'status', 'sede_id', 'created_by_user_token', 'service_id', 'coupon_id'
    ];
}