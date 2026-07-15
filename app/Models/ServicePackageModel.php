<?php

namespace App\Models;

use CodeIgniter\Model;

class ServicePackageModel extends Model
{
    protected $table = 'service_packages';
    protected $primaryKey = 'package_id';
    protected $useAutoIncrement = true;
    protected $returnType = 'object';
    protected $useSoftDeletes = true;
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $deletedField = 'deleted_at';
    protected $allowedFields = [
        'name', 'service_category', 'total_units', 'price',
        'is_courtesy', 'is_active', 'sede_id', 'valid_days'
    ];
}