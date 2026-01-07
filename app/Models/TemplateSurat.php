<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class TemplateSurat extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'nama_template',
        'kode_template',
        'jenis',
        'kategori_id',
        'deskripsi',
        'format_nomor',
        'nomor_terakhir',
        'isi_template',
        'is_active',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'nomor_terakhir' => 'integer',
        ];
    }

    // Activity Log Configuration
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['nama_template', 'kode_template', 'format_nomor', 'is_active'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs()
            ->setDescriptionForEvent(fn(string $eventName) => "Template surat {$eventName}")
            ->useLogName('template_surat');
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(KategoriArsip::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Generate nomor surat berikutnya
     */
    public function generateNomorSurat(): string
    {
        $this->increment('nomor_terakhir');
        
        $replacements = [
            '{nomor}' => str_pad($this->nomor_terakhir, 3, '0', STR_PAD_LEFT),
            '{kode}' => $this->kode_template,
            '{instansi}' => 'SMKYPI2',
            '{bulan}' => $this->getRomanMonth(now()->month),
            '{tahun}' => now()->year,
        ];

        return str_replace(
            array_keys($replacements),
            array_values($replacements),
            $this->format_nomor
        );
    }

    /**
     * Convert month number to Roman numeral
     */
    private function getRomanMonth(int $month): string
    {
        $map = [
            1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV', 5 => 'V', 6 => 'VI',
            7 => 'VII', 8 => 'VIII', 9 => 'IX', 10 => 'X', 11 => 'XI', 12 => 'XII'
        ];
        
        return $map[$month] ?? 'I';
    }

    /**
     * Reset nomor untuk tahun baru
     */
    public function resetNomorIfNewYear(): void
    {
        $lastUpdatedYear = $this->updated_at->year;
        $currentYear = now()->year;

        if ($lastUpdatedYear < $currentYear) {
            $this->update(['nomor_terakhir' => 0]);
        }
    }
}