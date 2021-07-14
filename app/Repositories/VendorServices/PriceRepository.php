<?php

namespace App\Repositories\VendorServices;

use App\Exceptions\BadRequestException;
use App\Exceptions\NotFoundException;
use App\Models\Service\ServicePrice;
use App\Repositories\BaseRepository;
use App\User;

class PriceRepository extends BaseRepository
{
    public function __construct(ServicePrice $model, User $vendorUsrModel)
    {
        $this->model = $model;
        $this->vendorUsrModel = $vendorUsrModel;
    }

    public function createPrice($serviceCategoryId, $request)
    {
        $vendorUser = $this->vendorUsrModel->where('id', $request->auth_user_id)->first();

        $existingPrice = $this->checkExistingServicePrice($serviceCategoryId, $request->serviceTypeId, $vendorUser->vendor_id);

        if ($existingPrice) {
            throw new BadRequestException(trans('message.alreadyExistServicePrice'));
        }

        return $this->model->create([
            'service_category_id' => $serviceCategoryId,
            'service_type_id' => $request->serviceTypeId,
            'vendor_id' => $vendorUser->vendor_id,
            'price' => $request->price,
        ]);
    }

    public function updatePrice($serviceCategoryId, $priceId, $request)
    {
        $vendorUser = $this->vendorUsrModel->where('id', $request->auth_user_id)->first();

        $servicePrice = $this->getBypriceIdAndAuthId($priceId, $vendorUser->vendor_id);

        if (!$servicePrice) {
            throw new NotFoundException(trans('message.notFoundMsg'));
        }

        if ($servicePrice->service_type_id != $request->serviceTypeId) {
            $existingServicePrice = $this->checkExistingServicePrice($serviceCategoryId, $request->serviceTypeId, $vendorUser->vendor_id);

            if ($existingServicePrice) {
                throw new BadRequestException(trans('message.alreadyExistServiceType'));
            }
        }

        $servicePrice->update([
            'service_category_id' => $serviceCategoryId,
            'service_type_id' => $request->serviceTypeId,
            'price' => $request->price,
        ]);

        return $this->getBypriceIdAndAuthId($priceId, $vendorUser->vendor_id);
    }

    public function deletePrice($request, $serviceId, $priceId)
    {
        $vendorUser = $this->vendorUsrModel->where('id', $request->auth_user_id)->first();

        $servicePrice = $this->model->where('id', $priceId)->where('service_category_id', $serviceId)->where('vendor_id', $vendorUser->vendor_id)->first();

        if (!$servicePrice) {
            throw new NotFoundException(trans('message.notFoundMsg'));
        }
        $servicePrice->delete();
    }

    public function getPaginatedByCategoryId($request, $categoryId, $nextId)
    {
        $vendorUser = $this->vendorUsrModel->where('id', $request->auth_user_id)->first();

        $getAll = $this->model->where(function ($query) use ($nextId) {
            if ($nextId != 0) {
                $query->where('id', '<=', $nextId);
            }
        })
            ->where('vendor_id', $vendorUser->vendor_id)
            ->where('service_category_id', $categoryId)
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

    public function checkExistingServicePrice($serviceCategoryId, $serviceTypeId, $vendorId)
    {
        return $this->model->where('service_category_id', $serviceCategoryId)->where('service_type_id', $serviceTypeId)->where('vendor_id', $vendorId)->first();
    }

    public function getPriceByServiceIdAndAuthId($authId, $serviceId)
    {
        $userInfo = $this->getUserInfo($authId);

        return $this->model::where('vendor_id', $userInfo->vendor_id)->where('service_category_id', $serviceId)->get();
    }

    public function checkPriceByServiceIdAndAuthId($vendorId, $serviceCategoryId)
    {
        return $this->model::where('vendor_id', $vendorId)->where('service_category_id', $serviceCategoryId)->first();
    }

    public function createPlumbingServicePrice($request)
    {
        $this->model->create([
            'service_category_id' => config('enums.serviceCategory.plumbing'),
            'service_type_id' => $request->serviceTypeId,
            'vendor_id' => $this->getUserInfo($request->auth_user_id)->vendor_id,
            'price' => $request->price,
        ]);
    }
}
