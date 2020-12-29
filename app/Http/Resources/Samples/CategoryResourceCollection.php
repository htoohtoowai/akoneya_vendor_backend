<?php

namespace App\Http\Resources;

use App\Http\Resources\BaseResourceCollection;

class CategoryResourceCollection extends BaseResourceCollection
{
    public function toArray($request)
    {
        return [
            'categories' => $this->collection,
            'pagination' => $this->pagination
        ];    
    }
    
}
