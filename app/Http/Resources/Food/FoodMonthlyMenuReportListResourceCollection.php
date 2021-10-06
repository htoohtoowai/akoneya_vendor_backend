<?php

namespace App\Http\Resources\Food;

use Illuminate\Http\Resources\Json\ResourceCollection;
use App\Http\Resources\BaseResourceCollection;

class FoodMonthlyMenuReportListResourceCollection extends ResourceCollection
{
    use BaseResourceCollection;
    public function toArray($request)
    {
        
        return [
            'date' => $this->date,
            'data' => $this->collection->toArray(),
            // 'pagination' => $this->pagination,
        ];
    }
}
