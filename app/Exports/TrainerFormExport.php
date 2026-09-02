<?php

namespace App\Exports;

use App\Models\TrainerForm;
use Illuminate\Support\Enumerable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class TrainerFormExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    protected $ids;

    protected $status;

    protected $search;

    public function __construct(?array $ids = null, ?string $status = null, ?string $search = null)
    {
        $this->ids = $ids;
        $this->status = $status;
        $this->search = $search;
    }

    public function collection(): Enumerable
    {
        return TrainerForm::with('trade')
            ->when($this->ids, fn ($q) => $q->whereIn('id', $this->ids))
            ->when(! $this->ids && $this->status, fn ($q) => $q->where('status', $this->status))
            ->when(! $this->ids && $this->search, fn ($q) => $q->where(fn ($q) => $q
                ->where('name', 'like', "%{$this->search}%")
                ->orWhere('phone', 'like', "%{$this->search}%")))
            ->orderByDesc('created_at')
            ->get();
    }

    public function headings(): array
    {
        return [
            '#',
            'Name',
            'Phone',
            'Email',
            'Trade',
            'Qualification',
            'Experience',
            'Address',
            'Date of Birth',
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
            $form->phone,
            $form->email,
            $form->trade?->name ?? '—',
            $form->qualification,
            $form->experience,
            $form->address,
            $form->date_of_birth?->format('d/m/Y') ?? '',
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
