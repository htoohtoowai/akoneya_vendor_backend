<?php

namespace App\Http\Resources\Food;

use Illuminate\Http\Resources\Json\ResourceCollection;
use App\Http\Resources\BaseResourceCollection;

class FoodDailyReportListResourceCollection extends ResourceCollection
{
    use BaseResourceCollection;
    public function toArray($request)
    {
        return [
            'date' => $this->date,
            'menu' => [
                'id' => $this->menu->id,
                'name' =>  $this->menu->name,
                'orderedQtyCount' => $this->collection->sum('qty')
            ],
            'data' => $this->collection->toArray(),
            // 'pagination' => $this->pagination,
        ];
    }
}
