<?php
namespace App\Repositories\VendorServices;
use App\Repositories\BaseRepository;
use App\Exceptions\NotFoundException;
use App\Models\Service\ServiceArea;
use App\User;
use App\Models\Township;


class AreaRepository extends BaseRepository
{
    public function __construct(ServiceArea $model)
    {
        $this->model = $model;
        $this->perPage = config('enums.perPage');
        $this->publishStatus = config('enums.publishStatus');
    } 

    public function addArea($request)
    {
        $userInfo = $this->getUserInfo($request->auth_user_id); 

        return $this->model->create([
                'service_category_id' => $request->serviceCategoryId,
                'vendor_id' => $userInfo->vendor_id,
                'zone_id' => $request->zoneId,
                'township_id' => $request->townshipId,
            ]);
    }

    public function checkAreaDuplication($serviceCategoryId, $vendorId, $zoneId, $townshipId)
    {
        return  $this->model->where('service_category_id',$serviceCategoryId)
                            ->where('vendor_id', $vendorId)
                            ->where('zone_id', $zoneId)
                            ->where('township_id', $townshipId)
                            ->first();
    }
    public function updateArea($request,$id)
    {   
        $userInfo = $this->getUserInfo($request->auth_user_id); 

        $area = $this->getById($id);

        if (!$area) {
            throw new NotFoundException(trans('message.notFoundMsg'));
        }

        $area->update([
            'service_category_id' => $request->serviceCategoryId,
            'vendor_id' => $userInfo->vendor_id,
            'zone_id' => $request->zoneId,
            'township_id' => $request->townshipId,
        ]);

    }

    public function deleteArea($id)
    {   
        $area = $this->getById($id);

        if (!$area) {
            throw new NotFoundException(trans('message.notFoundMsg'));
        }
        
        $this->delete($id);
    }

    public function getArealistByServiceIdAndAuthId($authId,$serviceId)
    {  
        $userInfo = $this->getUserInfo($authId); 

        return $this->model::where('vendor_id',$userInfo->vendor_id)->where('service_category_id',$serviceId)->get();
    }

    public function TownshipByZoneId($zoneId)
    {
        Township::where('zone_id', $zoneId)->get();
    }
    
    public function checkAreaByServiceIdAndAuthId($vendorId, $serviceCategoryId)
    {
        return $this->model::where('vendor_id',$vendorId)->where('service_category_id',$serviceCategoryId)->first();
    }

}