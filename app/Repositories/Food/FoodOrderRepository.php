<?php
namespace App\Repositories\Food;
use App\Repositories\BaseRepository;
use App\Exceptions\BadRequestException;
use App\Exceptions\NotFoundException;
use App\Http\Controllers\API\HouseKeeping\OrderController;
use App\User;
use App\Models\Order;

class FoodOrderRepository extends BaseRepository
{
    public function __construct(Order $model, User $vendorUsrModel)
    {
        $this->model = $model;
        $this->foodShopCategoryId = config('enums.serviceCategory.foodshop');
    }

    public function getAllFoodOrder($foodOrderFilter, $request, $nextId)
    {
        $userInfo = $this->getUserInfo($request->auth_user_id); 
        $getAll = $this->model->where(function ($query) use ($nextId) {
            if ($nextId != 0) {
                $query->where('id', '<=', $nextId);
            }
        })
        ->where('vendor_id',$userInfo->vendor_id)
        ->where('service_category_id',$this->foodShopCategoryId)
        ->filter($foodOrderFilter)
        ->orderBy('id', 'DESC')->limit(10 + 1)->get();

        $totalCount = $getAll->count();

        if ($totalCount > 10) {
            $this->nextId = $getAll[10]->id;
            unset($getAll[$totalCount - 1]);
        } else {
            $this->nextId = null;
        }

        return ['result' => $getAll, 'nextId' => $this->nextId];
    }

}