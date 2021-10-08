<?php

namespace App\Http\Resources\Food;

use App\Http\Resources\BaseResourceCollection;
use Illuminate\Http\Resources\Json\ResourceCollection;

class DateRangeWithMenuResourceCollection extends ResourceCollection
{
    use BaseResourceCollection;

    public function toArray($request)
    {
        return [
            'startDate' => $request->startDate,
            'endDate' => $request->endDate,
            'data' => $this->collection->toArray(),
        ];
    }
}
