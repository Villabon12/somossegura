<?php

namespace App\Models;

use CodeIgniter\Model;

class InventoryModel extends Model
{
    protected $table = 'inventory';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'object';
    protected $useSoftDeletes = true;
    protected $useTimestamps = true;
    protected $updatedField = 'updated_at';
    protected $deletedField = 'deleted_at';
    protected $allowedFields = ['product_id', 'sede_id', 'current_stock', 'min_stock_alert'];
    protected $validationRules = [
        'product_id' => 'required|integer',
        'sede_id' => 'required|integer',
        'current_stock' => 'permit_empty|numeric',
    ];
}