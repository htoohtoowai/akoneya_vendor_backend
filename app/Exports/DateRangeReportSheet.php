<?php

namespace App\Exports;

use App\Models\Order;
use Maatwebsite\Excel\Concerns\WithTitle;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithHeadings; 
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;

class DateRangeReportSheet implements WithTitle,FromView,WithHeadings, ShouldAutoSize, WithEvents
{
    public function __construct($allOrder,$successOrder,$cancelOrder,$totalMenuReport,$exportDate)
    {
        $this->allOrder = $allOrder;
        $this->successOrder = $successOrder;
        $this->cancelOrder = $cancelOrder;
        $this->totalMenuReport = $totalMenuReport;
        $this->exportDate = $exportDate;
    }

    public function headings(): array
    {
        return 
        [
            'head1',
            'head2',
            'head3',
            'head4',
            'head5',
            'head6',
            'head7',
            'head8',
        ];
    }
    
    public function registerEvents(): array
    {
        
        $styleArray = [
        'font' => [
        'bold' => true,
        ]
        ];
            
        $styleBorder = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['rgb' => '000000'],
                ],
            ],
        ];
        
        
        return [
            AfterSheet::class    => function(AfterSheet $event) use ($styleArray,$styleBorder)
            {
                $cellRange = 'A1:H1'; // All headers
                //$event->sheet->getDelegate()->getStyle($cellRange)->getFont()->setName('Calibri');
                $event->sheet->getDelegate()->getStyle($cellRange)->getFont()->setSize(14);
                $event->sheet->getStyle($cellRange)->ApplyFromArray($styleArray);
                $event->sheet->getStyle('B2:D2')->ApplyFromArray($styleArray);
                $event->sheet->getStyle('A7:G7')->ApplyFromArray($styleArray);
                // $event->sheet->getStyle('A19:G19')->ApplyFromArray($styleArray);
                // $event->sheet->getStyle('A27:G27')->ApplyFromArray($styleArray);
                // $event->sheet->getStyle('A31:G31')->ApplyFromArray($styleArray);
                // $event->sheet->getStyle('A35:G35')->ApplyFromArray($styleArray);
                // $event->sheet->getStyle('A36:G36')->ApplyFromArray($styleArray);
                // $event->sheet->getStyle('A42:G42')->ApplyFromArray($styleArray);
                // $event->sheet->getStyle('A43:G43')->ApplyFromArray($styleArray);

                // $event->sheet->getStyle($cellRange)->ApplyFromArray($styleBorder);
                $event->sheet->getStyle('A3:D3')->ApplyFromArray($styleBorder);
                $event->sheet->getStyle('A4:D4')->ApplyFromArray($styleBorder);
                $event->sheet->getStyle('A5:D5')->ApplyFromArray($styleBorder);
                // $event->sheet->getStyle('A12:G12')->ApplyFromArray($styleBorder);
                // $event->sheet->getStyle('A19:G19')->ApplyFromArray($styleBorder);
                // $event->sheet->getStyle('A27:G27')->ApplyFromArray($styleBorder);
                // $event->sheet->getStyle('A31:G31')->ApplyFromArray($styleBorder);
                // $event->sheet->getStyle('A35:G35')->ApplyFromArray($styleBorder);
                // $event->sheet->getStyle('A36:G36')->ApplyFromArray($styleBorder);
                // $event->sheet->getStyle('A42:G42')->ApplyFromArray($styleBorder);
                // $event->sheet->getStyle('A43:G43')->ApplyFromArray($styleBorder);
            }
        ];
    }
    

    public function title(): string
    {
        return 'DateRangeReport';
    }

    public function view(): View
    {
        return view('exports.fooddaterangereport', [
            'allOrders' => $this->allOrder,
            'successOrders' => $this->successOrder,
            'cancelOrders' => $this->cancelOrder,
            'totalMenuReportOrders' => $this->totalMenuReport ,
            'exportDate' =>$this->exportDate
        ]);
    }
}
