<?php

namespace App\Http\Controllers\API\HouseKeeping;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\VendorServices\ChangeOrderStatusRequest;

use App\Http\Utilities\HttpResponseUtility;
use App\Services\Comment\CommentService;

class CommentController extends Controller
{
    public function __construct(CommentService $commentService, HttpResponseUtility $httpResponseUtility)
    {
        $this->commentService = $commentService;
        $this->successStatusCode = config('http_status.success');
        $this->badRequestStatusCode = config('http_status.badRequest');
        $this->successMsg = config('message.successMsg');
        $this->httpResponseUtility = $httpResponseUtility;

    }

    public function orderComment()
    {
        
    }



}
