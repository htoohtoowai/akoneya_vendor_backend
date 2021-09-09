<?php

namespace App\Http\Resources\AirCon;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\TownshipListResource;
use App\Http\Resources\UserResource;
use App\Http\Resources\AirCon\AirConServiceOrderDetailsResource;
use App\Http\Resources\QuotationResource;

class AirConServiceOrderResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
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
            'priceDiscount' => $this->point * config('point.airconservice.price_per_point'),
            'totalPrice' => $this->getTotalPrice(),//$this->total_price,
            'zone' => trans('zones.zoneSelections.'.$this->zone_id),
            'township' => new TownshipListResource($this->township),
            'details' => AirConServiceOrderDetailsResource::collection($this->airConServiceOrderDetails),
            'quotations'=> QuotationResource::collection($this->quotation)
        ];
    }
}
