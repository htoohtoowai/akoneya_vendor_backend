<?php

namespace App\Http\Resources\Food;

use Illuminate\Http\Resources\Json\ResourceCollection;

class FoodMonthlyReportOrderListResourceCollection extends ResourceCollection
{
    /**
     * Transform the resource collection into an array.
     *
     * @param \Illuminate\Http\Request $request
     *
     * @return array
     */
    public function toArray($request)
    {
        return [
            'data' => $this->collection->toArray(),
            'pagination' => [
                'total' => $this->resource->total(),
                'page' => $this->resource->currentPage(),
                'lastPage' => $this->resource->lastPage(),
                'perPage' => $this->resource->perPage(),
            ],
        ];
    }
}
