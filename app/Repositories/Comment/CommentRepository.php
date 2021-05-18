<?php
namespace App\Repositories\Comment;
use App\Repositories\BaseRepository;
use App\Exceptions\NotFoundException;
use App\Models\Order;
use App\User;
use App\Models\Service\ServiceArea;
use App\Models\Service\ServicePrice;
use App\Models\OrderComment;
use App\Models\HousekeepingService\HousekeepingServiceOrderDetail;
use App\Models\PointHistory;


class CommentRepository extends BaseRepository
{
    public function __construct(OrderComment $model,User $vendorUsrModel)
    {
        $this->model = $model;
        $this->vendorUsrModel = $vendorUsrModel;
        $this->perPage = config('enums.perPage');
    }

    public function getByIdAndCustomerIdAndSenderId($id,$request)
    {
        $vendorUser = $this->vendorUsrModel->where('id',$request->auth_user_id)->first();
    	return $this->model->where('id',$id)->where('vendor_id',$vendorUser->vendor_id)->where('sender_id',$vendorUser->vendor_id)->first();
    }

}