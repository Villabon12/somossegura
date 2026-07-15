<?php

namespace App\Models;

use CodeIgniter\Model;

class StaffAvailabilityModel extends Model
{
    protected $table = 'staff_availability';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'object';
    protected $useSoftDeletes = true;
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $deletedField = 'deleted_at';
    protected $allowedFields = ['staff_id', 'day_of_week', 'start_time', 'end_time', 'sede_id'];
}