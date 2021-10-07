<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use App\Exports\Sheets\OrderPerMonthSheet;

class FoodDailyExport implements WithMultipleSheets
{
    use Exportable;

    // protected $year;
    
    public function __construct($getAll)
    {
        $this->getAll = $getAll;
    }

    /**
     * @return array
     */
    // public function sheets(): array
    // {
    //     $sheets = [];

    //     for ($month = 1; $month <= 12; $month++) {
    //         $sheets[] = new OrderPerMonthSheet($this->year, $month);
    //     }

    //     return $sheets;
    // }

    public function sheets(): array
    {
        return [
            'Daily Report' => new DailyReportSheet(),
            'DailyRDetail' => new DailyReportDetailSheet($this->getAll),
        ];
    }
}