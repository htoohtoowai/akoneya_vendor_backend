<?php 

namespace App\Http\Controllers\API\ElectricalService;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Utilities\HttpResponseUtility;
use App\Services\ElectricalService\AcceptedOrderService;
use App\Filters\ElectricalService\AcceptedOrderFilter;
use App\Http\Resources\ElectricalService\ElectricalAcceptedOrderResource;
use App\Http\Resources\ElectricalService\ElectricalAcceptedOrderListResourceCollection;

class AcceptedOrderController extends Controller
{
    protected $httpResponseUtility;

    public function __construct(HttpResponseUtility $httpResponseUtility, AcceptedOrderService $acceptedOrderService, AcceptedOrderFilter $acceptedOrderFilter)
    {
        $this->successStatusCode = config('http_status.success');
        $this->badRequestStatusCode = config('http_status.badRequest');
        $this->successMsg = config('message.successMsg');
        $this->httpResponseUtility = $httpResponseUtility;
        $this->acceptedOrderService = $acceptedOrderService;
        $this->electricalServiceCategoryId = config('enums.serviceCategory.electrical');
        $this->acceptedOrderFilter = $acceptedOrderFilter;
    }

    public function getAcceptedOrdersList(Request $request)
    {
        $acceptedOrders =  $this->acceptedOrderService->getAcceptedOrderList($this->acceptedOrderFilter, $request, $this->electricalServiceCategoryId);
        return $this->httpResponseUtility->successResponse(new ElectricalAcceptedOrderListResourceCollection($acceptedOrders['result'], $acceptedOrders['nextId']));
    }

    public function getAcceptedOrderDetails(Request $request)
    {
        $data = $this->acceptedOrderService->getOrderDetails($request, $this->electricalServiceCategoryId);
        return $this->httpResponseUtility->successResponse(new ElectricalAcceptedOrderResource($data['order']));
    }
}