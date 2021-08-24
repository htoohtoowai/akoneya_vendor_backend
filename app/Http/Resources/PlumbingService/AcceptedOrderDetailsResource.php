<?php 

namespace App\Http\Resources\PlumbingService;

use Illuminate\Http\Resources\Json\JsonResource;

class AcceptedOrderDetailsResource extends JsonResource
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
            'price' => $this->price,
            'serviceTypeId' => $this->serviceType->id,
            'serviceType' => changeLanguage($request, $this->serviceType->service_name, $this->serviceType->mm_service_name, $this->serviceType->zh_service_name),
            'subServiceCategoryId' => $this->subServiceCategory->id,
            'subServiceCategory' => changeLanguage($request, $this->subServiceCategory->name, $this->subServiceCategory->mm_name, $this->subServiceCategory->zh_name),
            'buildingType' => changeLanguage($request, $this->buildingType->name, $this->buildingType->mm_name, $this->buildingType->zh_name),
        ];
    }
}