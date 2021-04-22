<?php
namespace App\Repositories\Aircon;
use App\Repositories\BaseRepository;
use App\Exceptions\NotFoundException;
use App\Models\Order;
use App\Models\Vendors\VendorUser;

class OrderRepository extends BaseRepository
{
    public function __construct(Order $model,VendorUser $vendorUsrModel)
    {
        $this->model = $model;
        $this->vendorUsrModel = $vendorUsrModel;
        $this->perPage = config('enums.perPage');
        $this->publishStatus = config('enums.publishStatus');
    } 

    public function getByOrderStatusAndId($id)
    {
        return $this->model->where('order_status', 0)->where('id', $id)->first();
    }

    public function orderDetailAccept($id , $request)
    {
        $vendorUser = $this->vendorUsrModel->where('id',$request->auth_user_id)->first();

        $vendorOrder = $this->getById($id);

        if (!$vendorOrder) {
            throw new NotFoundException(trans('message.notFoundMsg'));
        }
        
        $vendorOrder->update([
            'order_status' => 1,
            'vendor_id' =>  $vendorUser->vendor_id,
        ]);

        return $this->getById($id);
    }
  

}