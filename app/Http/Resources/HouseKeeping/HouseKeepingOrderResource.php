<?php

namespace App\Http\Resources\HouseKeeping;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\TownshipListResource;
use App\Http\Resources\UserResource;
use App\Http\Resources\HouseKeeping\HouseKeepingDetailsResource;
use  App\Http\Resources\HouseKeeping\QuotationListResource;

class HouseKeepingOrderResource extends JsonResource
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
            'desireTimeTo' => $this->desire_time_to,
            'category' => optional($this->subServiceCategory)->name,
            'serviceName' => $this->houseKeepingServiceOrderDetails->serviceType->service_name ?? null,
            'isFreelancer' => (boolean)$this->is_individual ,
            'duration' => optional($this->houseKeepingServiceOrderDetails)->duration,
            'squareFeet' => optional($this->houseKeepingServiceOrderDetails)->square_feet,
            'point' => $this->point,
            'pricePerPoint' => config('point.houseKeepingService.price_per_point'),
            'orderStatus' => $this->order_status,
            'totalPrice' => $this->total_price,//$this->getTotalPrice(),
            'zone' => config('zones.zoneSelections.'.$this->zone_id),
            'township' => new TownshipListResource($this->township),
            'quotations'=> QuotationListResource::collection($this->quotation)

        ];
    }
}
