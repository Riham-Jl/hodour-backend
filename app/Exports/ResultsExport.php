<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStrictNullComparison;


class ResultsExport implements FromCollection, WithHeadings, WithStrictNullComparison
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
        return $this->results->map->only([
            'name',
            'attendance',
            'all_days',
            'percentage'
        ]);
    }

    public function headings(): array
    {
        return $this->language === 'en'
            ? ["Name", "Attendance Days", "Total Working Days", "Percentage"]
            : ["الاسم", "عدد أيام الحضور", "عدد أيام الدوام الكلية", "النسبة المئوية"];
    }
}
