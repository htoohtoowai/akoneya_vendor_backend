<?php

namespace App\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class VendorProfileResource extends JsonResource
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
        $foodShop = $this->vendor->foodShop;
        $openDays = json_decode($foodShop->available_day);
        $closeDays = [];
        if ($openDays) {
            $dates = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];
            foreach ($dates as $key => $val) {
                if (in_array($val, $openDays)) {
                    unset($dates[$key]);
                }
            }
            $closeDays = $dates;
            foreach ($closeDays as $key => $closeDay) {
                if ($closeDay == 'Thu') {
                    $closeDays[$key] = $closeDay.'rsday';
                } elseif ($closeDay == 'Sat') {
                    $closeDays[$key] = $closeDay.'urday';
                } elseif ($closeDay == 'Wed') {
                    $closeDays[$key] = $closeDay.'nesday';
                } elseif ($closeDay == 'Tue') {
                    $closeDays[$key] = $closeDay.'sday';
                } else {
                    $closeDays[$key] = $closeDay.'day';
                }
            }
        }
        $today = Carbon::now()->format('Y-m-d');
        $open = true;
        if ($foodShop->close_today_date == $today || $foodShop->status == config('enums.foodShop.openCloseStatus.temporaryClose')) {
            $open = false;
        }

        if ($foodShop->close_end_date && $foodShop->close_start_date) {
            $closeStartDate = str_replace('-', '', $foodShop->close_start_date);
            $closeEndDate = str_replace('-', '', $foodShop->close_end_date);
            if (date('Ymd') >= $closeStartDate && date('Ymd') <= $closeEndDate) {
                $open = false;
            }
        }

        return [
            'vendorUserInfo' => [
                'id' => $this->id,
                'name' => $this->name,
                'email' => $this->email ?? null,
                'phone' => $this->phone ?? null,
            ],
            'vendorInfo' => [
                'id' => $this->vendor->id,
                'remainingPoint' => '1000',
                'name' => $this->vendor->name,
                'email' => $this->vendor->email ?? null,
                'phone' => $this->vendor->phone ?? null,
                'address' => $this->vendor->address ?? null,
            ],
            'foodShop' => [
                'timeSetup' => [
                    'isOpenNow' => $open,
                    'availableFrom' => $foodShop->available_from,
                    'availableTo' => $foodShop->available_to,
                    'closeDays' => $closeDays,
                    'closeToday' => $foodShop->close_today_date == $today ? true : false,
                    'temporaryClose' => $foodShop->status == config('enums.foodShop.openCloseStatus.temporaryClose') ? true : false,
                    'closeStartDate' => $foodShop->close_start_date,
                    'closeEndDate' => $foodShop->close_end_date,
                ],
            ],
        ];
    }
}
