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
        $query = Loan::query()->where('status', LoanStatus::Returned)->with(['user', 'book']);
        
        if ($this->startDate) {
            $query->whereDate('return_date', '>=', $this->startDate);
        }
        if ($this->endDate) {
            $query->whereDate('return_date', '<=', $this->endDate);
        }
        
        return $query->orderBy('return_date', 'desc');
    }

    public function headings(): array
    {
        return ['Tgl Kembali', 'Tgl Jatuh Tempo', 'Nama Siswa', 'Buku'];
    }

    public function map($loan): array
    {
        return [
            $loan->return_date ? \Carbon\Carbon::parse($loan->return_date)->format('d-m-Y') : '-',
            $loan->due_date ? \Carbon\Carbon::parse($loan->due_date)->format('d-m-Y') : '-',
            $loan->user->name ?? '-',
            $loan->book->title ?? '-',
        ];
    }
}
