<?php

namespace App\Exports;

use App\Models\StudentAdmissionForm;
use Illuminate\Support\Enumerable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class StudentAdmissionFormExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    protected $tradeId;

    protected $ids;

    protected $status;

    protected $search;

    public function __construct(?int $tradeId = null, ?array $ids = null, ?string $status = null, ?string $search = null)
    {
        $this->tradeId = $tradeId;
        $this->ids = $ids;
        $this->status = $status;
        $this->search = $search;
    }

    public function collection(): Enumerable
    {
        return StudentAdmissionForm::with('trade')
            ->when($this->ids, fn ($q) => $q->whereIn('id', $this->ids))
            ->when(! $this->ids && $this->tradeId, fn ($q) => $q->where('trade_id', $this->tradeId))
            ->when(! $this->ids && $this->status, fn ($q) => $q->where('status', $this->status))
            ->when(! $this->ids && $this->search, fn ($q) => $q->where(fn ($q) => $q
                ->where('name', 'like', "%{$this->search}%")
                ->orWhere('guardian_mobile', 'like', "%{$this->search}%")))
            ->orderByDesc('created_at')
            ->get();
    }

    public function headings(): array
    {
        return [
            '#',
            'Name',
            'Name (Bangla)',
            'Trade',
            'Mobile',
            'Father Name',
            'Father Name (Bangla)',
            'Mother Name',
            'Mother Name (Bangla)',
            'Address',
            'Date of Birth',
            'Guardian Mobile',
            'NID',
            'Status',
            'Submitted At',
        ];
    }

    public function map($form): array
    {
        static $index = 0;
        $index++;

        return [
            $index,
            $form->name,
            $form->name_bn,
            $form->trade?->name ?? '—',
            $form->mobile,
            $form->father_name,
            $form->father_bn,
            $form->mother_name,
            $form->mother_bn,
            $form->address,
            $form->date_of_birth?->format('d/m/Y') ?? '',
            $form->guardian_mobile,
            $form->nid,
            $form->status,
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
