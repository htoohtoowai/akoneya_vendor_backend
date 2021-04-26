<?php
namespace App\Services\VendorServices;

use App\Repositories\VendorServices\AreaRepository;
use App\Exceptions\NotFoundException;
use App\Exceptions\BadRequestException;

class AreaService
{
    public function __construct(AreaRepository $areaRepo)
    {
        $this->areaRepo = $areaRepo;
    }

    public function getArealistByServiceIdAndAuthId($authId,$serviceId)
    {
        return $this->areaRepo->getArealistByServiceIdAndAuthId($authId,$serviceId);
    }

    public function addArea($request)
    {
        $this->checkCreateValidation($request);
        return  $this->areaRepo->addArea($request);
    }

    public function updateArea($request, $id)
    {   
        $this->checkUpdateValidation($request);

        return  $this->areaRepo->updateArea($request, $id);
    }

    public function deleteArea($id)
    {
        return  $this->areaRepo->deleteArea($id);

    }

    public function checkCreateValidation($request)
    {
        $serviceCategory = $this->areaRepo->getServiceCategoryById($request->serviceCategoryId);
        $userInfo = $this->areaRepo->getUserInfo($request->auth_user_id); 

        $area = $this->areaRepo->checkAreaDuplication($request->serviceCategoryId,$userInfo->vendor_id,$request->zoneId, $request->townshipId);
        
        if($area){
            throw new BadRequestException(trans('message.alreadyExistServiceArea'));
        }
        if (!$serviceCategory) {
            throw new NotFoundException(trans('message.serviceCategoryNotFound'));
        }
        
    }

    public function checkUpdateValidation($request)
    {
        $serviceCategory = $this->areaRepo->getServiceCategoryById($request->serviceCategoryId);
        $userInfo = $this->areaRepo->getUserInfo($request->auth_user_id); 

        $area = $this->areaRepo->checkAreaDuplication($request->serviceCategoryId,$userInfo->vendor_id,$request->zoneId, $request->townshipId);
        
        if(!$area){
            throw new NotFoundException(trans('message.notFoundMsg'));
        }
        if (!$serviceCategory) {
            throw new NotFoundException(trans('message.serviceCategoryNotFound'));
        }
        
    }

    public function checkTownshipByZoneId($request)
    {
        
    }

}