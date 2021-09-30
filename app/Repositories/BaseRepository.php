<?php

namespace App\Repositories;

use App\Models\Customer;
use App\Models\Service\ServiceArea;
use App\Models\Service\ServiceCategory;
use App\Models\Vendors\VendorAvaliableService;
use App\Models\Vendors\VendorInformation;
use App\Models\Order;
use App\Models\Quotation;
use App\Models\OrderVendor;
use App\User;
use Illuminate\Database\Eloquent\Model;

abstract class BaseRepository
{
    protected $model;

    public function __construct(Model $model)
    {
        $this->model = $model;
        $this->disableDeletedStatus = config('enums.disableDeletedStatus');
        $this->enableDeletedStatus = config('enums.enableDeletedStatus');
        $this->nextId = 0;
        $this->perPage = config('enums.perPage');
        $this->pendingStatus = config('enums.orderStatus.pending');
        $this->notSurvey = config('enums.survey.notSurvey');
    }

    public function create(array $data)
    {
        return $this->model->create($data);
    }

    public function getAll()
    {
        return $this->model->orderBy('id', 'DESC')->get();
    }

    public function getPaginatedByNextId($nextId)
    {
        $getAll = $this->model->where(function ($query) use ($nextId) {
            if ($nextId != 0) {
                $query->where('id', '<=', $nextId);
            }
        })
        ->orderBy('id', 'DESC')->limit($this->perPage + 1)->get();

        $totalCount = $getAll->count();

        if ($totalCount > $this->perPage) {
            $this->nextId = $getAll[$this->perPage]->id;
            unset($getAll[$totalCount - 1]);
        } else {
            $this->nextId = null;
        }

        return ['result' => $getAll, 'nextId' => $this->nextId];
    }

    public function getById($id)
    {
        return $this->model->where('id', $id)->first();
    }

    public function getPaginated($page)
    {
        return $this->model->where('deleted_status', $this->disableDeletedStatus)->orderBy('id', 'DESC')->paginate($page);
    }

    public function update(array $data, $id)
    {
        $getData = $this->getById($id);
        $getData->fill($data);

        return $getData->push();
    }

    public function delete($id)
    {
        return $this->model->destroy($id);
    }

    public function softDelete($id)
    {
        $getData = $this->getById($id);
        $getData['deleted_status'] = $this->enableDeletedStatus;

        return $getData->push();
    }

    public function getBypriceIdAndAuthId($priceId, $vendorId)
    {
        return $this->model->where('id', $priceId)->where('vendor_id', $vendorId)->first();
    }

    public function getPaginatedByFilterAndNextId($filter, $nextId)
    {
        $getAll = $this->model->filter($filter)->where(function ($query) use ($nextId) {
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

    public function getUserInfo($id)
    {
        return User::where('id', $id)->first();
    }

    public function customerInfo($id)
    {
        return Customer::where('id', $id)->first();
    }

    public function getServiceCategoryById($id)
    {
        return ServiceCategory::where('id', $id)->first();
    }

    public function getSerivceArealistByVendorIdAndServiceId($vendorId, $serviceId)
    {
        return ServiceArea::where('vendor_id', $vendorId)->where('service_category_id', $serviceId)->get();
    }

    public function checkAvailableServiceWithAuthId($categoryId, $authId)
    {
        $vendorId = $this->getUserInfo($authId)->vendor_id;

        return VendorAvaliableService::where('service_category_id', $categoryId)->where('vendor_id', $vendorId)->first();
    }

    public function isIndividual($vendorId)
    {
        return VendorInformation::where('id', $vendorId)->where('is_individual', 1)->first();
    }

    public function getBypostIdAndAuthId($postId, $authId)
    {
        return $this->model->where('id', $postId)->where('vendor_id', $authId)->first();
    }

    public function getPendingOrderById($id)
    {
        return $this->model->where('order_status', $this->pendingStatus)->where('id', $id)->first();
    }

    public function getAreaByOrderId($order, $vendorId)
    {
        return ServiceArea::where('zone_id', $order->zone_id)->where('township_id', $order->township_id)->where('vendor_id', $vendorId)->first();
    }

    public function getServicePricePaginatedByCategoryId($request, $nextId, $categoryId)
    {
        $getAll = $this->model->where(function ($query) use ($nextId) {
            if ($nextId != 0) {
                $query->where('id', '<=', $nextId);
            }
        })
            ->where('vendor_id', $this->getUserInfo($request->auth_user_id)->vendor_id)
            ->where('service_category_id', $categoryId)
            ->orderBy('id', 'DESC')->limit($this->perPage + 1)->get();
        $totalCount = $getAll->count();
        if ($totalCount > $this->perPage) {
            $this->nextId = $getAll[$this->perPage]->id;
            unset($getAll[$totalCount - 1]);
        } else {
            $this->nextId = null;
        }

        return ['result' => $getAll, 'nextId' => $this->nextId];
    }

    public function checkAvailableOrderWithAuthId($authId, $orderId)
    {
        $vendorId = $this->getUserInfo($authId)->vendor_id;
        return Order::where('id', $orderId)->where('vendor_id', $vendorId)->first();
    }
    public function checkAvailableOrderVendorWithAuthId($authId, $orderId)
    {
        $vendorId = $this->getUserInfo($authId)->vendor_id;
        return OrderVendor::where('order_id', $orderId)->where('vendor_id', $vendorId)->first();
    }

    public function checkAvailableQuotationWithAuthId($authId, $id)
    {
        $vendorId = $this->getUserInfo($authId)->vendor_id;
        return Quotation::where('id', $id)->where('vendor_id', $vendorId)->first();
    }
}
