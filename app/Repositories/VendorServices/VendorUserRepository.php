<?php
namespace App\Repositories\VendorServices;
use App\Repositories\BaseRepository;
use App\User;

class VendorUserRepository extends BaseRepository
{
    public function __construct(User $model)
    {
        $this->model = $model;
    }

    public function updatePointToVendor($id,$point)
    {
        $vendor = $this->model->getById($id);
        $updatePoint = $vendor->point-$point;
        $vendor->update(['point' => $updatePoint]);
    }
}