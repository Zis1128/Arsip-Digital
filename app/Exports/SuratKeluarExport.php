<?php

namespace App\Exports;

use App\Models\SuratKeluar;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class SuratKeluarExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithTitle
{
    protected $filters;

    public function __construct($filters = [])
    {
        $this->filters = $filters;
    }

    public function collection()
    {
        $query = SuratKeluar::with(['kategori', 'penandatangan', 'creator']);

        if (isset($this->filters['dari'])) {
            $query->whereDate('tanggal_surat', '>=', $this->filters['dari']);
        }

        if (isset($this->filters['sampai'])) {
            $query->whereDate('tanggal_surat', '<=', $this->filters['sampai']);
        }

        if (isset($this->filters['kategori_id'])) {
            $query->where('kategori_id', $this->filters['kategori_id']);
        }

        if (isset($this->filters['status'])) {
            $query->where('status', $this->filters['status']);
        }

        return $query->orderBy('tanggal_surat', 'desc')->get();
    }

    public function headings(): array
    {
        return [
            'No. Agenda',
            'No. Surat',
            'Tanggal Surat',
            'Tujuan',
            'Perihal',
            'Kategori',
            'Tingkat Kepentingan',
            'Status',
            'Penandatangan',
            'Tanggal Kirim',
            'Keterangan',
        ];
    }

    public function map($suratKeluar): array
    {
        return [
            $suratKeluar->nomor_agenda,
            $suratKeluar->nomor_surat,
            $suratKeluar->tanggal_surat->format('d/m/Y'),
            $suratKeluar->tujuan,
            $suratKeluar->perihal,
            $suratKeluar->kategori->nama ?? '-',
            ucfirst($suratKeluar->tingkat_kepentingan),
            str_replace('_', ' ', ucwords($suratKeluar->status, '_')),
            $suratKeluar->penandatangan->name ?? '-',
            $suratKeluar->tanggal_kirim ? $suratKeluar->tanggal_kirim->format('d/m/Y') : '-',
            $suratKeluar->keterangan ?? '-',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true], 'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '70AD47']]],
        ];
    }

    public function title(): string
    {
        return 'Surat Keluar';
    }
}