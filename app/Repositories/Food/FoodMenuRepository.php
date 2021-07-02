<?php
namespace App\Repositories\Food;
use App\Repositories\BaseRepository;
use App\Exceptions\BadRequestException;
use App\Exceptions\NotFoundException;
use App\User;
use App\Models\Foods\FoodMenu;
use App\Models\Foods\FoodShop;
use App\Models\Foods\FoodShopCategory;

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

        if( !empty($request->option)){
            $option = explode(',', $request->option);
            $request->option = json_encode($option);
        }else{
            $request->option = null;
        }
        return $this->model->create([
                'vendor_id' => $userInfo->vendor_id,
                'food_shop_id' => $request->foodShopId,
                'name' => $request->name,
                'food_shop_category_id' => $request->foodShopCategoryId,
                'price' => $request->price,
                'description' => $request->description,
                'meal_type' => $request->mealType,
                'image' => base64ImageUploadToAkoneyaMedia($request->image, $this->foodDirectory),
                'option' => $request->option,
        ]);

    }

    public function updateFoodMenu($request,$foodMenuId)
    {
        $userInfo = $this->getUserInfo($request->auth_user_id); 

        if( !empty($request->option)){
            $option = explode(',', $request->option);
            $request->option = json_encode($option);
        }else{
            $request->option = null;
        }

        $foodMenu = $this->model->where('id',$foodMenuId)->where('vendor_id',$userInfo->vendor_id)->first();

        if (!$foodMenu) {
            throw new NotFoundException(trans('message.notFoundMsg'));
        }
        
        $foodMenu->update([
            'vendor_id' => $userInfo->vendor_id,
            'food_shop_id' => $request->foodShopId,
            'name' => $request->name,
            'food_shop_category_id' => $request->foodShopCategoryId,
            'price' => $request->price,
            'description' => $request->description,
            'meal_type' => $request->mealType,
            'image' => base64ImageUploadToAkoneyaMedia($request->image, $this->foodDirectory),
            'option' => $request->option,
        ]);
    }

    public function deleteFoodMenu($request,$foodMenuId)
    {   
        $userInfo = $this->getUserInfo($request->auth_user_id); 

        $foodMenu = $this->model->where('id',$foodMenuId)->where('vendor_id',$userInfo->vendor_id)->first();

        if (!$foodMenu) {
            throw new NotFoundException(trans('message.notFoundMsg'));
        }
    
        $foodMenu->delete();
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