<?php
namespace App\Repositories\VendorServices;
use App\Repositories\BaseRepository;
use App\Models\Service\ServiceCategory;
use App\Models\Service\ServiceType;
use App\User;
use App\Models\Vendors\VendorAvaliableService;
use App\Exceptions\NotFoundException;

class VendorRepository extends BaseRepository
{
    public function __construct(ServiceCategory $srvCtgModel,ServiceType $srvTypModel,User $vendorUsrModel, VendorAvaliableService $vendorAvbSrvModel)
    {
        $this->srvCtgModel = $srvCtgModel;
        $this->srvTypModel = $srvTypModel;
        $this->vendorUsrModel = $vendorUsrModel;
        $this->vendorAvbSrvModel = $vendorAvbSrvModel;
    }

    public function getServiceCategoryList($request)
    {
        $vendorUser = $this->vendorUsrModel->where('id',$request->auth_user_id)->first();
    
        return $this->vendorAvbSrvModel->where('vendor_id',$vendorUser->vendor_id)->get();
        
    }

    public function getServiceTypeList($id,$request)
    {
        $serviceCategory = $this->srvCtgModel->where('id', $id)->first();
        if (!$serviceCategory) {
            throw new NotFoundException(trans('message.notFoundMsg'));
        }

        $vendorUser = $this->vendorUsrModel->where('id',$request->auth_user_id)->first();
    
        $vendorAvaliable=$this->vendorAvbSrvModel->where('vendor_id',$vendorUser->vendor_id)->where('service_category_id', $id)->first();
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

    public function getServiceTypeByServiceCategoryId($serviceCategoryId,$serviceTypeId)
    {
        return $this->srvTypModel->where('id', $serviceTypeId)->where('service_category_id', $serviceCategoryId)->first();
    }
}