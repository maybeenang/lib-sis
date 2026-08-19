<?php

namespace App\Exports;

use App\Models\Loan;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class LoansExport implements FromQuery, WithHeadings, WithMapping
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
        $query = Loan::query()->with(['user', 'book']);
        
        if ($this->startDate) {
            $query->whereDate('loan_date', '>=', $this->startDate);
        }
        if ($this->endDate) {
            $query->whereDate('loan_date', '<=', $this->endDate);
        }
        
        return $query->orderBy('loan_date', 'desc');
    }

    public function headings(): array
    {
        return ['Tgl Pinjam', 'Tgl Jatuh Tempo', 'Nama Siswa', 'Buku', 'Status'];
    }

    public function map($loan): array
    {
        return [
            $loan->loan_date ? (\Carbon\Carbon::parse($loan->loan_date)->format('d-m-Y')) : '-',
            $loan->due_date ? (\Carbon\Carbon::parse($loan->due_date)->format('d-m-Y')) : '-',
            $loan->user->name ?? '-',
            $loan->book->title ?? '-',
            $loan->status->label() ?? $loan->status,
        ];
    }
}
