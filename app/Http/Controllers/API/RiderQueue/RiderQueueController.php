<?php

namespace App\Http\Controllers\API\RiderQueue;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\RiderQueue\RiderQueueService;
use App\Http\Utilities\HttpResponseUtility;

class RiderQueueController extends Controller
{
    public function __construct(RiderQueueService $riderQueueService, HttpResponseUtility $httpResponseUtility)
    {
        $this->riderQueueService = $riderQueueService;
        $this->successStatusCode = config('http_status.success');
        $this->badRequestStatusCode = config('http_status.badRequest');
        $this->successMsg = config('message.successMsg');
        $this->httpResponseUtility = $httpResponseUtility;
    }

    public function searchRider()
    {
        $this->riderQueueService->searchRider();

        return $this->httpResponseUtility->successResponse();
    }

    public function acceptRider($id, Request $request)
    {
        $this->riderQueueService->acceptRider($id, $request);

        return $this->httpResponseUtility->successResponse();
    }
}
