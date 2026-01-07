<?php

namespace App\Notifications;

use App\Models\EmailSetting;
use App\Models\SuratMasuk;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SuratMasukBaruNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public SuratMasuk $suratMasuk
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $message = (new MailMessage)
            ->subject('Surat Masuk Baru - ' . $this->suratMasuk->nomor_agenda)
            ->greeting('Halo ' . $notifiable->name . ',')
            ->line('Ada surat masuk baru yang ditujukan kepada Anda.')
            ->line('**Nomor Agenda:** ' . $this->suratMasuk->nomor_agenda)
            ->line('**Pengirim:** ' . $this->suratMasuk->pengirim)
            ->line('**Perihal:** ' . $this->suratMasuk->perihal)
            ->line('**Tanggal Diterima:** ' . $this->suratMasuk->tanggal_diterima->format('d M Y'))
            ->action('Lihat Surat', url('/admin/surat-masuks/' . $this->suratMasuk->id))
            ->line('Terima kasih!');

        // Add CC from email settings
        $ccEmails = EmailSetting::getActiveEmails('surat_masuk');
        foreach ($ccEmails as $email) {
            if ($email !== $notifiable->email) {
                $message->cc($email);
            }
        }

        return $message;
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'surat_masuk_id' => $this->suratMasuk->id,
            'nomor_agenda' => $this->suratMasuk->nomor_agenda,
            'pengirim' => $this->suratMasuk->pengirim,
            'perihal' => $this->suratMasuk->perihal,
            'tanggal_diterima' => $this->suratMasuk->tanggal_diterima->format('d M Y'),
        ];
    }

    public function toArray(object $notifiable): array
    {
        return $this->toDatabase($notifiable);
    }
}