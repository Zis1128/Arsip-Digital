<?php

namespace App\Models;

use App\Traits\HasQrCode;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\Activitylog\Traits\LogsActivity;
use App\Notifications\SuratMasukBaruNotification;
use Spatie\Activitylog\LogOptions;


class SuratMasuk extends Model implements HasMedia
{
    use HasFactory, SoftDeletes, InteractsWithMedia, LogsActivity,HasQrCode;

    protected $fillable = [
        'nomor_agenda',
        'nomor_surat',
        'tanggal_surat',
        'tanggal_diterima',
        'pengirim',
        'perihal',
        'isi_ringkas',
        'kategori_id',
        'tingkat_kepentingan',
        'status',
        'keterangan',
        'penerima_id',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_surat' => 'date',
            'tanggal_diterima' => 'date',
        ];
    }

    // Tambahkan boot method setelah casts()
protected static function booted(): void
{
    static::created(function (SuratMasuk $suratMasuk) {
        // Send notification to recipient if assigned
        if ($suratMasuk->penerima) {
            $suratMasuk->penerima->notify(new SuratMasukBaruNotification($suratMasuk));
        }
    });
}

    // Activity Log Configuration
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly([
                'nomor_agenda',
                'nomor_surat',
                'tanggal_surat',
                'tanggal_diterima',
                'pengirim',
                'perihal',
                'status',
                'kategori.nama',
                'penerima.name',
            ])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs()
            ->setDescriptionForEvent(fn(string $eventName) => "Surat masuk {$eventName}")
            ->useLogName('surat_masuk');
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(KategoriArsip::class);
    }

    public function penerima(): BelongsTo
    {
        return $this->belongsTo(User::class, 'penerima_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function disposisis(): HasMany
    {
        return $this->hasMany(Disposisi::class);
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
   // protected function getQrCodeData(): string
   // {
   //     return json_encode([
    //        'type' => 'surat_masuk',
    //        'id' => $this->id,
    //        'nomor_agenda' => $this->nomor_agenda,
   //         'perihal' => $this->perihal,
    //        'url' => url("/admin/surat-masuks/{$this->id}"),
   //     ]);
   // }
}