<?php

namespace App\Http\Controllers\API\AirCon;

use App\Http\Controllers\Controller;
use App\Services\AirCon\QuotationService;
use Illuminate\Http\Request;

class QuotationController extends Controller
{
    public function __construct(QuotationService $quotationService)
    {
        $this->quotationService = $quotationService;
    }

    public function create(Request $request)
    {
        $this->quotationService->create($request);
    }
}
