<?php

namespace App\Repositories\Food;

use App\Models\Foods\FoodMenu;
use App\Models\Foods\FoodShop;
use App\Models\Foods\FoodShopCategory;
use App\Repositories\BaseRepository;
use App\User;

class FoodMenuRepository extends BaseRepository
{
    public function __construct(FoodMenu $model, User $vendorUsrModel)
    {
        $this->model = $model;
        $this->vendorUsrModel = $vendorUsrModel;
        $this->foodMenuDirectory = config('media.foodShop.menu.directory');
        $this->perPage = config('enums.perPage');
    }

    public function createFoodMenu($request, $foodShopId, $authVendorId)
    {
        $userInfo = $this->getUserInfo($request->auth_user_id);

        $mealType = explode(',', $request->mealType);
        $request->mealType = json_encode($mealType);

        return $this->model->create([
                'vendor_id' => $authVendorId,
                'name' => $request->name,
                'food_shop_id' => $foodShopId,
                'price' => $request->price,
                'food_shop_category_id' => $request->foodCategoryId,
                'description' => $request->description,
                'meal_type' => $request->mealType,
                'image' => fileUploadToAkoneyaMedia($request->image, $this->foodMenuDirectory),
        ]);
    }

    public function updateFoodMenu($request, $data, $foodMenuId, $authVendorId, $foodShopId)
    {
        $mealType = explode(',', $request->mealType);
        $request->mealType = json_encode($mealType);

        if ($request->image) {
            $image = fileUploadToAkoneyaMedia($request->image, $this->foodMenuDirectory);
            deleteFileFromAkoneyaMedia($data->image);
        } else {
            $image = $data->image;
        }

        $data->update([
            'vendor_id' => $authVendorId,
            'name' => $request->name,
            'food_shop_id' => $foodShopId,
            'price' => $request->price,
            'food_shop_category_id' => $request->foodCategoryId,
            'description' => $request->description,
            'meal_type' => $request->mealType,
            'image' => $image,
        ]);
    }

    public function checkFoodShop($foodShopId)
    {
        return FoodShop::where('id', $foodShopId)->first();
    }

    public function checkFoodShopCategory($foodShopCategoryId)
    {
        return FoodShopCategory::where('id', $foodShopCategoryId)->first();
    }

    public function getFoodShopByAuthId($authId)
    {
        return FoodShop::where('vendor_id', $authId)->first();
    }

    public function getMenuByAuthId($authId)
    {
        return $this->model->where('vendor_id', $authId)->first();
    }

    public function checkFoodMenu($request, $foodMenuId)
    {
        $menu = $this->model->where('id', $foodMenuId)->first();
        
        if($request->disableStatus==0){
            return  $menu->update([
                'disable_status' => $request->disableStatus,
                'stock_out_status' => 0
            ]);
        }

        if($request->outOfStockStatus==0){
            return  $menu->update([
                'stock_out_status' => 0
            ]);
        }
    }

    public function getPaginatedByFilterAndNextIdAndAuthId($filter, $nextId, $vendorId)
    {
        $getAll = $this->model->filter($filter)->where(function ($query) use ($nextId) {
            if ($nextId != 0) {
                $query->where('id', '<=', $nextId);
            }
        })->where('vendor_id',$vendorId)->orderBy('id', 'DESC')->limit($this->perPage + 1)->get();
        $totalCount = $getAll->count();

        if ($totalCount > $this->perPage) {
            $this->nextId = $getAll[$this->perPage]->id;
            unset($getAll[$totalCount - 1]);
        } else {
            $this->nextId = null;
        }

        return ['result' => $getAll, 'nextId' => $this->nextId];
    }
}
