<?php

namespace App\Notifications;

use App\Models\Pendaftaran;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class RegistrationSuccess extends Notification implements ShouldQueue
{
    use Queueable;

    protected $pendaftaran;

    /**
     * Create notification i
     */
    public function __construct(Pendaftaran $pendaftaran)
    {
        $this->pendaftaran = $pendaftaran;
    }

   
    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

   
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
                    ->subject('Pendaftaran PPDB Berhasil')
                    ->greeting('Halo, ' . $this->pendaftaran->pesertaDidik->nama_lengkap . '!')
                    ->line('Selamat! Pendaftaran PPDB Anda telah berhasil disimpan.')
                    ->line('**Nomor Pendaftaran:** ' . $this->pendaftaran->no_peserta)
                    ->line('**Jenjang:** ' . $this->pendaftaran->jenjang)
                    ->line('**Tanggal Pendaftaran:** ' . $this->pendaftaran->tanggal_pendaftaran->format('d F Y'))
                    ->line('Silakan lengkapi berkas dokumen yang diperlukan dan tunggu proses verifikasi dari admin.')
                    ->action('Lihat Status Pendaftaran', route('user.profile'))
                    ->line('Terima kasih telah mendaftar!');
    }

    
    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'Pendaftaran Berhasil',
            'message' => 'Pendaftaran PPDB dengan nomor ' . $this->pendaftaran->no_peserta . ' telah berhasil disimpan.',
            'no_peserta' => $this->pendaftaran->no_peserta,
            'jenjang' => $this->pendaftaran->jenjang,
            'url' => route('user.profile'),
        ];
    }
}
