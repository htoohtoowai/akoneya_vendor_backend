<?php

namespace App\Http\Resources\Samples;

use Illuminate\Http\Resources\Json\JsonResource;

class CategoryResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'name' => $this->category_name,
        ];
    }

    public static function collection($resource){
        return new CategoryResourceCollection($resource);
    }
}
