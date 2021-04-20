<?php
namespace App\Repositories\VendorServices;
use App\Repositories\BaseRepository;
use App\Models\Service\ServiceCategory;
use App\Models\Service\ServicePrice;
use App\Exceptions\NotFoundException;

class PriceRepository extends BaseRepository
{
    public function __construct(ServicePrice $srvPriceModel)
    {
        $this->srvPriceModel = $srvPriceModel;
    }

    public function createPrice($request, $vendorId)
    {
        $price = $this->srvPriceModel->create([
            'service_category_id' => $request->serviceCategoryId,
            'service_type_id' =>  $request->serviceTypeId,
            'vendor_id' => $vendorId,
            'price' => $request->price,
        ]);
        
        return $price;
    }

    public function update($priceId,$request)
    {
        $servicePrice = $this->getBypriceIdAndAuthId($priceId, $request->auth_user_id);

        if (!$servicePrice) {
            throw new NotFoundException(trans('message.notFoundMsg'));
        }

        $realEstatePost->update([
            'service_category_id' => $request->serviceCategoryId,
            'service_type_id' =>  $request->serviceTypeId,
            'price' => $request->price,
        ]);
            
        return $this->getBypriceIdAndAuthId($priceId, $request->auth_user_id);
 
    }

    public function deletePrice($priceId, $request)
    {
        $servicePrice = $this->getBypriceIdAndAuthId($priceId, $request->auth_user_id);

        if (!$servicePrice) {
            throw new NotFoundException(trans('message.notFoundMsg'));
        }
        $servicePrice->delete();
    }

}