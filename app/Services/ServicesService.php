<?php

namespace App\Services;

use App\Models\ServiceModel;

class ServicesService
{
    protected ServiceModel $serviceModel;

    public function __construct()
    {
        $this->serviceModel = new ServiceModel();
    }

    public function getBaseQuery(string $search = '', int $sedeId)
    {
        $builder = model(ServiceModel::class)->db->table('services as s')
            ->select('s.*')
            ->where('s.deleted_at', null)
            ->where('s.sede_id', $sedeId); 

        if (!empty($search)) {
            $builder = $builder
                ->groupStart()
                ->like('s.name', $search)
                ->groupEnd();
        }

        return $builder; 
    }
}