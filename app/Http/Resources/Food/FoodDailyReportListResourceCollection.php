<?php

namespace App\Http\Resources\Food;

use App\Http\Resources\BaseResourceCollection;
use Illuminate\Http\Resources\Json\ResourceCollection;

class FoodDailyReportListResourceCollection extends ResourceCollection
{
    use BaseResourceCollection;

    public function toArray($request)
    {
        return [
            'date' => $this->date,
            'menu' => [
                'id' => $this->menu->id,
                'name' => $this->menu->name,
                'orderedQtyCount' => $this->menu->orderedQtyCount,
            ],
            'data' => $this->collection->toArray(),
        ];
    }
}
