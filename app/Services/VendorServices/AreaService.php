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

        $avaService = $this->areaRepo->checkAvailableServiceWithAuthId($request->serviceId,$request->auth_user_id);
        
        if(!$avaService) {
            throw new BadRequestException(trans('message.vendorServicePermission'));
        }

        return  $this->areaRepo->addArea($request);
    }

    public function updateArea($request,$serviceId,$id)
    {   

        $serviceCategory = $this->areaRepo->getServiceCategoryById($serviceId);
    
        if (!$serviceCategory) {
            throw new NotFoundException(trans('message.serviceCategoryNotFound'));
        }

        $avaService = $this->areaRepo->checkAvailableServiceWithAuthId($request->serviceId,$request->auth_user_id);
        
        if(!$avaService) {
            throw new BadRequestException(trans('message.vendorServicePermission'));
        }

        $userInfo = $this->areaRepo->getUserInfo($request->auth_user_id); 

        $area = $this->areaRepo->checkAreaDuplication($serviceId,$userInfo->vendor_id,$request->zoneId, $request->townshipId);
        
        if($area){
            throw new BadRequestException(trans('message.alreadyExistServiceArea'));
        }
        return  $this->areaRepo->updateArea($request,$serviceId,$id);
    }

    public function deleteArea($request,$serviceId,$id)
    {   
        $avaService = $this->areaRepo->checkAvailableServiceWithAuthId($serviceId,$request->auth_user_id);
        
        if(!$avaService) {
            throw new BadRequestException(trans('message.vendorServicePermission'));
        }

        $this->checkServiceCategory($serviceId);
        return  $this->areaRepo->deleteArea($serviceId,$id);
    }

    public function checkCreateValidation($request)
    {
        $serviceCategory = $this->areaRepo->getServiceCategoryById($request->serviceId);

        $userInfo = $this->areaRepo->getUserInfo($request->auth_user_id); 

        $area = $this->areaRepo->checkAreaDuplication($request->serviceId,$userInfo->vendor_id,$request->zoneId, $request->townshipId);
        
        if($area){
            throw new BadRequestException(trans('message.alreadyExistServiceArea'));
        }
        if (!$serviceCategory) {
            throw new NotFoundException(trans('message.serviceCategoryNotFound'));
        }
        
    }

    public function checkServiceCategory($serviceId)
    {
        $serviceCategory = $this->areaRepo->getServiceCategoryById($serviceId);

        if (!$serviceCategory) {
            throw new NotFoundException(trans('message.serviceCategoryNotFound'));
        }
        
    }

  

}