<?php

namespace App\Models;

use CodeIgniter\Model;

class CampaignCustomerModel extends Model
{
    protected $table = 'campaign_customers';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'object';
    protected $useSoftDeletes = true;
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $deletedField = 'deleted_at';
    protected $allowedFields = ['campaign_id', 'user_token', 'used_at'];
}