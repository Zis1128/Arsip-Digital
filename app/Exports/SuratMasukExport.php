<?php

namespace App\Exports;

use App\Models\SuratMasuk;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class SuratMasukExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithTitle
{
    protected $filters;

    public function __construct($filters = [])
    {
        $this->filters = $filters;
    }

    public function collection()
    {
        $query = SuratMasuk::with(['kategori', 'penerima', 'creator']);

        // Apply filters
        if (isset($this->filters['dari'])) {
            $query->whereDate('tanggal_diterima', '>=', $this->filters['dari']);
        }

        if (isset($this->filters['sampai'])) {
            $query->whereDate('tanggal_diterima', '<=', $this->filters['sampai']);
        }

        if (isset($this->filters['kategori_id'])) {
            $query->where('kategori_id', $this->filters['kategori_id']);
        }

        if (isset($this->filters['status'])) {
            $query->where('status', $this->filters['status']);
        }

        return $query->orderBy('tanggal_diterima', 'desc')->get();
    }

    public function headings(): array
    {
        return [
            'No. Agenda',
            'No. Surat',
            'Tanggal Surat',
            'Tanggal Diterima',
            'Pengirim',
            'Perihal',
            'Kategori',
            'Tingkat Kepentingan',
            'Status',
            'Penerima',
            'Keterangan',
        ];
    }

    public function map($suratMasuk): array
    {
        return [
            $suratMasuk->nomor_agenda,
            $suratMasuk->nomor_surat,
            $suratMasuk->tanggal_surat->format('d/m/Y'),
            $suratMasuk->tanggal_diterima->format('d/m/Y'),
            $suratMasuk->pengirim,
            $suratMasuk->perihal,
            $suratMasuk->kategori->nama ?? '-',
            ucfirst($suratMasuk->tingkat_kepentingan),
            ucfirst($suratMasuk->status),
            $suratMasuk->penerima->name ?? '-',
            $suratMasuk->keterangan ?? '-',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true], 'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '4472C4']]],
        ];
    }

    public function title(): string
    {
        return 'Surat Masuk';
    }
}