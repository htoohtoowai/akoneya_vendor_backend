<?php 

namespace App\Http\Resources\ElectricalService;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\ElectricalService\SubServiceCategoryListResource;

class ElectricalAcceptedOrderDetailsResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     *
     * @return array
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'note' => $this->note,
            'quantity' => $this->quantity,
            'price' => $this->price,
            'serviceType' => new SubServiceCategoryListResource($this->subServiceCategory),
            'itemType' => new ItemTypeResource($this->serviceType),
            'categoryType' => changeLanguage($request, $this->electricServiceCategory->name ?? null, $this->electricServiceCategory->mm_name ?? null, $this->electricServiceCategory->zh_name ?? null),
            'buildingType' => changeLanguage($request, $this->buildingType->name, $this->buildingType->mm_name, $this->buildingType->zh_name),
        ];
    }
}