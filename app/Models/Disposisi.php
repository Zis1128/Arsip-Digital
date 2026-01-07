<?php

namespace App\Models;

use App\Notifications\DisposisiBaruNotification;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Disposisi extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'surat_masuk_id',
        'dari_user_id',
        'kepada_user_id',
        'tanggal_disposisi',
        'isi_disposisi',
        'sifat',
        'catatan',
        'status',
        'dibaca_at',
        'selesai_at',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_disposisi' => 'date',
            'dibaca_at' => 'datetime',
            'selesai_at' => 'datetime',
        ];
    }

    // Boot method untuk send notification
    protected static function booted(): void
    {
        static::created(function (Disposisi $disposisi) {
            // Send notification to recipient
            $disposisi->kepada->notify(new DisposisiBaruNotification($disposisi));
        });
    }

    // Activity Log Configuration
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly([
                'suratMasuk.nomor_agenda',
                'dariUser.name',
                'kepada.name',
                'isi_disposisi',
                'sifat',
                'status',
            ])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs()
            ->setDescriptionForEvent(fn(string $eventName) => "Disposisi {$eventName}")
            ->useLogName('disposisi');
    }

    public function suratMasuk(): BelongsTo
    {
        return $this->belongsTo(SuratMasuk::class);
    }

    public function dariUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dari_user_id');
    }

    public function kepada(): BelongsTo
    {
        return $this->belongsTo(User::class, 'kepada_user_id');
    }
}