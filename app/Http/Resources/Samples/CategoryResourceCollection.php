<?php

namespace App\Http\Resources\Samples;

use Illuminate\Http\Resources\Json\ResourceCollection;
use App\Http\Resources\BaseResourceCollection;

class CategoryResourceCollection extends ResourceCollection
{
    use BaseResourceCollection;
    public function toArray($request)
    {
        return [
            'categories' => $this->collection,
            'pagination' => $this->pagination
        ];    
    }
    
}
