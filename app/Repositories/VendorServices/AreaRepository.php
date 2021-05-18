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
        $this->disableDeletedStatus = config('enums.disableDeletedStatus');

    } 

    public function addArea($request)
    {

        $userInfo = $this->getUserInfo($request->auth_user_id); 

        $this->checkZoneAndTsp($request->zoneId, $request->townshipId);

        return $this->model->create([
                'service_category_id' => $request->serviceId,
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

    public function updateArea($request,$serviceId, $id)
    {   

        $userInfo = $this->getUserInfo($request->auth_user_id); 
        
        $this->checkZoneAndTsp($request->zoneId, $request->townshipId);

        $area = $this->model->where('id',$id)->where('vendor_id',$userInfo->vendor_id)->first();

        if (!$area) {
            throw new NotFoundException(trans('message.notFoundArea'));
        }
        
        $area->update([
            'service_category_id' => $serviceId,
            'zone_id' => $request->zoneId,
            'township_id' => $request->townshipId,
        ]);

    }

    public function deleteArea($serviceId,$id)
    {   
        $area =  $this->model->where('id',$id)->where('service_category_id',$serviceId)->first();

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

    public function checkZoneAndTsp($zoneId,$tspId)
    {

        $zone = config('zones.zoneSelections.'.$zoneId.'.id');

        if (!$zone) {
            throw new NotFoundException(trans('message.notFoundZone'));
        }

        $tsp = Township::where('zone_id',$zoneId)->where('id', $tspId)->first();

        if (!$tsp) {
            throw new NotFoundException(trans('message.notFoundTsp'));
        }
    }
    
    public function checkAreaByServiceIdAndAuthId($vendorId, $serviceCategoryId)
    {
        return $this->model::where('vendor_id',$vendorId)->where('service_category_id',$serviceCategoryId)->first();
    }

}