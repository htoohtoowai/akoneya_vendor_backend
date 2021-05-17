<?php
namespace App\Services\Comment;

use App\Repositories\Comment\Comment;
use App\Exceptions\NotFoundException;
use App\Models\Customer;
use App\Repositories\Comment\CommentRepository;
use App\Repositories\Aircon\OrderRepository;

class CommentService
{
    public function __construct(CommentRepository $commentRepo,OrderRepository $orderRepo)
    {
        $this->commentRepo = $commentRepo;
        $this->orderRepo = $orderRepo;
        $this->inProgressOrderStatus = config('enums.inProgressOrderStatus');
    }

    public function createComment($request,$orderId)
    {
    	$inProgressOrder = $this->orderRepo->getOrderByOrderIdCustomerIdStatus($orderId,$request,$this->inProgressOrderStatus);

    	if(!$inProgressOrder) {
    		throw new NotFoundException(trans('message.notFoundMsg'));
    	}

    	$orderComment = $this->commentRepo->create([
    		'order_id' => $inProgressOrder->id,
    		'customer_id' => $inProgressOrder->customer_id,
    		'vendor_id' => $inProgressOrder->vendor_id,
    		'sender_id' => $inProgressOrder->vendor_id,
    		'receiver_id' => $inProgressOrder->customer_id,
    		'comment' => $request->comment
    	]);

    	return $orderComment;
    }

    public function getCommentsByOrderId($request,$orderId)
    {
        $inProgressOrder = $this->orderRepo->getOrderByOrderIdCustomerId($orderId,$request);
       
        if(!$inProgressOrder) {
            throw new NotFoundException(trans('message.notFoundMsg'));
        }

        return $inProgressOrder->orderComments;
    }

    public function deleteCommentsByOrderId($request,$orderId,$commentId)
    {
        $inProgressOrder = $this->orderRepo->getOrderByOrderIdCustomerIdStatus($orderId,$request,$this->inProgressOrderStatus);

        if(!$inProgressOrder) {
            throw new NotFoundException(trans('message.notFoundMsg'));
        }

        $comment = $this->commentRepo->getByIdAndCustomerIdAndSenderId($commentId,$request);
        if(!$comment) {
            throw new NotFoundException(trans('message.notFoundMsg'));
        }

        return $this->commentRepo->delete($comment->id);
    }

    public function updateCommentsByOrderId($request,$orderId,$commentId)
    {
        $inProgressOrder = $this->orderRepo->getOrderByOrderIdCustomerIdStatus($orderId, $request, $this->inProgressOrderStatus);

        if (!$inProgressOrder) {
            throw new NotFoundException(trans('message.notFoundMsg'));
        }

        $comment = $this->commentRepo->getByIdAndCustomerIdAndSenderId($commentId, $request);
        if (!$comment) {
            throw new NotFoundException(trans('message.notFoundMsg'));
        }

        $orderComment = $comment->update([
            'comment' => $request->comment
        ]);
        
        return $orderComment;
    }
    public function getOrderById($id)
    {
        return $this->orderRepo->getById($id);
    }

}