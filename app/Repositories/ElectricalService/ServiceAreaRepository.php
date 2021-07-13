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

    public function getUserData(int $authId = 0)
    {
        return $this->getUserInfo($authId);
    }

    public function getAreaListByServiceIdAndVendorId(int $vendorId = 0, int $serviceId = 0)
    {
        return $this->model::where('vendor_id', $vendorId)->where('service_category_id', $serviceId)->get();
    }

    public function getTownship(int $zoneId = 0, int $tspId = 0)
    {
        return Township::where('zone_id', $zoneId)->where('id', $tspId)->first();
    }

    public function addArea(array $data = [])
    {
        return $this->model->create($data);
    }

    public function getAreaByIdAndVendorId(int $id = 0, $vendorId = 0)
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

    public function deleteArea(int $id = 0)
    {
        return $this->delete($id);
    }

    public function checkAccess(int $categoryId = 0, int $authId = 0)
    {
        return $this->checkAvailableServiceWithAuthId($categoryId, $authId);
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
