<?php

namespace App\Repositories;

use App\Models\Transaction;

class TransactionRepository extends BaseRepository
{
    public function __construct(Transaction $model)
    {
        $this->model = $model;
    }

    public function getTransactionData($orderId, $serviceCategoryId, $vendorId)
    {
        return $this->model->where('reference_id', $orderId)->where('service_id', $serviceCategoryId)->where('vendor_user_id', $vendorId)->first();
    }

    public function createInprogressTransaction($data, $authId)
    {
        $this->model->create([
            'reference_id' => $data->id,
            'service_id' => $data->service_category_id,
            'customer_id' => $data->customer_id,
            'vendor_id' => $data->vendor_id,
            'desire_time' => $data->desire_time,
            'status' => config('enums.orderStatus.inProgress'),
            'vendor_user_id' => $authId,
        ]);
    }
}
