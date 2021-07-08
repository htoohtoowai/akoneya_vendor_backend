<?php

namespace App\Repositories\ElectricalService;

use App\Exceptions\BadRequestException;
use App\Exceptions\NotFoundException;
use App\Models\Order;
use App\Repositories\BaseRepository;
use App\Models\Service\ServiceArea;
use App\User;

class OrderRepository extends BaseRepository
{
    public function __construct(Order $orderModel)
    {
        $this->orderModel = $orderModel;
        $this->pendingStatus = config('enums.orderStatus.pending');
    }

    public function getPendingOrderById($id)
    {
        return $this->orderModel->where('order_status', $this->pendingStatus)->where('id', $id)->first();
    }

    public function getAreaByOrderId($order, $vendorId)
    {
        return ServiceArea::where('zone_id', $order->zone_id)->where('township_id', $order->township_id)->where('vendor_id', $vendorId)->first();
    }
}