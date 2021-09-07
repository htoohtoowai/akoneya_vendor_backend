<?php

namespace App\Services\AirCon;

use App\Repositories\Aircon\QuotationRepository;

use App\Exceptions\NotFoundException;

class QuotationService
{
    public function __construct(QuotationRepository $quotationRepository)
    {
        $this->quotationRepository = $quotationRepository;
    }

    public function create($request)
    {
        if (!$this->checkOrderIsAvailable($request)) {
            throw new NotFoundException(trans('message.notFoundMsg'));
        }

        if (!$this->canCreateQuotation($request)) {
            throw new NotFoundException(trans('message.notFoundMsg'));
        }

        $this->quotationRepository->createQuotation($request);
    }

    private function checkOrderIsAvailable($request)
    {
        return $this->quotationRepository->checkOrderIsAvailable($request->id);
    }

    private function canCreateQuotation($request)
    {
        return $this->quotationRepository->quotationCanCreate($request->id);
    }
}
