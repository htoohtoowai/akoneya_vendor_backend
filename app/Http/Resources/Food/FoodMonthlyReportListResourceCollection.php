<?php

namespace App\Http\Resources\Food;

use Illuminate\Http\Resources\Json\ResourceCollection;

class FoodMonthlyReportListResourceCollection extends ResourceCollection
{
    private $pagination;
    private $date;
    private $menu;

    public function __construct($resource, $date = null, $menu = null, $dataWithPaginate = null)
    {
        $this->date = $date;
        $this->menu = $menu;
        $this->dataWithPaginate = $dataWithPaginate;
        $this->pagination = [];

        parent::__construct($resource);
    }

    public function toArray($request)
    {
        return [
            'date' => $this->date,
            'menu' => [
                'id' => $this->menu['id'],
                'name' => $this->menu['name'],
                'orderedQtyCount' => $this->menu['orderedQtyCount'],
            ],
            'data' => $this->collection->toArray(),
            'pagination' => [
                'total' => $this->dataWithPaginate->total(),
                'page' => $this->dataWithPaginate->currentPage(),
                'lastPage' => $this->dataWithPaginate->lastPage(),
                'perPage' => $this->dataWithPaginate->perPage(),
            ],
        ];
    }
}
