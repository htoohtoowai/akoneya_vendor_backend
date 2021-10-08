<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use App\Exports\Sheets\OrderPerMonthSheet;

class FoodDailyExport implements WithMultipleSheets
{
    use Exportable;

    // protected $year;
    
    public function __construct($getAll,$allOrder,$successOrder,$cancelOrder,$totalMenuReport)
    {
        $this->getAll = $getAll;
        $this->allOrder = $allOrder;
        $this->successOrder = $successOrder;
        $this->cancelOrder = $cancelOrder;
        $this->totalMenuReport = $totalMenuReport;
    }

    public function sheets(): array
    {
        return [
            'Daily Report' => new DailyReportSheet($this->allOrder,$this->successOrder,$this->cancelOrder,$this->totalMenuReport),
            'DailyRDetail' => new DailyReportDetailSheet($this->getAll),
        ];
    }
}