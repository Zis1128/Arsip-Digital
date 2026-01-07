<?php

namespace App\Exports;

use App\Models\ArsipDokumen;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ArsipDokumenExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithTitle
{
    protected $filters;

    public function __construct($filters = [])
    {
        $this->filters = $filters;
    }

    public function collection()
    {
        $query = ArsipDokumen::with(['kategori', 'creator']);

        if (isset($this->filters['tahun_arsip'])) {
            $query->where('tahun_arsip', $this->filters['tahun_arsip']);
        }

        if (isset($this->filters['kategori_id'])) {
            $query->where('kategori_id', $this->filters['kategori_id']);
        }

        if (isset($this->filters['jenis_dokumen'])) {
            $query->where('jenis_dokumen', $this->filters['jenis_dokumen']);
        }

        return $query->orderBy('created_at', 'desc')->get();
    }

    public function headings(): array
    {
        return [
            'Kode Arsip',
            'Judul',
            'No. Dokumen',
            'Tanggal Dokumen',
            'Kategori',
            'Jenis Dokumen',
            'Tingkat Keamanan',
            'Tahun Arsip',
            'Lokasi Fisik',
            'Tags',
        ];
    }

    public function map($arsip): array
    {
        return [
            $arsip->kode_arsip,
            $arsip->judul,
            $arsip->nomor_dokumen ?? '-',
            $arsip->tanggal_dokumen->format('d/m/Y'),
            $arsip->kategori->nama ?? '-',
            ucfirst(str_replace('_', ' ', $arsip->jenis_dokumen)),
            ucfirst($arsip->tingkat_keamanan),
            $arsip->tahun_arsip,
            $arsip->lokasi_fisik ?? '-',
            $arsip->tags ?? '-',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true], 'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '7030A0']]],
        ];
    }

    public function title(): string
    {
        return 'Arsip Dokumen';
    }
}