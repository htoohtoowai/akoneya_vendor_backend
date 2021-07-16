<?php 

namespace App\Repositories\ElectricalService;

use App\Repositories\BaseRepository;
use App\Models\ElectricalService\ServiceArea;
use App\Exceptions\NotFoundException;
use App\Models\Township;

class ServiceAreaRepository extends BaseRepository
{
    public function __construct(ServiceArea $model)
    {
        $this->model = $model;
    }

    public function getAreaListByServiceIdAndVendorId($vendorId = 0, $serviceId = 0)
    {
        return $this->model::where('vendor_id', $vendorId)->where('service_category_id', $serviceId)->get();
    }

    public function getTownship($zoneId = 0, $tspId = 0)
    {
        return Township::where('zone_id', $zoneId)->where('id', $tspId)->first();
    }

    public function addArea($data = [])
    {
        return $this->model->create($data);
    }

    public function getAreaByIdAndVendorId($id = 0, $vendorId = 0)
    {
        return $this->model->where('id', $id)->where('vendor_id', $vendorId)->first();
    }

    public function getAreaByIdAndServiceId(int $id = 0, $serviceId = 0)
    {
        return $this->model->where('id', $id)->where('service_category_id', $serviceId)->first();
    }

    public function updateArea(int $id = 0, int $vendorId = 0, array $data = [])
    {
        return $this->model->where('id', $id)->where('vendor_id', $vendorId)->update($data);
    }

    public function checkAreaDuplication($serviceCategoryId, $vendorId, $zoneId, $townshipId)
    {
        return $this->model->where('service_category_id', $serviceCategoryId)
                            ->where('vendor_id', $vendorId)
                            ->where('zone_id', $zoneId)
                            ->where('township_id', $townshipId)
                            ->first();
    }

    public function checkAvailable(int $id = 0, int $vendorId = 0, int $serviceId = 0)
    {
        return $this->model
                    ->where('id', $id)
                    ->where('service_category_id', $serviceId)
                    ->where('vendor_id', $vendorId)
                    ->first();
    }
}
