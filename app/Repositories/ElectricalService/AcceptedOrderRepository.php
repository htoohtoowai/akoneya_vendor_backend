<?php 

namespace APP\Repositories\ElectricalService;

use App\Repositories\BaseRepository;
use App\Exceptions\NotFoundException;
use App\Models\Order;
use Illuminate\Http\Request;
use App\User;
use App\Models\ElectricalService\ElectricalServiceOrderDetails;
use App\Filters\ElectricalService\AcceptedOrderFilter;

class AcceptedOrderRepository extends BaseRepository
{
    public function __construct(Order $orderModel, User $userModel)
    {
        $this->orderModel = $orderModel;
        $this->userModel = $userModel;
        $this->inProgressStatus = config('enums.orderStatus.inProgress');
        $this->doneStatus = config('enums.orderStatus.done');
        $this->rejectedStatus = config('enums.orderStatus.rejected');
    }

    public function getServiceCategoryData($serviceCategoryId)
    {
        return $this->getServiceCategoryById($serviceCategoryId);
    }

    public function getVendorInformation(int $vendorId = 0)
    {
        return $this->isIndividual($vendorId);
    }

    public function getUserData($userId)
    {
        return $this->getUserInfo($userId);
    }

    public function getAcceptedOrderList(AcceptedOrderFilter $filter, int $vendorId, int $serviceCategoryId, array $orderStatus,int $nextId = 0, $isIndividual = null)
    {
        return  Order::select(
            'orders.id',
            'orders.customer_id',
            'orders.order_status',
            'orders.desire_date',
            'orders.desire_time',
            'orders.zone_id',
            'orders.township_id',
            'orders.total_price',
            'client_users.name'
        )
            ->join('client_users', 'client_users.id', '=', 'orders.customer_id')
            ->where('orders.vendor_id', $vendorId)
            ->where('orders.is_individual', $isIndividual)
            ->where('orders.service_category_id', $serviceCategoryId)
            ->whereIn('orders.order_status', $orderStatus)
            ->filter($filter)->where(
                function ($query) use ($nextId) 
                {
                    if ($nextId != 0) {
                        $query->where('orders.id', '<=', $nextId);
                    }
                })
            ->orderBy('orders.id', 'DESC')->limit(10 + 1)->get();
    }

    public function getAcceptedOrderById(int $vendorId, array $orderStatus, Request $request, int $serviceCategoryId, $isIndividual = null)
    {
        return Order::where('vendor_id', $vendorId)
            ->where('service_category_id', $serviceCategoryId)
            ->where('is_individual', $isIndividual)
            ->whereIn('order_status', $orderStatus)
            ->where('id', $request->orderId)
            ->first();
    }

    public function getAcceptedOrderDetailsById(int $orderId)
    {
        return ElectricalServiceOrderDetails::where('order_id', $orderId)->get();
    }
}