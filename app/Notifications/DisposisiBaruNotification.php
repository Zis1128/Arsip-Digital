<?php

namespace App\Notifications;

use App\Models\Disposisi;
use App\Models\EmailSetting;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class DisposisiBaruNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public Disposisi $disposisi
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $message = (new MailMessage)
            ->subject('Disposisi Baru - ' . $this->disposisi->suratMasuk->nomor_agenda)
            ->greeting('Halo ' . $notifiable->name . ',')
            ->line('Anda mendapat disposisi baru dari ' . $this->disposisi->dariUser->name)
            ->line('**Nomor Agenda:** ' . $this->disposisi->suratMasuk->nomor_agenda)
            ->line('**Perihal:** ' . $this->disposisi->suratMasuk->perihal)
            ->line('**Isi Disposisi:** ' . $this->disposisi->isi_disposisi)
            ->line('**Sifat:** ' . strtoupper($this->disposisi->sifat))
            ->action('Lihat Disposisi', url('/admin/disposisis/' . $this->disposisi->id))
            ->line('Terima kasih!');

        // Add CC from email settings
        $ccEmails = EmailSetting::getActiveEmails('disposisi');
        
        // Add special CC for urgent dispositions
        if (in_array($this->disposisi->sifat, ['penting', 'segera'])) {
            $urgentCc = EmailSetting::getEmailsByCode('cc_disposisi_penting');
            $ccEmails = array_merge($ccEmails, $urgentCc);
        }

        $ccEmails = array_unique($ccEmails);
        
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
            'disposisi_id' => $this->disposisi->id,
            'surat_masuk_id' => $this->disposisi->surat_masuk_id,
            'nomor_agenda' => $this->disposisi->suratMasuk->nomor_agenda,
            'perihal' => $this->disposisi->suratMasuk->perihal,
            'dari_user' => $this->disposisi->dariUser->name,
            'isi_disposisi' => $this->disposisi->isi_disposisi,
            'sifat' => $this->disposisi->sifat,
        ];
    }

    public function toArray(object $notifiable): array
    {
        return $this->toDatabase($notifiable);
    }
}