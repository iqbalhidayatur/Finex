<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class TransactionsExport implements FromCollection, WithHeadings, WithMapping
{
    protected Collection $transactions;

    public function __construct(Collection $transactions)
    {
        $this->transactions = $transactions;
    }

    public function collection(): Collection
    {
        return $this->transactions;
    }

    public function headings(): array
    {
        return [
            'ID',
            'Wallet ID',
            'Date',
            'Description',
            'Category',
            'Type',
            'Amount (Rp)',
        ];
    }

    public function map($transaction): array
    {
        return [
            $transaction['id'],
            $transaction['wallet_id'],
            $transaction['date'],
            $transaction['description'],
            $transaction['category'],
            ucfirst($transaction['type']),
            $transaction['amount'],
        ];
    }
}
