<?php

namespace App\Http\Resources\Food;

use App\Http\Resources\BaseResourceCollection;
use Illuminate\Http\Resources\Json\ResourceCollection;

class DateRangeMenuReportCollection extends ResourceCollection
{
    use BaseResourceCollection;

    public function toArray($request)
    {
        return [
            'startDate' => $request->startDate,
            'endDate' => $request->endDate,
            'menu' => [
                'id' => $this->menu->id,
                'name' => $this->menu->name,
                'orderedQtyCount' => $this->menu->orderedQtyCount,
            ],
            'data' => $this->collection->toArray(),
        ];
    }
}
