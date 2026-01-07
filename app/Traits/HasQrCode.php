<?php

namespace App\Traits;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Http;

trait HasQrCode
{
    /**
     * Generate QR Code for the model using API
     */
    public function generateQrCode(): string
    {
        $data = $this->getQrCodeData();
        
        // Use Google Chart API
        $qrCodeUrl = 'https://chart.googleapis.com/chart?chs=300x300&cht=qr&chl=' . urlencode($data) . '&choe=UTF-8';
        
        // Download QR code
        $qrContent = Http::get($qrCodeUrl)->body();
        
        $filename = $this->getQrCodeFilename();
        $path = "qrcodes/{$filename}";
        
        // Ensure directory exists
        if (!Storage::disk('public')->exists('qrcodes')) {
            Storage::disk('public')->makeDirectory('qrcodes');
        }
        
        // Save QR code
        Storage::disk('public')->put($path, $qrContent);
        
        return $path;
    }

    /**
     * Get QR Code URL
     */
    public function getQrCodeUrl(): ?string
    {
        $filename = $this->getQrCodeFilename();
        $path = "qrcodes/{$filename}";
        
        if (Storage::disk('public')->exists($path)) {
            return Storage::disk('public')->url($path);
        }
        
        return null;
    }

    /**
     * Get QR Code as base64 (for inline display)
     */
    public function getQrCodeBase64(): string
    {
        $data = $this->getQrCodeData();
        
        // Use Google Chart API
        $qrCodeUrl = 'https://chart.googleapis.com/chart?chs=300x300&cht=qr&chl=' . urlencode($data) . '&choe=UTF-8';
        
        // Download and convert to base64
        $qrContent = Http::get($qrCodeUrl)->body();
        
        return 'data:image/png;base64,' . base64_encode($qrContent);
    }

    /**
     * Get QR Code data to encode
     */
    public function getQrCodeData(): string  // 👈 Changed to public
    {
        return url("/admin/{$this->getTable()}/{$this->id}");
    }

    /**
     * Get QR Code filename
     */
    public function getQrCodeFilename(): string  // 👈 Changed to public
    {
        return class_basename($this) . '-' . $this->id . '.png';
    }

    /**
     * Clean string for PDF - ULTRA SAFE
     */
    private function cleanStringForPdf(?string $text, int $maxLength = 30): string
    {
        if (empty($text)) {
            return '-';
        }
        
        // Remove null bytes
        $text = str_replace("\0", '', $text);
        
        // Force convert to UTF-8
        $text = mb_convert_encoding($text, 'UTF-8', 'UTF-8');
        
        // Remove all control characters
        $text = preg_replace('/[\x00-\x1F\x7F\xA0]/u', '', $text);
        
        // Remove any remaining non-printable characters
        $text = preg_replace('/[^\x20-\x7E\x{00A0}-\x{00FF}\x{0100}-\x{017F}]/u', '', $text);
        
        // Trim whitespace
        $text = trim($text);
        
        // Limit length
        if (mb_strlen($text, 'UTF-8') > $maxLength) {
            $text = mb_substr($text, 0, $maxLength, 'UTF-8');
        }
        
        return $text ?: '-';
    }

    /**
     * Download QR Code Label (PDF)
     */
    public function downloadQrCodeLabel(): \Illuminate\Http\Response
    {
        try {
            // Generate QR code
            $qrCodeBase64 = $this->getQrCodeBase64();
            
            // Prepare CLEAN data based on model type
            if ($this instanceof \App\Models\SuratMasuk) {
                $viewData = [
                    'qrCodeBase64' => $qrCodeBase64,
                    'type' => 'Surat Masuk',
                    'nomor' => $this->cleanStringForPdf($this->nomor_agenda ?? 'N/A', 50),
                    'info1_label' => 'Pengirim',
                    'info1_value' => $this->cleanStringForPdf($this->pengirim ?? '-', 30),
                    'info2_label' => 'Tanggal',
                    'info2_value' => $this->tanggal_diterima ? $this->tanggal_diterima->format('d/m/Y') : '-',
                    'printed_at' => now()->format('d/m/Y H:i'),
                ];
            } elseif ($this instanceof \App\Models\SuratKeluar) {
                $viewData = [
                    'qrCodeBase64' => $qrCodeBase64,
                    'type' => 'Surat Keluar',
                    'nomor' => $this->cleanStringForPdf($this->nomor_surat ?? 'N/A', 50),
                    'info1_label' => 'Tujuan',
                    'info1_value' => $this->cleanStringForPdf($this->tujuan ?? '-', 30),
                    'info2_label' => 'Tanggal',
                    'info2_value' => $this->tanggal_surat ? $this->tanggal_surat->format('d/m/Y') : '-',
                    'printed_at' => now()->format('d/m/Y H:i'),
                ];
            } elseif ($this instanceof \App\Models\ArsipDokumen) {
                $viewData = [
                    'qrCodeBase64' => $qrCodeBase64,
                    'type' => 'Arsip Dokumen',
                    'nomor' => $this->cleanStringForPdf($this->kode_arsip ?? 'N/A', 50),
                    'info1_label' => 'Tahun',
                    'info1_value' => (string)($this->tahun_arsip ?? date('Y')),
                    'info2_label' => 'Lokasi',
                    'info2_value' => $this->cleanStringForPdf($this->lokasi_fisik ?? '-', 30),
                    'printed_at' => now()->format('d/m/Y H:i'),
                ];
            } else {
                throw new \Exception('Model type not supported');
            }
            
            // Verify all strings are clean UTF-8
            foreach ($viewData as $key => $value) {
                if (is_string($value) && !mb_check_encoding($value, 'UTF-8')) {
                    $viewData[$key] = mb_convert_encoding($value, 'UTF-8', 'UTF-8');
                }
            }
            
            // Create PDF
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.qr-label', $viewData);
            
            // Set paper size (100mm x 80mm)
            $pdf->setPaper([0, 0, 283.46, 226.77], 'portrait');
            
            // Generate filename
            $filename = $this->getQrCodeFilename() . '-label.pdf';
            
            return $pdf->download($filename);
            
        } catch (\Exception $e) {
            // Log error for debugging
            \Log::error('QR Label PDF Error: ' . $e->getMessage(), [
                'model' => get_class($this),
                'id' => $this->id,
                'trace' => $e->getTraceAsString()
            ]);
            
            // Return error response
            abort(500, 'Error generating PDF: ' . $e->getMessage());
        }
    }
}