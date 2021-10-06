<?php

namespace App\Http\Resources\Food;

use Illuminate\Http\Resources\Json\ResourceCollection;

class MonthlyReportResourceCollection extends ResourceCollection
{
    public function __construct($resource, $allOrder = null, $successOrder = null, $cancelOrder = null)
    {
        $this->allOrder = $allOrder;
        $this->successOrder = $successOrder;
        $this->cancelOrder = $cancelOrder;
        parent::__construct($resource);
    }

    public function toArray($request)
    {
        return [
            'allOrder' => $this->allOrder,
            'successOrder' => $this->successOrder,
            'cancelOrder' => $this->cancelOrder,
            'data' => $this->collection,
        ];
    }
}
