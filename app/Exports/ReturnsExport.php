<?php

namespace App\Exports;

use App\Models\Loan;
use App\Enums\LoanStatus;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ReturnsExport implements FromQuery, WithHeadings, WithMapping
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
        $query = Loan::query()->where('status', \App\Enums\LoanStatus::Returned)->with(['user', 'book']);
        
        if ($this->startDate) {
            $query->whereDate('returned_at', '>=', $this->startDate);
        }
        if ($this->endDate) {
            $query->whereDate('returned_at', '<=', $this->endDate);
        }
        
        return $query->orderBy('returned_at', 'desc');
    }

    public function headings(): array
    {
        return ['Tgl Kembali', 'Tgl Jatuh Tempo', 'Nama Siswa', 'Buku'];
    }

    public function map($loan): array
    {
        return [
            $loan->returned_at ? \Carbon\Carbon::parse($loan->returned_at)->format('d-m-Y') : '-',
            $loan->due_date ? \Carbon\Carbon::parse($loan->due_date)->format('d-m-Y') : '-',
            $loan->user->name ?? '-',
            $loan->book->title ?? '-',
        ];
    }
}
