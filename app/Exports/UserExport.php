<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStrictNullComparison;

class UserExport implements FromCollection, WithHeadings, WithStrictNullComparison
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
            ? [
                "ID",
                "Name",
                "Email",
                "Type",
                "Allowed Courses Count",
                "Allowed Members Count",
                "Courses Count"
            ]
            : [
                "المعرّف",
                "الاسم",
                "البريد الإلكتروني",
                "النوع",
                "عدد الدورات المسموح",
                "عدد الأعضاء المسموح",
                "عدد الدورات"
            ];
    }
}