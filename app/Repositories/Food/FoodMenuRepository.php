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
        $this->foodDirectory = config('media.foodDirectory');
    }

    public function createFoodMenu($request)
    {
        $userInfo = $this->getUserInfo($request->auth_user_id);

        $mealType = explode(',', $request->mealType);
        $request->mealType = json_encode($mealType);

        return $this->model->create([
                'vendor_id' => $userInfo->vendor_id,
                'food_shop_id' => $request->foodShopId,
                'name' => $request->name,
                'food_shop_category_id' => $request->foodShopCategoryId,
                'description' => $request->description,
                'meal_type' => $request->mealType,
                'image' => base64ImageUploadToAkoneyaMedia($request->image, $this->foodDirectory),
        ]);
    }

    public function updateFoodMenu($request, $data, $foodMenuId, $authVendorId)
    {
        $mealType = explode(',', $request->mealType);
        $request->mealType = json_encode($mealType);

        $data->update([
            'vendor_id' => $authVendorId,
            'food_shop_id' => $request->foodShopId,
            'name' => $request->name,
            'food_shop_category_id' => $request->foodShopCategoryId,
            'description' => $request->description,
            'meal_type' => $request->mealType,
            'image' => base64ImageUploadToAkoneyaMedia($request->image, $this->foodDirectory),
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
}
