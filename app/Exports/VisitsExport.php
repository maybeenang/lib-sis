<?php

namespace App\Exports;

use App\Models\LibraryVisit;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class VisitsExport implements FromQuery, WithHeadings, WithMapping
{
    protected $startDate;
    protected $endDate;

    public function __construct($startDate = null, $endDate = null)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
    }

    public function query()
    {
        $query = LibraryVisit::query()->with('user');
        
        if ($this->startDate) {
            $query->whereDate('visited_at', '>=', $this->startDate);
        }
        if ($this->endDate) {
            $query->whereDate('visited_at', '<=', $this->endDate);
        }
        
        return $query->orderBy('visited_at', 'desc');
    }

    public function headings(): array
    {
        return ['Tanggal Kunjungan', 'Nama Siswa', 'NIS', 'Kelas', 'Tujuan'];
    }

    public function map($visit): array
    {
        return [
            $visit->visited_at ? \Carbon\Carbon::parse($visit->visited_at)->format('d-m-Y H:i') : '-',
            $visit->user->name ?? '-',
            $visit->user->nis ?? '-',
            $visit->user->full_class ?? '-',
            $visit->purpose,
        ];
    }
}
