<?php

namespace App\Models;

use CodeIgniter\Model;

class InventoryMovementModel extends Model
{
    protected $table = 'inventory_movements';
    protected $primaryKey = 'movement_id';
    protected $useAutoIncrement = true;
    protected $returnType = 'object';
    protected $useSoftDeletes = false; 
    protected $useTimestamps = false;
    protected $createdField = 'created_at';
    protected $updatedField = null;
    protected $allowedFields = [
        'product_id',
        'sede_id',
        'type',
        'quantity',
        'balance_after',
        'reference_type',
        'notes',
        'created_by_user_token',
        
    ];

    protected $validationRules = [
        'product_id' => 'required|integer',
        'sede_id' => 'required|integer',
        'type' => 'required|in_list[entrada,salida,ajuste,merma,uso_en_servicio]',
        'quantity' => 'required|numeric|greater_than[0]',
        'balance_after' => 'required|numeric|greater_than_equal_to[0]',
        'created_by_user_token' => 'required|string'
    ];
}