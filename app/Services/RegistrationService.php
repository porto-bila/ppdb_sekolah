<?php

namespace App\Services;

use App\Models\Pendaftaran;
use App\Models\PesertaDidik;
use App\Models\DataPeriodik;
use App\Models\OrangTua;
use App\Models\WaliMurid;
use App\Models\BerkasPeserta;
use App\Models\RelasiId;
use App\Models\KonfirmasiPemberkasan;
use App\Notifications\RegistrationSuccess;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class RegistrationService
{
    /**
     * Create a new registration with all related data.
     *
     * @param array $data
     * @param \App\Models\User $user
     * @return \App\Models\Pendaftaran
     * @throws \Exception
     */
    public function createRegistration(array $data, $user)
    {
        try {
            DB::beginTransaction();

            // Create Pendaftaran
            $pendaftaran = Pendaftaran::create([
                'user_id' => $user->id,
                'no_peserta' => Pendaftaran::generateNomorPeserta(),
                'jenjang_pendidikan' => $data['jenjang_pendidikan'],
                'jenis_pendaftaran' => $data['jenis_pendaftaran'],
                'ijazah_pendidikan' => $data['ijazah_pendidikan'],
                'catatan' => $data['catatan_pendaftaran'] ?? null,
            ]);

            // Create Peserta Didik
            $pesertaDidik = $this->createPesertaDidik($pendaftaran->id, $data);

            // Create Data Periodik
            $dataPeriodik = $this->createDataPeriodik($pesertaDidik->id, $data);

            // Create Orang Tua
            $orangTua = $this->createOrangTua($pesertaDidik->id, $data);

            // Create Wali (optional)
            $waliMurid = $this->createWali($pesertaDidik->id, $data);

            // Upload and Create Berkas
            $berkasPeserta = $this->uploadBerkas($pesertaDidik->id, $data);

            // Create Relasi ID
            $relasiId = RelasiId::create([
                'user_id' => $user->id,
                'pendaftaran_id' => $pendaftaran->id,
                'peserta_id' => $pesertaDidik->id,
                'data_periodik_id' => $dataPeriodik->id,
                'orang_tua_id' => $orangTua->id,
                'wali_id' => $waliMurid ? $waliMurid->id : null,
                'berkas_id' => $berkasPeserta->id,
            ]);

            // Create Konfirmasi Pemberkasan
            KonfirmasiPemberkasan::create([
                'referensi_id' => $relasiId->id,
                'status' => 'Menunggu Verifikasi',
            ]);

            DB::commit();

            // Send notification
            $user->notify(new RegistrationSuccess($pendaftaran));

            return $pendaftaran;

        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Create peserta didik record.
     */
    protected function createPesertaDidik($pendaftaranId, array $data)
    {
        return PesertaDidik::create([
            'pendaftaran_id' => $pendaftaranId,
            'nama_lengkap' => $data['nama_lengkap'],
            'jenis_kelamin' => $data['jenis_kelamin'],
            'nomer_nisn' => $data['nomer_nisn'],
            'nomer_nik' => $data['nomer_nik'],
            'tempat_lahir' => $data['tempat_lahir'],
            'tanggal_lahir' => $data['tanggal_lahir'],
            'agama' => $data['agama'],
            'alamat_lengkap' => $data['alamat_lengkap'],
            'rt' => $data['rt'],
            'rw' => $data['rw'],
            'nama_dusun' => $data['nama_dusun'] ?? null,
            'nama_kelurahan' => $data['nama_kelurahan'],
            'kecamatan' => $data['kecamatan'],
            'kabupaten' => $data['kabupaten'],
            'provinsi' => $data['provinsi'],
            'kode_pos' => $data['kode_pos'],
            'nama_asal_sekolah' => $data['nama_asal_sekolah'],
            'tempat_tinggal' => $data['tempat_tinggal'],
            'moda_transportasi' => $data['moda_transportasi'],
            'anak_ke' => $data['anak_ke'],
        ]);
    }

    /**
     * Create data periodik record.
     */
    protected function createDataPeriodik($pesertaId, array $data)
    {
        return DataPeriodik::create([
            'peserta_id' => $pesertaId,
            'tinggi_badan' => $data['tinggi_badan'],
            'berat_badan' => $data['berat_badan'],
            'lingkar_kepala' => $data['lingkar_kepala'],
            'jarak_rumah_kesekolah' => $data['jarak_rumah_kesekolah'],
            'waktu_tempuh_kesekolah' => $data['waktu_tempuh_kesekolah'],
            'jumlah_saudara_kandung' => $data['jumlah_saudara_kandung'],
        ]);
    }

    /**
     * Create orang tua record.
     */
    protected function createOrangTua($pesertaId, array $data)
    {
        return OrangTua::create([
            'peserta_id' => $pesertaId,
            'nama_ayah' => $data['nama_ayah'],
            'nik_ayah' => $data['nik_ayah'],
            'tahun_lahir_ayah' => $data['tahun_lahir_ayah'],
            'pendidikan_ayah' => $data['pendidikan_ayah'],
            'pekerjaan_ayah' => $data['pekerjaan_ayah'],
            'penghasilan_ayah' => $data['penghasilan_ayah'],
            'telepon_ayah' => $data['telepon_ayah'],
            'nama_ibu' => $data['nama_ibu'],
            'nik_ibu' => $data['nik_ibu'],
            'tahun_lahir_ibu' => $data['tahun_lahir_ibu'],
            'pendidikan_ibu' => $data['pendidikan_ibu'],
            'pekerjaan_ibu' => $data['pekerjaan_ibu'],
            'penghasilan_ibu' => $data['penghasilan_ibu'],
            'telepon_ibu' => $data['telepon_ibu'],
        ]);
    }

    /**
     * Create wali record (optional).
     */
    protected function createWali($pesertaId, array $data)
    {
        // Only create wali record if data is provided
        if (empty($data['nama_wali']) && empty($data['nik_wali'])) {
            return null;
        }

        return WaliMurid::create([
            'peserta_id' => $pesertaId,
            'nama_wali' => $data['nama_wali'] ?? null,
            'nik_wali' => $data['nik_wali'] ?? null,
            'tahun_lahir_wali' => $data['tahun_lahir_wali'] ?? null,
            'pendidikan_wali' => $data['pendidikan_wali'] ?? null,
            'pekerjaan_wali' => $data['pekerjaan_wali'] ?? null,
            'penghasilan_wali' => $data['penghasilan_wali'] ?? null,
            'telepon_wali' => $data['telepon_wali'] ?? null,
        ]);
    }

    /**
     * Upload berkas files and create record.
     */
    protected function uploadBerkas($pesertaId, array $data)
    {
        $berkasPaths = [];

        // Upload each file if exists
        if (isset($data['kartu_keluarga']) && $data['kartu_keluarga']) {
            $berkasPaths['kartu_keluarga'] = $data['kartu_keluarga']->store('berkas/kartu_keluarga', 'public');
        }

        if (isset($data['akta_kelahiran']) && $data['akta_kelahiran']) {
            $berkasPaths['akta_kelahiran'] = $data['akta_kelahiran']->store('berkas/akta_kelahiran', 'public');
        }

        if (isset($data['ijazah']) && $data['ijazah']) {
            $berkasPaths['ijazah'] = $data['ijazah']->store('berkas/ijazah', 'public');
        }

        if (isset($data['surat_pernyataan_calonpesertadidik']) && $data['surat_pernyataan_calonpesertadidik']) {
            $berkasPaths['surat_pernyataan_calonpesertadidik'] = $data['surat_pernyataan_calonpesertadidik']->store('berkas/surat_pernyataan', 'public');
        }

        if (isset($data['foto']) && $data['foto']) {
            $berkasPaths['foto'] = $data['foto']->store('berkas/foto', 'public');
        }

        return BerkasPeserta::create([
            'peserta_id' => $pesertaId,
            ...$berkasPaths
        ]);
    }

    /**
     * Get registration statistics.
     */
    public function getStatistics()
    {
        return [
            'total' => Pendaftaran::count(),
            'by_jenjang' => Pendaftaran::selectRaw('jenjang_pendidikan as jenjang, count(*) as jumlah')
                ->groupBy('jenjang_pendidikan')
                ->get(),
            'by_status' => KonfirmasiPemberkasan::selectRaw('status, count(*) as jumlah')
                ->groupBy('status')
                ->get(),
            'recent' => Pendaftaran::with('pesertaDidik')
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get(),
        ];
    }

    /**
     * Get registrations with filters.
     */
    public function getRegistrations($filters = [])
    {
        $query = Pendaftaran::with(['pesertaDidik', 'konfirmasiPemberkasan']);

        if (isset($filters['jenjang']) && $filters['jenjang'] !== '') {
            $query->where('jenjang_pendidikan', $filters['jenjang']);
        }

        if (isset($filters['status']) && $filters['status'] !== '') {
            $query->whereHas('konfirmasiPemberkasan', function($q) use ($filters) {
                $q->where('status', $filters['status']);
            });
        }

        if (isset($filters['search']) && $filters['search'] !== '') {
            $search = $filters['search'];
            $query->where(function($q) use ($search) {
                $q->where('no_peserta', 'like', "%{$search}%")
                  ->orWhereHas('pesertaDidik', function($q2) use ($search) {
                      $q2->where('nama_lengkap', 'like', "%{$search}%")
                         ->orWhere('nomer_nik', 'like', "%{$search}%");
                  });
            });
        }

        return $query;
    }
}
