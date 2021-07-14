<?php

namespace App\Repositories\VendorServices;

use App\Exceptions\BadRequestException;
use App\Exceptions\NotFoundException;
use App\Models\HousekeepingService\HousekeepingServiceOrderDetail;
use App\Models\Service\ServiceCategory;
use App\Models\Service\ServicePrice;
use App\Models\Service\ServiceType;
use App\Models\Service\SubServiceCategory;
use App\Models\Vendors\VendorAvaliableService;
use App\Models\Vendors\VendorInformation;
use App\Repositories\BaseRepository;
use App\User;

class VendorRepository extends BaseRepository
{
<<<<<<< HEAD
    public function __construct(ServiceCategory $srvCtgModel,ServiceType $srvTypModel,User $vendorUsrModel, VendorAvaliableService $vendorAvbSrvModel, VendorInformation $vendorInformationModel)
=======
    public function __construct(ServiceCategory $srvCtgModel, ServiceType $srvTypModel, User $vendorUsrModel, VendorAvaliableService $vendorAvbSrvModel, VendorInformation $model)
>>>>>>> 4eedf974d77462e9fd554320def089e4491c7269
    {
        $this->srvCtgModel = $srvCtgModel;
        $this->srvTypModel = $srvTypModel;
        $this->vendorUsrModel = $vendorUsrModel;
        $this->vendorAvbSrvModel = $vendorAvbSrvModel;
<<<<<<< HEAD
        $this->vendorInformationModel = $vendorInformationModel;
        $this->vendorMediaDirectory =  config('media.service.serviceTypes');
        $this->isPackage =  config('enums.isPackage');
        $this->hkServiceCategory =  config('enums.serviceCategory.housekeeping');
=======
        $this->model = $model;
        $this->vendorMediaDirectory = config('media.service.serviceTypes');
        $this->isPackage = config('enums.isPackage');
        $this->hkServiceCategory = config('enums.serviceCategory.housekeeping');
>>>>>>> 4eedf974d77462e9fd554320def089e4491c7269
        $this->publicStatus = config('enums.enablePublishStatus');
    }

    public function getVendorInfo($vendorId)
    {
        return $this->vendorInformationModel->where('id',$vendorId)->first();
    }
    
    public function getServiceCategoryList($request)
    {
        $vendorUser = $this->vendorUsrModel->where('id', $request->auth_user_id)->first();

        return $this->vendorAvbSrvModel->where('vendor_id', $vendorUser->vendor_id)->get();
    }

    public function getSubCategoryListByCategoryId($id)
    {
        $serviceCategory = $this->srvCtgModel->where('id', $id)->first();
        if (!$serviceCategory) {
            throw new NotFoundException(trans('message.notFoundMsg'));
        }

        return SubServiceCategory::where('service_category_id', $id)->orderBy('id', 'DESC')->get();
    }

    public function getServiceTypeList($id, $request)
    {
        $serviceCategory = $this->srvCtgModel->where('id', $id)->first();
        if (!$serviceCategory) {
            throw new NotFoundException(trans('message.notFoundMsg'));
        }

        $vendorUser = $this->vendorUsrModel->where('id', $request->auth_user_id)->first();

        $vendorAvaliable = $this->vendorAvbSrvModel->where('vendor_id', $vendorUser->vendor_id)->where('service_category_id', $id)->first();
        if (!$vendorAvaliable) {
            throw new NotFoundException(trans('message.notFoundMsg'));
        }

        return $this->srvTypModel->where('service_category_id', $id)->orderBy('id', 'DESC')->get();
    }

    public function getServiceCategoryID($id)
    {
        return $this->srvCtgModel->where('id', $id)->first();
    }

    public function getServiceTypeId($id)
    {
        return $this->srvTypModel->where('id', $id)->first();
    }

    public function getHKServiceTypeList($id, $request)
    {
        $serviceCategory = $this->srvCtgModel->where('id', $id)->first();
        if (!$serviceCategory) {
            throw new NotFoundException(trans('message.notFoundMsg'));
        }

        $vendorUser = $this->vendorUsrModel->where('id', $request->auth_user_id)->first();

        $vendorAvaliable = $this->vendorAvbSrvModel->where('vendor_id', $vendorUser->vendor_id)->where('service_category_id', $id)->first();
        if (!$vendorAvaliable) {
            throw new NotFoundException(trans('message.avaServiceNotFound'));
        }

        return $this->serviceTypeByVendorId($id, $vendorUser);
    }

