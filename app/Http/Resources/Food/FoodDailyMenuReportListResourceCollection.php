<?php

namespace App\Http\Resources\Food;

use App\Http\Resources\BaseResourceCollection;
use Illuminate\Http\Resources\Json\ResourceCollection;

class FoodDailyMenuReportListResourceCollection extends ResourceCollection
{
    use BaseResourceCollection;

    public function toArray($request)
    {
        return [
            'date' => $this->date,
            'data' => $this->collection->toArray(),
        ];
    }
}
