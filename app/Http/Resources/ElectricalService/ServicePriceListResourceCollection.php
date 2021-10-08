<?php

namespace App\Http\Resources\ElectricalService;

use Illuminate\Http\Resources\Json\ResourceCollection;
use App\Http\Resources\BaseResourceCollection;

class ServicePriceListResourceCollection extends ResourceCollection
{
    use BaseResourceCollection;

    public function toArray($request)
    {
        return [
            'data' => $this->collection,
            'pagination' => $this->pagination
        ];

    }
}
