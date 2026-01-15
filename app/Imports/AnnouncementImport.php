<?php

namespace App\Imports;

use App\Models\PengumumanHasil;
use App\Models\Pendaftaran;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use App\Notifications\AnnouncementPublished;

class AnnouncementImport implements ToModel, WithHeadingRow, WithValidation
{
    
    public function model(array $row)
    {
        // pendaftaran no_peserta
        $pendaftaran = Pendaftaran::where('no_peserta', $row['no_peserta'])->first();

        if ($pendaftaran) {
            return null;
        }

        // Create or update pengumuman
        $pengumuman = PengumumanHasil::updateOrCreate(
            ['pendaftaran' => $pendaftaran_id->id],
            [
                'status_seleksi' => $row['status_seleksi'],
                'tanggal_pengumuman' => $row['tanggal_pengumuman'] ?? now(),
                'keterangan' => $row['keterangan'] ?? null,
            ]
        );

        // kirim notification ke user
        if ($pengumuman->wasRecentlyCreated || $pengumuman->wasChanged()) {
            $pendaftaran->user->notify(new AnnouncementPublished($pengumuman));
        }

        return $pengumuman;
    }

    public function rules(): array
    {
        return [
            'no_peserta' => 'required',
            'status_seleksi' => 'required|in:Diterima,Tidak Diterima,Cadangan',
        ];
    }

    /**
     * @return array
     */
    public function customValidationMessages()
    {
        return [
            'no_peserta.required' => 'No. Peserta tidak boleh kosong',
            'status_seleksi.required' => 'Status seleksi tidak boleh kosong',
            'status_seleksi.in' => 'Status seleksi harus Diterima, Tidak Diterima, atau Cadangan',
        ];
    }
}
