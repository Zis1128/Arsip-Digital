<?php

namespace App\Exports;

use App\Models\Disposisi;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class DisposisiExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithTitle
{
    protected $filters;

    public function __construct($filters = [])
    {
        $this->filters = $filters;
    }

    public function collection()
    {
        $query = Disposisi::with(['suratMasuk', 'dariUser', 'kepada']);

        if (isset($this->filters['dari'])) {
            $query->whereDate('tanggal_disposisi', '>=', $this->filters['dari']);
        }

        if (isset($this->filters['sampai'])) {
            $query->whereDate('tanggal_disposisi', '<=', $this->filters['sampai']);
        }

        if (isset($this->filters['status'])) {
            $query->where('status', $this->filters['status']);
        }

        return $query->orderBy('tanggal_disposisi', 'desc')->get();
    }

    public function headings(): array
    {
        return [
            'Tanggal Disposisi',
            'No. Agenda Surat',
            'Perihal Surat',
            'Dari',
            'Kepada',
            'Isi Disposisi',
            'Sifat',
            'Status',
            'Catatan',
        ];
    }

    public function map($disposisi): array
    {
        return [
            $disposisi->tanggal_disposisi->format('d/m/Y'),
            $disposisi->suratMasuk->nomor_agenda ?? '-',
            $disposisi->suratMasuk->perihal ?? '-',
            $disposisi->dariUser->name ?? '-',
            $disposisi->kepada->name ?? '-',
            $disposisi->isi_disposisi,
            ucfirst($disposisi->sifat),
            ucfirst($disposisi->status),
            $disposisi->catatan ?? '-',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true], 'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => 'FFC000']]],
        ];
    }

    public function title(): string
    {
        return 'Disposisi';
    }
}