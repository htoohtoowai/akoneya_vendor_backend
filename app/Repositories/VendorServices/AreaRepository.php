<?php
namespace App\Repositories\VendorServices;
use App\Repositories\BaseRepository;
use App\Exceptions\NotFoundException;
use App\Models\Service\ServiceArea;
use App\User;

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
        return $this->model->create([
                'service_category_id' => $request->serviceCategoryId,
                'vendor_id' => $request->vendorId,
                'zone_id' => $request->zoneId,
                'township_id' => $request->townshipId,
            ]);
    }
    public function updateArea($request,$id)
    {   
        $area = $this->getById($id);

        if (!$area) {
            throw new NotFoundException(trans('message.notFoundMsg'));
        }

         $area->update([
            'service_category_id' => $request->serviceCategoryId,
            'vendor_id' => $request->vendorId,
            'zone_id' => $request->zoneId,
            'township_id' => $request->townshipId,
        ]);

        return $this->getById($id);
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

    public function getUserInfo($id)
    {   
        return User::where('id', $id)->first();
    }

}