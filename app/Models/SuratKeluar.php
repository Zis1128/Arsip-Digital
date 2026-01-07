<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;
use App\Traits\HasQrCode;

class SuratKeluar extends Model implements HasMedia
{
    use HasFactory, SoftDeletes, InteractsWithMedia, LogsActivity,HasQrCode;

    protected $fillable = [
        'nomor_agenda',
        'nomor_surat',
        'tanggal_surat',
        'tujuan',
        'perihal',
        'isi_ringkas',
        'kategori_id',
        'tingkat_kepentingan',
        'status',
        'keterangan',
        'penandatangan_id',
        'tanggal_kirim',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_surat' => 'date',
            'tanggal_kirim' => 'date',
        ];
    }

    // Activity Log Configuration
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly([
                'nomor_agenda',
                'nomor_surat',
                'tanggal_surat',
                'tujuan',
                'perihal',
                'status',
                'kategori.nama',
                'penandatangan.name',
            ])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs()
            ->setDescriptionForEvent(fn(string $eventName) => "Surat keluar {$eventName}")
            ->useLogName('surat_keluar');
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(KategoriArsip::class);
    }

    public function penandatangan(): BelongsTo
    {
        return $this->belongsTo(User::class, 'penandatangan_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('dokumen_surat')
            ->singleFile();
        
        $this->addMediaCollection('lampiran');
    }

    /**
     * Override QR Code data for Surat Masuk
     */
    protected function getQrCodeData(): string
    {
        return json_encode([
            'type' => 'surat_keluar',
            'id' => $this->id,
            'nomor_agenda' => $this->nomor_agenda,
            'perihal' => $this->perihal,
            'url' => url("/admin/surat-keluar/{$this->id}"),
        ]);
    }
}