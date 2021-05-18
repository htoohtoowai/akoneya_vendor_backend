<?php
namespace App\Services\HouseKeeping;

use App\Repositories\HouseKeeping\CompanyServiceRepository;
use App\Exceptions\NotFoundException;
use App\Models\Customer;

class CompanyCategoryService
{
    public function __construct(CompanyServiceRepository $companyServiceCategoryRepo)
    {
        $this->companyServiceCategoryRepo = $companyServiceCategoryRepo;
    }

    public function getHkCompanyServicesCategory()
    {
        return $this->companyServiceCategoryRepo->getHkCompanyServicesCategory();
    }

}