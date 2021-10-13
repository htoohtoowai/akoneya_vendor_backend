<?php

namespace App\Models;

use App\Models\Aircon\AirconOrderDetail;
use App\Models\Aircon\SurveyInformation;
use App\Models\Foods\FoodOrderDetail;
use App\Models\HousekeepingService\HousekeepingServiceOrderDetail;
use App\Models\ElectricalService\ElectricalServiceOrderDetails;
use App\Models\PlumbingService\PlumbingServiceOrderDetails;
use App\Models\PlumbingService\SurveyInformation as PlumbingServiceSurveyInformation;
use App\Models\HousekeepingService\SurveyInformation as HousekeepingServiceSurveyInformation;
use App\Models\Service\ServicePrice;
use App\Models\Service\SubServiceCategory;
use App\Models\Vouchers\VoucherMaster;
use Illuminate\Database\Eloquent\Model;
use App\Models\ElectricalService\ElectricalServiceSurveyInformation;
use App\Models\Rating;
use App\Models\Quotation;
use App\PersonalInformation;

class Order extends Model
{
    protected $table = 'orders';

    protected $guarded = [];

    public function township()
    {
        return $this->belongsTo(Township::class, 'township_id', 'id');
    }

    public function airConServiceOrderDetails()
    {
        return $this->hasMany(AirconOrderDetail::class, 'order_id');
    }

    public function vendorInfomation()
    {
        return $this->belongsTo(VendorInformation::class, 'vendor_id', 'id');
    }

    public function scopeFilter($query, $filters)
    {
        $filters->apply($query);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id', 'id');
    }
    
    public function personalInfo()
    {
        return $this->belongsTo(PersonalInformation::class, 'customer_id', 'client_user_id');
    }

    public function orderConfirmationInfo()
    {
        return $this->belongsTo(Transaction::class, 'id', 'reference_id');
    }

    public function houseKeepingServiceOrderDetails()
    {
        return $this->hasOne(HousekeepingServiceOrderDetail::class, 'order_id');
    }

    public function transaction()
    {
        return $this->hasOne(Transaction::class, 'reference_id', 'id');
    }

    public function orderComments()
    {
        return $this->hasMany(OrderComment::class, 'order_id');
    }

    public function subServiceCategory()
    {
        return $this->belongsTo(SubServiceCategory::class, 'sub_service_category_id', 'id');
    }

    public function getServicePrice($serviceCategoryId, $serviceTypeId, $vendorId)
    {
        return ServicePrice::where('service_category_id', $serviceCategoryId)->where('service_type_id', $serviceTypeId)->where('vendor_id', $vendorId)->pluck('price')->first();
    }

    public function voucherMasters()
    {
        return $this->hasMany(VoucherMaster::class, 'order_id')->where('voucher_type', config('enums.voucherType.orderInvoice'));
    }

    public function lastVoucher()
    {
        return $this->hasMany(VoucherMaster::class, 'order_id')->where('voucher_type', config('enums.voucherType.orderInvoice'));
    }

    public function getTotalPrice()
    {
        return $this->lastVoucher() ? $this->lastVoucher()->net_amount : $this->total_price;
    }

    public function customerAddress()
    {
        return $this->belongsTo(Address::class, 'address_id', 'id');
    }

    public function foodOrderDetails()
    {
        return $this->hasMany(FoodOrderDetail::class, 'order_id');
    }

    public function electricalServiceOrderDetails()
    {
        return $this->hasMany(ElectricalServiceOrderDetails::class, 'order_id');
    }
    
    public function plumbingServiceOrderDetails()
    {
        return $this->hasMany(PlumbingServiceOrderDetails::class, 'order_id');
    }

    public function orderReview()
    {
        return $this->hasOne(Rating::class);
    }

    public function quotation()
    {
        return $this->hasMany(Quotation::class, 'order_id')->where('status', '<>', config('enums.quotation.rejectCustomer'))->where('status', '<>', config('enums.quotation.acceptCustomer'));
    }

    public function surveys()
    {
        return $this->hasMany(SurveyInformation::class, 'order_id');
    }

    public function plumbingSurveys()
    {
        return $this->hasMany(PlumbingServiceSurveyInformation::class, 'order_id');
    }
    public function electricalServiceSurveys()
    {
        return $this->hasMany(ElectricalServiceSurveyInformation::class, 'order_id');
    }
  
    public function hkSurveys()
    {
        return $this->hasMany(HousekeepingServiceSurveyInformation::class, 'order_id');
    }
}
