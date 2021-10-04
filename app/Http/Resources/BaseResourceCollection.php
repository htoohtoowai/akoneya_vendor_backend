<?php

namespace App\Http\Resources;

trait BaseResourceCollection 
{
    private $pagination;
    private $nextPage;
    private $totalResultCount;

    public function __construct($resource, $nextId, $totalResultCount = 0,$date=null,$menu=null)
    {
        $this->nextId = $nextId;
        $this->totalResultCount = $totalResultCount;
        $this->date = $date;
        $this->menu = $menu;

        $this->pagination = [
            'nextId' => $this->nextId
        ];

        parent::__construct($resource);
    }
}
