<?php
namespace App\Repositories\VendorServices;
use App\Repositories\BaseRepository;
use App\Models\Service\ServiceCategory;
use App\Models\Service\ServiceType;
use App\Exceptions\NotFoundException;

class VendorRepository extends BaseRepository
{
    public function __construct(ServiceCategory $srvCtgModel,ServiceType $srvTypModel)
    {
        $this->srvCtgModel = $srvCtgModel;
        $this->srvTypModel = $srvTypModel;
    }

    public function getServiceCategoryList()
    {
        return $this->srvCtgModel->orderBy('id', 'DESC')->get();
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