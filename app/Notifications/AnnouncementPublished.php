<?php

namespace App\Notifications;

use App\Models\PengumumanHasil;
use App\Models\Pendaftaran;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AnnouncementPublished extends Notification
{
    use Queueable;

    protected $pengumuman;
    protected $pendaftaran;

    /**
     * Create notification 
     */
    public function __construct(PengumumanHasil $pengumuman, Pendaftaran $pendaftaran)
    {
        $this->pengumuman = $pengumuman;
        $this->pendaftaran = $pendaftaran;
    }

    
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     *  mail representation ke notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $pendaftaran = $this->pengumuman->pendaftaran;
        $statusColor = $this->pengumuman->status_seleksi === 'Diterima' ? 'success' : 
                      ($this->pengumuman->status_seleksi === 'Cadangan' ? 'warning' : 'danger');
        
        $message = (new MailMessage)
                    ->subject('Pengumuman Hasil Seleksi PPDB')
                    ->greeting('Halo, ' . $pendaftaran->pesertaDidik->nama_lengkap . '!')
                    ->line('Pengumuman hasil seleksi PPDB telah dipublikasikan.')
                    ->line('**Nomor Pendaftaran:** ' . $pendaftaran->no_peserta)
                    ->line('**Jenjang:** ' . $pendaftaran->jenjang)
                    ->line('**Status Seleksi:** ' . $this->pengumuman->status_seleksi)
                    ->line('**Tanggal Pengumuman:** ' . $this->pengumuman->tanggal_pengumuman->format('d F Y'));

        if ($this->pengumuman->status_seleksi === 'Diterima') {
            $message->line('🎉 **Selamat!** Anda dinyatakan **DITERIMA** dalam seleksi PPDB.')
                    ->line('Silakan lakukan daftar ulang sesuai jadwal yang telah ditentukan.');
        } elseif ($this->pengumuman->status_seleksi === 'Cadangan') {
            $message->line('Anda masuk dalam daftar **CADANGAN**. Kami akan menghubungi Anda jika ada kesempatan.')
                    ->line('Tetap pantau email dan nomor telepon Anda.');
        } else {
            $message->line('Mohon maaf, Anda belum dapat diterima pada seleksi kali ini.')
                    ->line('Jangan berkecil hati, masih ada kesempatan di tahun ajaran berikutnya.');
        }

        if ($this->pengumuman->keterangan) {
            $message->line('**Keterangan:** ' . $this->pengumuman->keterangan);
        }

        return $message->action('Lihat Detail Pengumuman', route('user.announcement.index'))
                       ->line('Terima kasih telah mengikuti seleksi PPDB kami!');
    }

    
    public function toArray(object $notifiable): array
    {
        $statusText = '';
        if ($this->pengumuman->status_seleksi === 'Diterima') {
            $statusText = '🎉 Selamat! Anda DITERIMA dalam seleksi PPDB';
        } elseif ($this->pengumuman->status_seleksi === 'Cadangan') {
            $statusText = 'Anda masuk dalam daftar CADANGAN';
        } else {
            $statusText = 'Mohon maaf, Anda TIDAK DITERIMA pada seleksi kali ini';
        }
        
        return [
            'title' => 'Pengumuman Hasil Seleksi PPDB',
            'message' => $statusText . ' - No. Peserta: ' . $this->pendaftaran->no_peserta,
            'status_seleksi' => $this->pengumuman->status_seleksi,
            'no_peserta' => $this->pendaftaran->no_peserta,
            'url' => route('user.announcement.index'),
        ];
    }
}
