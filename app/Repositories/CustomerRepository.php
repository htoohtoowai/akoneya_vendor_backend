<?php

namespace App\Repositories;

use App\Repositories\BaseRepository;
use App\Models\Customer;

class CustomerRepository extends BaseRepository
{
	public function __construct(Customer $model)
	{
        $this->model = $model;
	}

    public function updatePointToCustomer($id,$point)
    {
        $customer = $this->model->getById($id);
        $updatePoint = $customer->point+$point;
        $customer->update(['point' => $updatePoint]);
    }

}