<?php

namespace App\Services;

use App\Models\PengumumanHasil;
use App\Models\Pendaftaran;
use App\Notifications\AnnouncementPublished;

class AnnouncementService
{
    /**
     * pengumuman untuk pendaftaran.
     *
     * @param int $pendaftaranId
     * @param string $statusSeleksi
     * @param string|null $keterangan
     * @return \App\Models\PengumumanHasil
     */
    public function createAnnouncement($pendaftaranId, $statusSeleksi, $keterangan = null)
    {
        $pendaftaran = Pendaftaran::findOrFail($pendaftaranId);

        $pengumuman = PengumumanHasil::create([
            'pendaftaran_id' => $pendaftaranId,
            'status_seleksi' => $statusSeleksi,
            'tanggal_pengumuman' => now(),
            'keterangan' => $keterangan,
        ]);

        // Send notification
        $pendaftaran->user->notify(new AnnouncementPublished($pengumuman));

        return $pengumuman;
    }

    /**
     * Update 
     *
     * @param int $pengumumanId
     * @param array $data
     * @return \App\Models\PengumumanHasil
     */
    public function updateAnnouncement($pengumumanId, array $data)
    {
        $pengumuman = PengumumanHasil::findOrFail($pengumumanId);
        
        $pengumuman->update($data);

        // Send notification if status changed
        if (isset($data['status_seleksi'])) {
            $pengumuman->pendaftaran->user->notify(new AnnouncementPublished($pengumuman));
        }

        return $pengumuman;
    }

    /**
     * statistic
     */
    public function getStatistics()
    {
        return [
            'total' => PengumumanHasil::count(),
            'diterima' => PengumumanHasil::where('status_seleksi', 'Diterima')->count(),
            'tidak_diterima' => PengumumanHasil::where('status_seleksi', 'Tidak Diterima')->count(),
            'cadangan' => PengumumanHasil::where('status_seleksi', 'Cadangan')->count(),
        ];
    }

    /**
     * pengumuman dengan filter..
     */
    public function getAnnouncements($filters = [])
    {
        $query = PengumumanHasil::with(['pendaftaran.pesertaDidik']);

        if (isset($filters['status_seleksi']) && $filters['status_seleksi'] !== '') {
            $query->where('status_seleksi', $filters['status_seleksi']);
        }

        if (isset($filters['jenjang']) && $filters['jenjang'] !== '') {
            $query->whereHas('pendaftaran', function($q) use ($filters) {
                $q->where('jenjang_pendidikan', $filters['jenjang']);
            });
        }

        if (isset($filters['search']) && $filters['search'] !== '') {
            $search = $filters['search'];
            $query->where(function($q) use ($search) {
                $q->whereHas('pendaftaran', function($q2) use ($search) {
                    $q2->where('no_peserta', 'like', "%{$search}%")
                       ->orWhereHas('pesertaDidik', function($q3) use ($search) {
                           $q3->where('nama_lengkap', 'like', "%{$search}%");
                       });
                });
            });
        }

        return $query;
    }

    /**
     * pengumuman berdasarkan nomor registrasi.
     */
    public function checkByNoPeserta($noPeserta)
    {
        $pendaftaran = Pendaftaran::where('no_peserta', $noPeserta)
            ->with(['pesertaDidik', 'pengumumanHasil'])
            ->first();

        if (!$pendaftaran) {
            return null;
        }

        return [
            'pendaftaran' => $pendaftaran,
            'pengumuman' => $pendaftaran->pengumumanHasil,
            'found' => true,
        ];
    }

    /**
     * Get announcement ke user.
     */
    public function getUserAnnouncement($userId)
    {
        $pendaftaran = Pendaftaran::where('user_id', $userId)
            ->with(['pesertaDidik', 'pengumumanHasil'])
            ->first();

        if (!$pendaftaran) {
            return [
                'has_registration' => false,
                'has_announcement' => false,
                'pendaftaran' => null,
                'pengumuman' => null,
            ];
        }

        return [
            'has_registration' => true,
            'has_announcement' => $pendaftaran->pengumumanHasil !== null,
            'pendaftaran' => $pendaftaran,
            'pengumuman' => $pendaftaran->pengumumanHasil,
        ];
    }

    /**
     * Import announcements ke array data.
     */
    public function importAnnouncements(array $announcementsData)
    {
        $results = [
            'success' => 0,
            'failed' => 0,
            'errors' => [],
        ];

        foreach ($announcementsData as $data) {
            try {
                $pendaftaran = Pendaftaran::where('no_peserta', $data['no_peserta'])->first();

                if (!$pendaftaran) {
                    $results['failed']++;
                    $results['errors'][] = "No. Peserta {$data['no_peserta']} tidak ditemukan";
                    continue;
                }

                $pengumuman = PengumumanHasil::updateOrCreate(
                    ['pendaftaran_id' => $pendaftaran->id],
                    [
                        'status_seleksi' => $data['status_seleksi'],
                        'tanggal_pengumuman' => $data['tanggal_pengumuman'] ?? now(),
                        'keterangan' => $data['keterangan'] ?? null,
                    ]
                );

                // kirim notification
                if ($pengumuman->wasRecentlyCreated || $pengumuman->wasChanged()) {
                    $pendaftaran->user->notify(new AnnouncementPublished($pengumuman));
                }

                $results['success']++;

            } catch (\Exception $e) {
                $results['failed']++;
                $results['errors'][] = "Error importing {$data['no_peserta']}: " . $e->getMessage();
            }
        }

        return $results;
    }

    /**
     * Delete 
     */
    public function deleteAnnouncement($pengumumanId)
    {
        $pengumuman = PengumumanHasil::findOrFail($pengumumanId);
        return $pengumuman->delete();
    }

    
    public function getRecentAnnouncements($limit = 10)
    {
        return PengumumanHasil::with(['pendaftaran.pesertaDidik'])
            ->latest('tanggal_pengumuman')
            ->limit($limit)
            ->get();
    }
}
