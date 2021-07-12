<?php

namespace App\Http\Resources\ElectricalService;

use Illuminate\Http\Resources\Json\ResourceCollection;
use App\Http\Resources\BaseResourceCollection;

class OrderListResourceCollection extends ResourceCollection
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
            'orders' => $this->collection,
            'pagination' => $this->pagination
        ]; 
    }
}
