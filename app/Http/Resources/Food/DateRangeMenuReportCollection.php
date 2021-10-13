<?php

namespace App\Http\Resources\Food;

use Illuminate\Http\Resources\Json\ResourceCollection;

class DateRangeMenuReportCollection extends ResourceCollection
{
    private $pagination;
    private $date;
    private $menu;

    public function __construct($resource, $menu = null)
    {
        $this->menu = $menu;

        $this->pagination = [];

        parent::__construct($resource);
    }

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
            'pagination' => [
                'total' => $this->resource->total(),
                'page' => $this->resource->currentPage(),
                'lastPage' => $this->resource->lastPage(),
                'perPage' => $this->resource->perPage(),
            ],
        ];
    }
}
