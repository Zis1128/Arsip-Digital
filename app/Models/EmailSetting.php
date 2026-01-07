<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class EmailSetting extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'nama_pengaturan',
        'kode',
        'deskripsi',
        'email_tujuan',
        'is_active',
        'jenis_notifikasi',
    ];

    protected function casts(): array
    {
        return [
            'email_tujuan' => 'array',
            'is_active' => 'boolean',
        ];
    }

    // Activity Log Configuration
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['nama_pengaturan', 'email_tujuan', 'is_active', 'jenis_notifikasi'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs()
            ->setDescriptionForEvent(fn(string $eventName) => "Email setting {$eventName}")
            ->useLogName('email_setting');
    }

    /**
     * Get active emails for specific notification type
     */
    public static function getActiveEmails(string $jenisNotifikasi = 'semua'): array
    {
        return self::where('is_active', true)
            ->where(function ($query) use ($jenisNotifikasi) {
                $query->where('jenis_notifikasi', $jenisNotifikasi)
                      ->orWhere('jenis_notifikasi', 'semua');
            })
            ->get()
            ->pluck('email_tujuan')
            ->flatten()
            ->unique()
            ->toArray();
    }

    /**
     * Get emails by code
     */
    public static function getEmailsByCode(string $kode): array
    {
        $setting = self::where('kode', $kode)
            ->where('is_active', true)
            ->first();

        return $setting ? $setting->email_tujuan : [];
    }
}