<?php

namespace App\Http\Resources\AirCon;

use App\Http\Resources\Voucher\VoucherMasterResouce;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\QuotationResource;

class AcceptedOrderDetailResource extends JsonResource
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
            'customer' => [
                'id' => $this->customer->id,
                'name' => optional($this->customer->personalInfo)->name,
                'phone' => $this->phone ?? '',
                'address' => $this->address ?? '',
            ],
            'zone' => [
                'id' => $this->zone_id,
                'name' => trans('zones.zoneSelections.'.$this->zone_id.'.name'),
            ],
            'township' => [
                    'id' => $this->township_id,
                    'name' => changeLanguage($request, $this->township->township_name, $this->township->township_name_mm, $this->township->township_name_zh),
            ],
            'details' => AcceptedOrderServiceDetailResource::collection($this->airConServiceOrderDetails),
            'point' => $this->point,
            'pricePerPoint' => config('point.airconservice.price_per_point'),
            'desireDate' => $this->desire_date,
            'desireTime' => $this->desire_time,
            'priceDiscount' => $this->point * config('point.airconservice.price_per_point'),
            'totalPrice' => $this->getTotalPrice(), //$this->total_price,
            'orderCode' => $this->order_code,
            'orderStatus' => $this->order_status,
            'lat' => $this->address_latitude,
            'long' => $this->address_longitude,
            'orderConfirmationInfo' => [
                'arrivalTime' => $this->orderConfirmationInfo->eta ?? null,
                'manPower' => $this->orderConfirmationInfo->man_power ?? null,
                'vehicle' => $this->orderConfirmationInfo->vehicle ?? null,
                'estDuration' => $this->orderConfirmationInfo->desire_time ?? null,
            ],
            'vouchers' => VoucherMasterResouce::collection($this->voucherMasters),
            'quotations'=> QuotationResource::collection($this->quotation)

        ];
    }
}
