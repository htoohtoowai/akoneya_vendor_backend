<?php

namespace App\Http\Resources\Food;

use Illuminate\Http\Resources\Json\ResourceCollection;
use App\Http\Resources\BaseResourceCollection;

class FoodDailyMenuReportListResourceCollection extends ResourceCollection
{
    use BaseResourceCollection;
    public function toArray($request)
    {
        
        return [
            'data' => $this->collection,
            'pagination' => $this->pagination,
        ];
    }
}
