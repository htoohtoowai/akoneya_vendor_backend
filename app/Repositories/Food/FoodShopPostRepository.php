<?php

namespace App\Repositories\Food;

use App\Exceptions\NotFoundException;
use App\Models\Foods\FoodShopPost;
use App\Models\Foods\FoodShopPostLike;
use App\Models\Foods\FoodShopPostComment;
use App\Models\Foods\FoodShopPostMedia;
use App\Repositories\BaseRepository;

class FoodShopPostRepository extends BaseRepository
{
    public function __construct(FoodShopPost $model, FoodShopPostMedia $foodShopPostMediaModel)
    {
        $this->model = $model;
        $this->foodShopPostMediaModel = $foodShopPostMediaModel;
        $this->foodShopDirectory = config('media.foodShop.post.directory');
        $this->mediaMaxUploadLimit = config('media.foodShop.post.maxUploadLimit');
        $this->mediaMinUploadLimit = config('media.foodShop.post.minUploadLimit');
        $this->nextId = 0;
        $this->perPage = config('enums.perPage');
    }

    public function getAllPostsWithPagination($authId, $nextId)
    {
        $vendorUser = $this->getUserInfo($authId);
        $getAll = $this->model->where('vendor_id', $vendorUser->vendor_id)
                                ->where(function ($query) use ($nextId) {
                                    if ($nextId != 0) {
                                        $query->where('id', '<=', $nextId);
                                    }
                                })->orderBy('id', 'DESC')->limit($this->perPage + 1)->get();

        $totalCount = $getAll->count();

        if ($totalCount > $this->perPage) {
            $this->nextId = $getAll[$this->perPage]->id;
            unset($getAll[$totalCount - 1]);
        } else {
            $this->nextId = null;
        }

        return ['result' => $getAll, 'nextId' => $this->nextId];
    }

    public function create($request)
    {
        $vendorUser = $this->getUserInfo($request->auth_user_id);

        $foodShopPost = $this->model->create([
            'vendor_id' => $vendorUser->vendor_id,  
            'title' => $request->title,
            'description' => $request->description,
            'price' => $request->price,
        ]);

        $this->storeMedia($request->mediaList, $foodShopPost->id);
    }

    public function update($request, $id)
    {
        $vendorUser = $this->getUserInfo($request->auth_user_id);

        $foodShopPost = $this->getBypostIdAndAuthId($id, $vendorUser->vendor_id);
        if (!$foodShopPost) {
            throw new NotFoundException(trans('message.notFoundMsg'));
        }

        if ($request->deletedMediaIds) {
            $this->deleteMedia($request->deletedMediaIds, $id);
        }

        $this->validationForMediaCount($request->mediaList, $request->deletedMediaIds, $id);

        $this->storeMedia($request->mediaList, $id);
        $foodShopPost->update([
            'vendor_id' => $vendorUser->vendor_id,
            'title' => $request->title,
            'description' => $request->description,
            'price' => $request->price,
        ]);
    }

    public function getPostDetails($post)
    {
        $post->likes = FoodShopPostLike::where('food_shop_post_id', $post->id)->count();

        $post->comments  = FoodShopPostComment::where('food_shop_post_id', $post->id)->count();
        
        return $post;
    }

    public function deletePost($authId, $id)
    {
        $vendorUser = $this->getUserInfo($authId);

        $foodShopPost = $this->getBypostIdAndAuthId($id, $vendorUser->vendor_id);
        if (!$foodShopPost) {
            throw new NotFoundException(trans('message.notFoundMsg'));
        }
        $foodShopPost->delete();
        $getMedia = $this->foodShopPostMediaModel->where('food_shop_post_id', $id)->pluck('id')->toArray();

        $this->deleteMedia($getMedia, $id);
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

    public function deleteMedia($deletedMediaIds, $foodShopPostId)
    {
        if ($deletedMediaIds) {
            foreach ($deletedMediaIds as $mediaId) {
                $media = $this->foodShopPostMediaModel->where('id', $mediaId)->where('food_shop_post_id', $foodShopPostId)->first();
                if (!$media) {
                    throw new NotFoundException(trans('message.mediaNotFoundMsg'));
                }
                deleteFileFromAkoneyaMedia($media->media_path);
                $media->delete();
            }
        }
    }

    public function validationForMediaCount($mediaList = null, $deletedMediaIds = null, $foodShopPostId)
    {
        $totalMediaCount = $this->foodShopPostMediaModel->where('food_shop_post_id', $foodShopPostId)->count();

        if ($mediaList) {
            $totalMediaCount = $totalMediaCount + count($mediaList);
        }
        if ($deletedMediaIds) {
            $totalMediaCount = $totalMediaCount - count($deletedMediaIds);
        }
        if ($totalMediaCount > $this->mediaMaxUploadLimit) {
            throw new NotFoundException(trans('message.overMediaUploadLimit'));
        }
        if ($totalMediaCount < $this->mediaMinUploadLimit) {
            throw new NotFoundException(trans('message.atLeastUploadLimit'));
        }
    }
}
