<?php
namespace App\Repositories\Aircon;
use App\Repositories\BaseRepository;
use App\Exceptions\NotFoundException;
use App\Models\Order;

class AcceptedOrderRepository extends BaseRepository
{
    public function __construct(Order $model)
    {
        $this->model = $model;
        $this->perPage = config('enums.perPage');
        $this->publishStatus = config('enums.publishStatus');
    } 

  

}