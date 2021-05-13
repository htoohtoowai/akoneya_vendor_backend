<?php
namespace App\Repositories\HouseKeeping;
use App\Repositories\BaseRepository;
use App\Exceptions\NotFoundException;
use App\User;
use App\Models\Service\SubServiceCategory;


class CompanyServiceRepository extends BaseRepository
{
    public function __construct(SubServiceCategory $model, User $vendorUsrModel)
    {
        $this->model = $model;
        $this->vendorUsrModel = $vendorUsrModel;
    } 

    public function getHkCompanyServicesCategory()
    {
        return $this->model->orderBy('id','desc')->get();
    }

    

}