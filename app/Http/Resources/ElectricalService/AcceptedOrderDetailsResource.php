<?php 

namespace App\Http\Resources\ElectricalService;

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
        // dd($this);
        return [
            'id' => $this->id,
            'note' => $this->note,
            'quantity' => $this->quantity,
            'price' => $this->price,
            'serviceType' => changeLanguage($request, $this->subServiceCategory->name, $this->subServiceCategory->mm_name, $this->subServiceCategory->zh_name),
            'categoryType' => changeLanguage($request, $this->electricServiceCategory->name ?? null, $this->electricServiceCategory->mm_name ?? null, $this->electricServiceCategory->zh_name ?? null),
            'itemType'=> changeLanguage($request, $this->serviceType->service_name, $this->serviceType->mm_service_name, $this->serviceType->zh_service_name),
            'buildingType' => changeLanguage($request, $this->buildingType->name, $this->buildingType->mm_name, $this->buildingType->zh_name),
        ];
    }
}