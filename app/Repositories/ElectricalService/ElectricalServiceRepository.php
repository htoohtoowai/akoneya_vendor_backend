<?php 

namespace APP\Repositories\ElectricalService;

use Illuminate\Http\Request;
use App\Repositories\BaseRepository;
use App\Models\Service\ServiceType;
use App\Models\Service\SubServiceCategory;
use App\Models\ElectricalService\ElectricalServiceOrderDetails;

class ElectricalServiceRepository extends BaseRepository
{
    public function __construct(SubServiceCategory $subserviceModel, ServiceType $serviceTypeModel)
    {
        $this->subserviceModel = $subserviceModel;
        $this->serviceTypeModel = $serviceTypeModel;
        $this->freelancer = config('enums.vendorType.freelancer');
    }

    public function getSubserviceCategory($serviceCategoryId, $isIndividual)
    {
        return $this->subserviceModel->select('id', 'name')
                                        ->where(function ($query) use ($isIndividual) {
                                    if ($isIndividual == $this->freelancer) {
                                        $query->where('is_individual', $this->freelancer);
                                    }else {
                                        $query->where('is_individual', null);
                                    }
                    })->where('service_category_id',$serviceCategoryId)->get();

    }
    public function checkSubsubserviceCategory($subserviceCatId, $serviceCategoryId, $isIndividual)
    {
        return $this->subserviceModel->where('id',$subserviceCatId)
                                    ->where('service_category_id',$serviceCategoryId)
                                    ->where(function ($query) use ($isIndividual) {
                                        if ($isIndividual == $this->freelancer) {
                                            $query->where('is_individual', $this->freelancer);
                                        }else {
                                            $query->where('is_individual', null);
                                        }
                                    })->first();
    }

    public function getServiceType($serviceCategoryId, $subserviceCatId)
    {
        return $this->serviceTypeModel->where('service_category_id', $serviceCategoryId)
                                    ->where('sub_service_category_id',$subserviceCatId)
                                    ->where('publish_status', config('enums.enablePublishStatus'))
                                    ->orderBy('id', 'DESC')->get();
    }
}