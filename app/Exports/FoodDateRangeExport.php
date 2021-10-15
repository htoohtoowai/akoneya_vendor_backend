<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use App\Exports\Sheets\OrderPerMonthSheet;

class FoodDateRangeExport implements WithMultipleSheets
{
    use Exportable;

    // protected $year;
    
    public function __construct($getAll,$allOrder,$successOrder,$cancelOrder,$totalMenuReport,$exportDate)
    {
        $this->getAll = $getAll;
        $this->allOrder = $allOrder;
        $this->successOrder = $successOrder;
        $this->cancelOrder = $cancelOrder;
        $this->totalMenuReport = $totalMenuReport;
        $this->exportDate = $exportDate;
    }

    public function sheets(): array
    {
        return [
            'DateRange Report' => new DateRangeReportSheet($this->allOrder,$this->successOrder,$this->cancelOrder,$this->totalMenuReport,$this->exportDate),
            'DateRangeRDetail' => new DateRangeReportDetailSheet($this->getAll),
        ];
    }
}