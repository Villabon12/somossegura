<?php

namespace App\Models;

use CodeIgniter\Model;

class DailyClosureModel extends Model
{
    protected $table = 'daily_closures';
    protected $primaryKey = 'closure_id';
    protected $useAutoIncrement = true;
    protected $returnType = 'object';
    protected $useSoftDeletes = true;
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $deletedField = 'deleted_at';
    protected $allowedFields = [
        'sede_id', 'closure_date', 'closed_by_user_token',
        'total_cash', 'total_card', 'total_transfers', 'total_credit_used', 'notes'
    ];
}