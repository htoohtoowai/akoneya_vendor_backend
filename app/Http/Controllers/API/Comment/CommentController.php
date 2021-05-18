<?php

namespace App\Http\Controllers\API\Comment;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\VendorServices\ChangeOrderStatusRequest;

use App\Http\Utilities\HttpResponseUtility;
use App\Services\Comment\CommentService;
use App\Http\Requests\Comment\CommentCreateRequest;
use App\Http\Requests\Comment\CommentUpdateRequest;
use App\Http\Resources\Comment\OrderCommentResource;
use App\Services\CustomerNotificationService;

class CommentController extends Controller
{
    public function __construct(CommentService $commentService, HttpResponseUtility $httpResponseUtility,CustomerNotificationService $customerNotificationService)
    {
        $this->commentService = $commentService;
        $this->successStatusCode = config('http_status.success');
        $this->badRequestStatusCode = config('http_status.badRequest');
        $this->successMsg = config('message.successMsg');
        $this->httpResponseUtility = $httpResponseUtility;
        $this->customerNotificationService = $customerNotificationService;
    }

    public function getCommentsByOrderId(Request $request,$orderId)
    {
    	$data = $this->commentService->getCommentsByOrderId($request,$orderId);
    	return $this->httpResponseUtility->successResponse(OrderCommentResource::collection($data));
    }

    public function orderComment(CommentCreateRequest $request,$orderId)
    {
        $comment = $this->commentService->createComment($request,$orderId);
        $order = $this->commentService->getOrderById($orderId);
        
        $this->customerNotificationService->sendOrderNoti($order,$comment->comment);

        return $this->httpResponseUtility->createResponse(null, trans('message.commentCreateSuccessMsg'));
    }

    public function deleteCommentsByOrderId(Request $request,$orderId,$commentId)
    {
        $this->commentService->deleteCommentsByOrderId($request,$orderId,$commentId);
        return $this->httpResponseUtility->deleteResponse();
    }

    public function updateCommentsByOrderId(CommentUpdateRequest $request,$orderId,$commentId)
    {
        $this->commentService->updateCommentsByOrderId($request,$orderId,$commentId);
        return $this->httpResponseUtility->updateResponse();
    }

}
