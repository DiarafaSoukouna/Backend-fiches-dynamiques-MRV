<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class TotalDataExport implements FromCollection, WithHeadings, WithStyles
{
    protected $data;
    protected $headings;

    public function __construct(array $data)
    {
        $this->data = collect($data);
        $this->headings = $this->data->isNotEmpty() ? array_keys($this->data->first()) : [];
    }

    public function collection()
    {
        return $this->data;
    }

    public function headings(): array
    {
        return $this->headings;
    }

    public function styles(Worksheet $sheet)
    {
        $blueColumns = ['id', 'date_insertion', 'login', 'lt', 'lg', 'stat'];
        $styles = [];

        foreach ($this->headings as $index => $heading) {
        
            $columnLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($index + 1);
            $cell = $columnLetter . '1';

            if (in_array($heading, $blueColumns)) {
                $styles[$cell] = [
                    'fill' => [
                        'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                        'startColor' => ['rgb' => 'ADD8E6'], // Bleu clair (Light Blue)
                    ],
                    'font' => ['bold' => true],
                ];
            } else {
                $styles[$cell] = [
                    'font' => ['bold' => true],
                ];
            }
        }

        return $styles;
    }
}