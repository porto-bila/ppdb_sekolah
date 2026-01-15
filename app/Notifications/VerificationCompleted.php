<?php

namespace App\Notifications;

use App\Models\KonfirmasiPemberkasan;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class VerificationCompleted extends Notification implements ShouldQueue
{
    use Queueable;

    protected $konfirmasi;

    /**
     * Create  notification instance.
     */
    public function __construct(KonfirmasiPemberkasan $konfirmasi)
    {
        $this->konfirmasi = $konfirmasi;
    }

   
    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    
    public function toMail(object $notifiable): MailMessage
    {
        $pendaftaran = $this->konfirmasi->pendaftaran;
        
        $message = (new MailMessage)
                    ->subject('Verifikasi Berkas ' . ucfirst($this->konfirmasi->status))
                    ->greeting('Halo, ' . $pendaftaran->pesertaDidik->nama_lengkap . '!')
                    ->line('Proses verifikasi berkas pendaftaran PPDB Anda telah selesai.')
                    ->line('**Nomor Pendaftaran:** ' . $pendaftaran->no_peserta)
                    ->line('**Status Verifikasi:** ' . $this->konfirmasi->status);

        if ($this->konfirmasi->catatan_verifikasi) {
            $message->line('**Catatan Admin:** ' . $this->konfirmasi->catatan_verifikasi);
        }

        if ($this->konfirmasi->status === 'Terverifikasi') {
            $message->line('Selamat! Berkas Anda telah terverifikasi. Silakan tunggu pengumuman hasil seleksi.')
                    ->action('Lihat Detail', route('user.profile'));
        } else {
            $message->line('Mohon perbaiki berkas sesuai catatan admin dan upload ulang.')
                    ->action('Upload Ulang Berkas', route('user.profile'));
        }

        return $message->line('Terima kasih atas perhatiannya.');
    }

   
    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'Verifikasi Berkas ' . ucfirst($this->konfirmasi->status),
            'message' => 'Proses verifikasi berkas pendaftaran ' . $this->konfirmasi->pendaftaran->no_peserta . ' telah selesai dengan status: ' . $this->konfirmasi->status,
            'status' => $this->konfirmasi->status,
            'catatan' => $this->konfirmasi->catatan_verifikasi,
            'url' => route('user.profile'),
        ];
    }
}
