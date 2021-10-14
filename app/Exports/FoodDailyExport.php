<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use App\Exports\Sheets\OrderPerMonthSheet;

class FoodDailyExport implements WithMultipleSheets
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
            'Daily Report' => new DailyReportSheet($this->allOrder,$this->successOrder,$this->cancelOrder,$this->totalMenuReport,$this->exportDate),
            'DailyRDetail' => new DailyReportDetailSheet($this->getAll),
        ];
    }
}