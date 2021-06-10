<?php

namespace App\Repositories;

use App\Repositories\BaseRepository;
use App\Models\Transaction;

class TransactionRepository extends BaseRepository
{
	public function __construct(Transaction $model)
	{
        $this->model = $model;
	}

	public function getTransactionData($orderId,$serviceCategoryId,$vendorId)
    {
        return $this->model->where('reference_id', $orderId)->where('service_id', $serviceCategoryId)->where('vendor_id', $vendorId)->first();
    }
}