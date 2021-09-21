<?php

namespace App\Http\Resources\HouseKeeping;

use App\Http\Resources\TownshipListResource;
use App\Http\Resources\Voucher\VoucherMasterResouce;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\QuotationResource;

class AcceptedOrderResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     *
     * @return array
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'orderCode' => $this->order_code,
            'customerName' => ($this->survey_status!==config('enums.survey.survey')&& $this->survey_status !==config('enums.survey.pending'))?optional($this->customer->personalInfo)->name:null,
            'desireDate' => $this->desire_date,
            'desireTime' => $this->desire_time,
            'desireTimeTo' => $this->desire_time_to,
            'phone' => $this->phone,
            'address' => $this->address,
            'category' => optional($this->subServiceCategory)->name,
            'serviceTypeId' => $this->houseKeepingServiceOrderDetails->serviceType->id,
            'serviceName' => $this->houseKeepingServiceOrderDetails->serviceType->service_name,
            'duration' => (bool) $this->is_individual ? optional($this->houseKeepingServiceOrderDetails)->duration : null,
            'squareFeet' => (bool) $this->is_individual ? null : optional($this->houseKeepingServiceOrderDetails)->square_feet,
            'eta' => optional($this->transaction)->eta,
            'point' => $this->point,
            'pricePerPoint' => config('point.houseKeepingService.price_per_point'),
            'orderStatus' => $this->order_status,
            'lat' => $this->address_latitude,
            'long' => $this->address_longitude,
            'totalPrice' => $this->getTotalPrice(), //$this->total_price,
            'zone' => trans('zones.zoneSelections.'.$this->zone_id),
            'township' => new TownshipListResource($this->township),
            'vouchers' => VoucherMasterResouce::collection($this->voucherMasters),
            'quotations'=> QuotationResource::collection($this->quotation)

        ];
    }
}
