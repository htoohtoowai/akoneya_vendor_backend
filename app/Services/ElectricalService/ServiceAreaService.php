<?php 

namespace App\Services\ElectricalService;

use App\Repositories\ElectricalService\ServiceAreaRepository;
use Illuminate\Http\Request;
use App\Exceptions\NotFoundException;
use App\Exceptions\BadRequestException;

class ServiceAreaService
{
    public function __construct(ServiceAreaRepository $serviceAreaRepo)
    {
        $this->serviceAreaRepo = $serviceAreaRepo;
        $this->electricalServiceId = config('enums.serviceCategory.electrical');
    }

    public function getAllAreaByServiceIdAndAuthId(int $authId)
    {
        $this->checkAccess($authId);

        $userInfo = $this->serviceAreaRepo->getUserInfo($authId);

        return $this->serviceAreaRepo->getAreaListByServiceIdAndVendorId($userInfo->vendor_id, $this->electricalServiceId);
    }

    public function addArea(Request $request)
    {
        $userInfo = $this->serviceAreaRepo->getUserInfo($request->auth_user_id);

        $this->checkAccess($request->auth_user_id);

        $this->checkValidation((int) $request->zoneId,(int) $request->townshipId);

        $this->checkDuplicate($userInfo->vendor_id, (int) $request->zoneId, (int) $request->townshipId);

        $data = [
            'service_category_id' => $this->electricalServiceId,
            'vendor_id' => $userInfo->vendor_id,
            'zone_id' => $request->zoneId,
            'township_id' => $request->townshipId,
        ];

        $this->serviceAreaRepo->addArea($data);
    }

    public function updateArea(Request $request,int $id = 0)
    {
        $userInfo = $this->serviceAreaRepo->getUserInfo($request->auth_user_id);

        $this->checkAccess($request->auth_user_id);

        $this->checkValidation((int) $request->zoneId,(int) $request->townshipId);

        $this->checkDuplicate($userInfo->vendor_id, (int) $request->zoneId, (int) $request->townshipId);

        $area = $this->serviceAreaRepo->getAreaByIdAndVendorId($id, $userInfo->vendor_id);

        if (!$area) {
            throw new NotFoundException(trans('message.notFoundArea'));
        }

        $data = [
            'service_category_id' => $this->electricalServiceId,
            'vendor_id' => $userInfo->vendor_id,
            'zone_id' => $request->zoneId,
            'township_id' => $request->townshipId,
        ];

        $this->serviceAreaRepo->updateArea($id, $userInfo->vendor_id, $data);
    }

    public function deleteArea(Request $request, int $id = 0)
    {
        $userInfo = $this->serviceAreaRepo->getUserInfo($request->auth_user_id);
        
        $this->checkAvailable($id, $userInfo->vendor_id);
        
        $area = $this->serviceAreaRepo->getAreaByIdAndServiceId($id, $this->electricalServiceId);

        if (!$area) {
            throw new NotFoundException(trans('message.notFoundMsg'));
        }

        return $this->serviceAreaRepo->delete($id);
    }

    public function checkValidation(int $zoneId = 0, int $tspId = 0)
    {
        $zone = config('zones.zoneSelections.'.$zoneId.'.id');

        if (!$zone) {
            throw new NotFoundException(trans('message.notFoundZone'));
        }

        $tsp = $this->serviceAreaRepo->getTownship($zoneId, $tspId);

        if (!$tsp) {
            throw new NotFoundException(trans('message.notFoundTsp'));
        } 
    }

    public function checkAccess(int $authId)
    {
        $access = $this->serviceAreaRepo->checkAvailableServiceWithAuthId($this->electricalServiceId, $authId);

        if (!$access) {
            throw new BadRequestException(trans('message.vendorServicePermission'));
        }
    }

    public function checkDuplicate(int $vendorId = 0, int $zoneId = 0, int $townshipId = 0)
    {
        $duplicateData = $this->serviceAreaRepo->checkAreaDuplication($this->electricalServiceId, $vendorId, $zoneId, $townshipId);

        if ($duplicateData) {
            throw new BadRequestException(trans('message.alreadyExistServiceArea'));
        }
    }

    public function checkAvailable(int $id, int $vendorId = 0)
    {
        $access = $this->serviceAreaRepo->checkAvailable($id, $vendorId, $this->electricalServiceId);

        if (!$access) {
            throw new BadRequestException(trans('message.vendorServicePermission'));
        }
    }

}