<?php
namespace App\Repositories\VendorServices;
use App\Repositories\BaseRepository;
use App\Models\Service\ServiceCategory;
use App\Models\Service\ServiceType;
use App\Models\Vendors\VendorUser;
use App\Models\Vendors\VendorAvaliableService;
use App\Exceptions\NotFoundException;

class VendorRepository extends BaseRepository
{
    public function __construct(ServiceCategory $srvCtgModel,ServiceType $srvTypModel,VendorUser $vendorUsrModel, VendorAvaliableService $vendorAvbSrvModel)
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

    public function getServiceTypeList($id)
    {
        $serviceCategory = $this->srvCtgModel->where('id', $id)->first();
        if (!$serviceCategory) {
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
}