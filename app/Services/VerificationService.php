<?php

namespace App\Services;

use App\Models\KonfirmasiPemberkasan;
use App\Models\Pendaftaran;
use App\Notifications\VerificationCompleted;
use Illuminate\Support\Facades\Auth;

class VerificationService
{
    /**
     * Update verification status.
     *
     * @param int $pendaftaranId
     * @param string $status
     * @param string|null $catatan
     * @return \App\Models\KonfirmasiPemberkasan
     * @throws \Exception
     */
    public function updateStatus($pendaftaranId, $status, $catatan = null)
    {
        $pendaftaran = Pendaftaran::findOrFail($pendaftaranId);
        $konfirmasi = $pendaftaran->konfirmasiPemberkasan;

        if (!$konfirmasi) {
            throw new \Exception('Data konfirmasi tidak ditemukan.');
        }

        // Update konfirmasi
        $konfirmasi->update([
            'status' => $status,
            'catatan_verifikasi' => $catatan,
            'verified_at' => $status === 'Terverifikasi' ? now() : null,
            'verified_by' => Auth::id(),
        ]);

        // kirim notification ke user
        $pendaftaran->user->notify(new VerificationCompleted($konfirmasi));

        return $konfirmasi;
    }

    /**
     * verivikasi statistic.
     */
    public function getStatistics()
    {
        return [
            'total' => KonfirmasiPemberkasan::count(),
            'terverifikasi' => KonfirmasiPemberkasan::where('status', 'Terverifikasi')->count(),
            'menunggu' => KonfirmasiPemberkasan::where('status', 'Menunggu Verifikasi')->count(),
            'ditolak' => KonfirmasiPemberkasan::where('status', 'Ditolak')->count(),
        ];
    }

    /**
     * menunggu verifications.
     */
    public function getPendingVerifications($limit = 10)
    {
        return KonfirmasiPemberkasan::with(['relasiId.pendaftaran.pesertaDidik'])
            ->where('status', 'Menunggu Verifikasi')
            ->latest()
            ->limit($limit)
            ->get();
    }

    /**
     * verifications.
     */
    public function getRecentVerifications($limit = 10)
    {
        return KonfirmasiPemberkasan::with(['relasiId.pendaftaran.pesertaDidik', 'verifier'])
            ->whereNotNull('verified_at')
            ->latest('verified_at')
            ->limit($limit)
            ->get();
    }

    /**
     * Check regisrasi verivikasi.
     */
    public function canVerify($pendaftaranId)
    {
        $pendaftaran = Pendaftaran::find($pendaftaranId);
        
        if (!$pendaftaran) {
            return false;
        }

        // Check semua dokumen yang sudah di hapus
        $berkas = $pendaftaran->pesertaDidik->berkasPeserta ?? null;
        
        if (!$berkas) {
            return false;
        }

        // Check document
        $requiredDocs = ['kartu_keluarga', 'akta_kelahiran', 'ijazah', 'foto'];
        
        foreach ($requiredDocs as $doc) {
            if (empty($berkas->$doc)) {
                return false;
            }
        }

        return true;
    }

    /**
     * verivikasi detail registrasi
     */
    public function getVerificationDetails($pendaftaranId)
    {
        $pendaftaran = Pendaftaran::with([
            'pesertaDidik',
            'pesertaDidik.dataPeriodik',
            'pesertaDidik.orangTua',
            'pesertaDidik.waliMurid',
            'pesertaDidik.berkasPeserta',
            'konfirmasiPemberkasan.verifier'
        ])->findOrFail($pendaftaranId);

        $konfirmasi = $pendaftaran->konfirmasiPemberkasan;
        $berkas = $pendaftaran->pesertaDidik->berkasPeserta ?? null;
        $dataPeriodik = $pendaftaran->pesertaDidik->dataPeriodik ?? null;
        $orangTua = $pendaftaran->pesertaDidik->orangTua ?? null;
        $waliMurid = $pendaftaran->pesertaDidik->waliMurid ?? null;

        // Check documen
        $documentStatus = [
            'kartu_keluarga' => !empty($berkas->kartu_keluarga),
            'akta_kelahiran' => !empty($berkas->akta_kelahiran),
            'ijazah' => !empty($berkas->ijazah),
            'surat_pernyataan_calonpesertadidik' => !empty($berkas->surat_pernyataan_calonpesertadidik),
            'foto' => !empty($berkas->foto),
        ];

        return [
            'pendaftaran' => $pendaftaran,
            'konfirmasi' => $konfirmasi,
            'berkas' => $berkas,
            'dataPeriodik' => $dataPeriodik,
            'orangTua' => $orangTua,
            'waliMurid' => $waliMurid,
            'document_status' => $documentStatus,
            'can_verify' => $this->canVerify($pendaftaranId),
            'completion_percentage' => (count(array_filter($documentStatus)) / count($documentStatus)) * 100,
        ];
    }

    /**
     * apdate verivikasi dokumn
     */
    public function batchUpdateStatus(array $pendaftaranIds, $status, $catatan = null)
    {
        $results = [
            'success' => [],
            'failed' => [],
        ];

        foreach ($pendaftaranIds as $id) {
            try {
                $this->updateStatus($id, $status, $catatan);
                $results['success'][] = $id;
            } catch (\Exception $e) {
                $results['failed'][] = [
                    'id' => $id,
                    'error' => $e->getMessage(),
                ];
            }
        }

        return $results;
    }
}
