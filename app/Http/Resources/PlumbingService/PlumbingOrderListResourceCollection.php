<?php

namespace App\Http\Resources\PlumbingService;

use App\Http\Resources\BaseResourceCollection;
use Illuminate\Http\Resources\Json\ResourceCollection;

class PlumbingOrderListResourceCollection extends ResourceCollection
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
