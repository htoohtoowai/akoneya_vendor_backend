<?php

namespace App\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class VendorProfileResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        $foodShop = $this->vendor->foodShop;
        $openDays = json_decode($foodShop->available_day);
        $closeDays = [];
        if($openDays){
            $dates = ["Mon","Tue","Wed","Thu","Fri","Sat","Sun"];
            foreach($dates as $key => $val){
                if(in_array($val,$openDays)) unset($dates[$key]);
            }
            $closeDays = $dates;
        }
        $today = Carbon::now()->format('Y-m-d');
        $open = true;
        if($foodShop->close_today_date == $today || $foodShop->status == 2){
            $open = false;
        }

        if($foodShop->close_end_date && $foodShop->close_start_date){
            $closeStartDate = str_replace('-', '', $foodShop->close_start_date);
            $closeEndDate = str_replace('-', '', $foodShop->close_end_date);
            if(date('Ymd') >= $closeStartDate && date('Ymd') <= $closeEndDate){
                $open = false;
            }
        }

        return [
            'vendorUserInfo' => [
                'id' => $this->id,
                'name'=> $this->name,
                'email'=> $this->email ?? null,
                'phone'=> $this->phone ?? null,
            ],
            'vendorInfo' => [
                'id' => $this->vendor->id,
                'remainingPoint'=> "1000",
                'name'=> $this->vendor->name,
                'email'=> $this->vendor->email ?? null,
                'phone'=> $this->vendor->phone ?? null,
                'address'=> $this->vendor->address ?? null,
            ],
            'foodShop' => [
                'timeSetup' => [
                    'isOpenNow' => $open,
                    'availableFrom' => $foodShop->available_from,
                    'availableTo'   => $foodShop->available_to,
                    'closeDays'  => $closeDays,
                    'closeToday'   => $foodShop->close_today_date == $today ? true:false,
                    'temporaryClose' => $foodShop->status == 2 ? true:false,
                    'closeStartDate' => $foodShop->close_start_date,
                    'closeEndDate'   => $foodShop->close_end_date
                ]
            ]
           
        ];
    }
}
