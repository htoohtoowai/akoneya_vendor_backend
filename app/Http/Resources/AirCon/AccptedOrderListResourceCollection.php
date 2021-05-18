<?php

namespace App\Http\Resources\AirCon;

use Illuminate\Http\Resources\Json\ResourceCollection;
use App\Http\Resources\BaseResourceCollection;

class AccptedOrderListResourceCollection extends ResourceCollection
{
    /**
     * Transform the resource collection into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    use BaseResourceCollection;

    public function toArray($request)
    {
        return [
            'acceptedOrders' => $this->collection,
            'pagination' => $this->pagination
        ]; 
    }
}
