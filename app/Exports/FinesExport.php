<?php

namespace App\Exports;

use App\Models\Fine;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class FinesExport implements FromQuery, WithHeadings, WithMapping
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
        $query = Fine::query()->with(['loan.user', 'loan.book']);
        
        if ($this->startDate) {
            $query->whereDate('created_at', '>=', $this->startDate);
        }
        if ($this->endDate) {
            $query->whereDate('created_at', '<=', $this->endDate);
        }
        
        return $query->orderBy('created_at', 'desc');
    }

    public function headings(): array
    {
        return ['Tgl Denda', 'Nama Siswa', 'Buku', 'Jumlah Denda', 'Status'];
    }

    public function map($fine): array
    {
        return [
            $fine->created_at ? \Carbon\Carbon::parse($fine->created_at)->format('d-m-Y') : '-',
            $fine->loan->user->name ?? '-',
            $fine->loan->book->title ?? '-',
            $fine->amount,
            $fine->status->label() ?? $fine->status,
        ];
    }
}
