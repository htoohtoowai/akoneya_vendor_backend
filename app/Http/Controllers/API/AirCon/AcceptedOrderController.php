<?php

namespace App\Http\Controllers\API\AirCon;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Utilities\HttpResponseUtility;

class AcceptedOrderController extends Controller
{
    public function __construct(HttpResponseUtility $httpResponseUtility)
    {
        $this->successStatusCode = config('http_status.success');
        $this->badRequestStatusCode = config('http_status.badRequest');
        $this->successMsg = config('message.successMsg');
        $this->httpResponseUtility = $httpResponseUtility;
    }
}
