<?php 

namespace APP\Repositories\ElectricalService;

use App\Repositories\BaseRepository;
use App\Exceptions\NotFoundException;
use App\Models\Order;
use Illuminate\Http\Request;
use App\User;
use App\Models\ElectricalService\ElectricalServiceOrderDetails;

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

    public function getOrderDetailsById(Request $request, int $serviceCategoryId)
    {
        $serviceCategory = $this->getServiceCategoryById($serviceCategoryId);

        if (!$serviceCategory) {
            throw new NotFoundException(trans('message.notFoundMsg'));
        }
        $userInfo = $this->getUserInfo($request->auth_user_id);

        $getOrderStatus = [
            $this->inProgressStatus,
            $this->doneStatus,
            $this->rejectedStatus
        ];

        $order = Order::where('vendor_id', $userInfo->vendor_id)
                    ->where('service_category_id', $serviceCategoryId)
                    ->whereIn('order_status', $getOrderStatus)
                    ->where('id', $request->orderId)
                    ->first();

        if (!$order) {
            throw new NotFoundException(trans('message.notFoundMsg'));
        }

        $orderDetails = ElectricalServiceOrderDetails::where('order_id', $order->id)->get();

        return ["order" => $order, "orderDetails" => $orderDetails];
    }
}