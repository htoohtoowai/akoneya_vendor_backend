<?php

namespace App\Http\Resources\Aircon;

use Illuminate\Http\Resources\Json\JsonResource;

class SurveyInformationListResource extends JsonResource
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
            'surveyId' => $this->id,
            'orderId' => $this->order->id,
            'orderNumber' => $this->order->order_code,
            'orderDate' => date("Y-m-d", strtotime($this->order->desire_date)),
            'numberOfQuotations' => $this->numberOfQuotations,
        ];
    }
}
