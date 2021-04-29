<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Utilities\HttpResponseUtility;
use App\Http\Resources\ZoneListResource;


class ZoneController extends Controller
{
    public function __construct(HttpResponseUtility $httpResponseUtility)
    {
        $this->zones = config('zones.zoneSelections');
        $this->httpResponseUtility = $httpResponseUtility;

    }

    public function getZoneList()
    {
    	$data = ZoneListResource::collection($this->zones)->sortBy('name')->values();
        
		return  $this->httpResponseUtility->successResponse($data);
    }
}
