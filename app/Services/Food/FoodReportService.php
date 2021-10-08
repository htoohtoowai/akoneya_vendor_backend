<?php

namespace App\Services\Food;

use App\Exceptions\BadRequestException;
use App\Repositories\Food\FoodReportRepository;
use Carbon\Carbon;

class FoodReportService
{
    public function __construct(FoodReportRepository $foodReportRepo)
    {
        $this->foodReportRepo = $foodReportRepo;
    }

    public function getReportByDateRange($request, $filter)
    {
        $startDate = Carbon::createFromFormat('Y-m-d', $request->startDate);
        $endDate = Carbon::createFromFormat('Y-m-d', $request->endDate);
        $this->dateValidation($startDate, $endDate);

        return $this->foodReportRepo->getReportByDateRange($request, $startDate, $endDate, $filter);
    }

    public function dateValidation($startDate, $endDate)
    {
        if ($startDate->format('Y-m-d') == $endDate->format('Y-m-d')) {
            throw new BadRequestException(trans('message.dateInvalid'));
        }
        $diff_in_months = $endDate->diffInMonths($startDate);

        if ($diff_in_months > config('enums.foodShop.reportMonthLimit')) {
            throw new BadRequestException(trans('message.overMonth'));
        }
    }
}
