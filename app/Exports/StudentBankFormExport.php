<?php

namespace App\Exports;

use App\Models\StudentBankInformationForm;
use Illuminate\Support\Enumerable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class StudentBankFormExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    protected $ids;

    protected $tradeId;

    protected $search;

    public function __construct(?array $ids = null, ?int $tradeId = null, ?string $search = null)
    {
        $this->ids = $ids;
        $this->tradeId = $tradeId;
        $this->search = $search;
    }

    public function collection(): Enumerable
    {
        return StudentBankInformationForm::with('trade')
            ->when($this->ids, fn ($q) => $q->whereIn('id', $this->ids))
            ->when(! $this->ids && $this->tradeId, fn ($q) => $q->where('trade_id', $this->tradeId))
            ->when(! $this->ids && $this->search, fn ($q) => $q->where(fn ($q) => $q
                ->where('student_name', 'like', "%{$this->search}%")
                ->orWhere('account_holder', 'like', "%{$this->search}%")
                ->orWhere('account_number', 'like', "%{$this->search}%")))
            ->orderByDesc('created_at')
            ->get();
    }

    public function headings(): array
    {
        return [
            '#',
            'Student Name',
            'Phone',
            'NID',
            'Trade',
            'Bank Name',
            'Branch Name',
            'Account Holder',
            'Account Number',
            'Routing Number',
            'Submitted At',
        ];
    }

    public function map($form): array
    {
        static $index = 0;
        $index++;

        return [
            $index,
            $form->student_name,
            $form->phone,
            $form->nid,
            $form->trade?->name ?? '—',
            $form->bank_name,
            $form->branch_name,
            $form->account_holder,
            $form->account_number,
            $form->routing_number,
            $form->created_at?->format('d/m/Y H:i') ?? '',
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
