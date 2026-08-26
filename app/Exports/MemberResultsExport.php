<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStrictNullComparison;

class MemberResultsExport implements FromCollection, WithHeadings, WithStrictNullComparison
{
    protected $results;
    protected $language;

    public function __construct($results, $language = 'ar')
    {
        $this->results = $results;
        $this->language = $language;
    }

    public function collection()
    {
        return $this->results;
    }

    public function headings(): array
    {
        return $this->language === 'en'
            ? ["Date", "Attendance", "Note"]
            : ["التاريخ", "الحضور", "الملاحظة"];
    }
}
