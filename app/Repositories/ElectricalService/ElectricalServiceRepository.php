<?php

namespace App\Repositories\ElectricalService;

use App\Models\Service\SubServiceCategory;
use App\Repositories\BaseRepository;
use App\Repositories\VendorServices\ServiceTypeRepository;

class ElectricalServiceRepository extends BaseRepository
{
    public function __construct(SubServiceCategory $subserviceModel, ServiceTypeRepository $serviceTypeRepo)
    {
        $this->subserviceModel = $subserviceModel;
        $this->serviceTypeRepo = $serviceTypeRepo;
        $this->freelancer = config('enums.vendorType.freelancer');
    }

    public function getServiceTypeAndPriceWithSubserviceCategory($serviceCategoryId, $isIndividual, $vendorInfoId)
    {
        $subServiceCategories = $this->subserviceModel->select('id', 'name')
                                        ->where(function ($query) use ($isIndividual) {
                                            if ($isIndividual == $this->freelancer) {
                                                $query->where('is_individual', $this->freelancer);
                                            } else {
                                                $query->where('is_individual', null);
                                            }
                                        })->where('service_category_id', $serviceCategoryId)->get();
        foreach ($subServiceCategories as $subServiceCategory) {
            $subServiceCategory['serviceType'] = $this->serviceTypeRepo->getServiceTypeWithPriceBySubserviceCategoryId($serviceCategoryId, $subServiceCategory->id, $vendorInfoId);
        }

        return $subServiceCategories;
    }
}
