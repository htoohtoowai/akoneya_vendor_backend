<?php

namespace App\Repositories\Food;

use App\Models\Order;
use App\Repositories\BaseRepository;
use App\User;

class FoodOrderRepository extends BaseRepository
{
    public function __construct(Order $model, User $vendorUsrModel)
    {
        $this->model = $model;
        $this->perPage = config('enums.perPage');
        $this->foodShopCategoryId = config('enums.serviceCategory.foodshop');
    }

    public function getAllFoodOrder($foodOrderFilter, $request, $nextId)
    {
        $userInfo = $this->getUserInfo($request->auth_user_id);

        $getAll = $this->model->filter($foodOrderFilter)->where(function ($query) use ($nextId, $request) {
            if ($nextId != 0) {
                $query->where('id', '<=', $nextId);
            }
            if ($request->orderStatus != null && $request->orderStatus != 'null') {
                $query->where('order_status', $request->orderStatus);
            }
        })
        ->where('vendor_id', $userInfo->vendor_id)
        ->where('service_category_id', $this->foodShopCategoryId)
        ->orderBy('id', 'DESC')
        ->limit($this->perPage + 1)
        ->get();

        $totalCount = $getAll->count();

        if ($totalCount > $this->perPage) {
            $this->nextId = $getAll[$this->perPage]->id;
            unset($getAll[$totalCount - 1]);
        } else {
            $this->nextId = null;
        }

        return ['result' => $getAll, 'nextId' => $this->nextId];
    }

    public function getPendingOrder($id, $authId)
    {
        return $this->model->where('id', $id)->where('order_status', config('enums.orderStatus.pending'))->where('vendor_id', $authId)->first();
    }

    public function getInprogressOrder($id, $authId)
    {
        return $this->model->where('id', $id)->where('order_status', config('enums.orderStatus.inProgress'))->where('vendor_id', $authId)->first();
    }
}
