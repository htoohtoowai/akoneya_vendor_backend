<?php

namespace App\Repositories\Food;

use App\Models\Foods\FoodShopPost;
use App\Models\Foods\FoodShopPostMedia;
use App\Repositories\BaseRepository;
use App\Repositories\VendorServices\VendorUserRepository;

class FoodShopPostRepository extends BaseRepository
{
    public function __construct(FoodShopPost $model, VendorUserRepository $vendorUserRepo, FoodShopPostMedia $foodShopPostMediaModel)
    {
        $this->model = $model;
        $this->foodShopPostMediaModel = $foodShopPostMediaModel;
        $this->vendorUserRepo = $vendorUserRepo;
        $this->foodShopDirectory = config('media.foodShop.postDirectory');
    }

    public function create($request)
    {
        $vendorUser = $this->vendorUserRepo->getById($request->auth_user_id);

        $foodShopPost = $this->model->create([
            'vendor_id' => $vendorUser->vendor_id,
            'title' => $request->title,
            'description' => $request->description,
            'price' => $request->price,
        ]);

        $this->storeMedia($request->mediaList, $foodShopPost->id);
    }

    public function storeMedia($mediaList, $foodShopPostId)
    {
        $foodShopPostMedia = [];
        if ($mediaList) {
            foreach ($mediaList as $value) {
                $mediaPath = fileUploadToAkoneyaMedia($value, $this->foodShopDirectory);

                if (isset($mediaPath)) {
                    $foodShopPostMedia[] = $this->foodShopPostMediaModel->create([
                        'food_shop_post_id' => $foodShopPostId,
                        'media_path' => $mediaPath,
                    ]);
                }
            }
        }
    }
}
