<?php

namespace App\Models;

use CodeIgniter\Model;

class ServiceScheduleModel extends Model
{
    protected $table = 'service_schedules';
    protected $primaryKey = 'schedule_id';
    protected $useAutoIncrement = true;
    protected $returnType = 'object';
    protected $useSoftDeletes = true;
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $deletedField = 'deleted_at';
    protected $allowedFields = [
        'class_name', 'instructor_id', 'class_date', 'start_time',
        'end_time'
    ];
}