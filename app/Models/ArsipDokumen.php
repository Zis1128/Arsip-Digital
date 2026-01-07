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


class ArsipDokumen extends Model implements HasMedia
{
    use HasFactory, SoftDeletes, InteractsWithMedia, LogsActivity,HasQrCode;

    protected $fillable = [
        'kode_arsip',
        'judul',
        'deskripsi',
        'kategori_id',
        'jenis_dokumen',
        'tanggal_dokumen',
        'nomor_dokumen',
        'tingkat_keamanan',
        'tahun_arsip',
        'lokasi_fisik',
        'tags',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_dokumen' => 'date',
        ];
    }

    // Activity Log Configuration
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly([
                'kode_arsip',
                'judul',
                'nomor_dokumen',
                'jenis_dokumen',
                'tingkat_keamanan',
                'kategori.nama',
            ])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs()
            ->setDescriptionForEvent(fn(string $eventName) => "Arsip dokumen {$eventName}")
            ->useLogName('arsip_dokumen');
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(KategoriArsip::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('dokumen');
    }

    /**
     * Override QR Code data for Surat Masuk
     */
    protected function getQrCodeData(): string
    {
        return json_encode([
            'type' => 'arsip_dokumens',
            'id' => $this->id,
            'nomor_agenda' => $this->nomor_agenda,
            'perihal' => $this->perihal,
            'url' => url("/admin/arsip-dokumens/{$this->id}"),
        ]);
    }
}