    public function serviceTypeByVendorId($id, $vendorUser)
    {
<<<<<<< HEAD
        $vendorInformation = $this->vendorInformationModel->where('id',$vendorUser->vendor_id)->first();
        if($vendorInformation->is_individual == 1)
        {
            return $this->srvTypModel->where('service_category_id', $id)->Where('is_package',NULL)->orderBy('id', 'DESC')->get();
        }else{
            return $this->srvTypModel->where('service_category_id', $id)->where('is_package',1)->orderBy('id', 'DESC')->get();
=======
        $vendorInformation = $this->model->where('id', $vendorUser->vendor_id)->first();
        if ($vendorInformation->is_individual == 1) {
            return $this->srvTypModel->where('service_category_id', $id)->Where('is_package', null)->orderBy('id', 'DESC')->get();
        } else {
            return $this->srvTypModel->where('service_category_id', $id)->where('is_package', 1)->orderBy('id', 'DESC')->get();
>>>>>>> 4eedf974d77462e9fd554320def089e4491c7269
        }
    }

    public function getHKCompanyServiceTypeList($request)
    {
        $avaService = $this->checkAvailableServiceWithAuthId($this->hkServiceCategory, $request->auth_user_id);

        if (!$avaService) {
            throw new BadRequestException(trans('message.vendorServicePermission'));
        }

        $individual = $this->isIndividual($avaService->vendor_id);

        if (!$avaService || $individual) {
            throw new BadRequestException(trans('message.vendorServicePermission'));
        }

        $getServiceTypeIds = ServicePrice::where('service_category_id', $this->hkServiceCategory)->where('vendor_id', $avaService->vendor_id)->pluck('service_type_id');

        return $this->srvTypModel->whereIn('id', $getServiceTypeIds)->where('service_category_id', $this->hkServiceCategory)->Where('is_package', $this->isPackage)->orderBy('id', 'DESC')->get();
    }

    public function getServiceTypeByServiceCategoryId($serviceCategoryId, $serviceTypeId)
    {
        return $this->srvTypModel->where('id', $serviceTypeId)->where('service_category_id', $serviceCategoryId)->first();
    }

    public function createHKCompanyServiceType($request)
    {
        $avaService = $this->checkAvailableServiceWithAuthId($this->hkServiceCategory, $request->auth_user_id);

        $individual = $this->isIndividual($avaService->vendor_id);

        if (!$avaService || $individual) {
            throw new BadRequestException(trans('message.vendorServicePermission'));
        }

        $this->getSubServiceCategoryId($request->subServiceCategoryId);

        $serviceType = $this->srvTypModel->create(['service_category_id' => $this->hkServiceCategory,
                                            'service_name' => $request->serviceName,
                                            'service_description' => $request->description,
                                            'sub_service_category_id' => $request->subServiceCategoryId,
                                            'service_details_description' => $request->detailDescription,
                                            'is_package' => $this->isPackage,
                                            'publish_status' => $this->publicStatus,
                                            ]);

        ServicePrice::create(['service_category_id' => $this->hkServiceCategory,
                            'service_type_id' => $serviceType->id,
                            'vendor_id' => $avaService->vendor_id,
                            'price' => $request->price, ]);
    }

    public function updateHKCompanyServiceType($serviceTypeId, $request)
    {
        $avaService = $this->checkAvailableServiceWithAuthId($this->hkServiceCategory, $request->auth_user_id);

        $individual = $this->isIndividual($avaService->vendor_id);

        if (!$avaService || $individual) {
            throw new BadRequestException(trans('message.vendorServicePermission'));
        }
        $this->getSubServiceCategoryId($request->subServiceCategoryId);

        $serviceType = $this->srvTypModel->where('id', $serviceTypeId)->where('service_category_id', $this->hkServiceCategory)->first();

        if (!$serviceType) {
            throw new NotFoundException(trans('message.notFoundMsg'));
        }

        $serviceType->update([
                            'service_name' => $request->serviceName,
                            'service_description' => $request->description,
                            'sub_service_category_id' => $request->subServiceCategoryId,
                            'service_details_description' => $request->detailDescription,
                            ]);

        ServicePrice::where('service_type_id', $serviceTypeId)->update(['price' => $request->price]);
    }

    public function deleteHKCompanyServiceType($id, $request)
    {
        $avaService = $this->checkAvailableServiceWithAuthId($this->hkServiceCategory, $request->auth_user_id);

        $individual = $this->isIndividual($avaService->vendor_id);

        if (!$avaService || $individual) {
            throw new BadRequestException(trans('message.vendorServicePermission'));
        }

        $serviceType = $this->srvTypModel->where('id', $id)->where('service_category_id', $this->hkServiceCategory)->where('is_package', $this->isPackage)->first();

        if (!$serviceType) {
            throw new NotFoundException(trans('message.notFoundMsg'));
        }

        $serviceType->delete();

        ServicePrice::where('service_category_id', $this->hkServiceCategory)->where('vendor_id', $avaService->vendor_id)->where('service_type_id', $id)->delete();
    }

    public function getServiceTypeFromHkOrderDetail($serviceTypeId)
    {
        return HousekeepingServiceOrderDetail::where('service_type_id', $serviceTypeId)->first();
    }

    public function getSubServiceCategoryId($id)
    {
        $subService = SubServiceCategory::where('id', $id)->first();

        if (!$subService) {
            throw new NotFoundException(trans('message.subServiceNotFound'));
        }
    }
}
