<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Pendaftaran;
use App\Models\PesertaDidik;
use App\Models\DataPeriodik;
use App\Models\OrangTua;
use App\Models\WaliMurid;
use App\Models\BerkasPeserta;
use App\Models\RelasiId;
use App\Models\KonfirmasiPemberkasan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Notifications\RegistrationSuccess;

class RegistrationWizard extends Component
{
    use WithFileUploads;

    public $currentStep = 1;
    public $totalSteps = 6;

    // Step 1: Data Pendaftaran
    public $jenjang_pendidikan;
    public $jenis_pendaftaran;
    public $ijazah_pendidikan;
    public $foto_peserta;
    public $catatan_pendaftaran;

    // Step 2: Data Peserta Didik
    public $nama_lengkap;
    public $jenis_kelamin;
    public $nomer_nisn;
    public $nomer_nik;
    public $tempat_lahir;
    public $tanggal_lahir;
    public $agama = 'Islam';
    public $alamat_lengkap;
    public $rt;
    public $rw;
    public $nama_dusun;
    public $nama_kelurahan;
    public $kecamatan;
    public $kabupaten;
    public $provinsi;
    public $kode_pos;
    public $nama_asal_sekolah;
    public $tempat_tinggal;
    public $moda_transportasi;
    public $nomor_telepon;

    // Step 3: Data Periodik
    public $tinggi_badan;
    public $berat_badan;
    public $jumlah_saudara_kandung = 0;
    public $anak_ke = 1;
    public $jarak_tempuh_sekolah;
    public $waktu_tempuh_sekolah;

    // Step 4: Data Orang Tua - Ayah
    public $nama_ayah;
    public $nik_ayah;
    public $tanggal_lahir_ayah;
    public $tempat_lahir_ayah;
    public $pendidikan_ayah;
    public $pekerjaan_ayah;
    public $penghasilan_ayah;
    public $telepon_ayah;
    public $email_ayah;

    // Step 4: Data Orang Tua - Ibu
    public $nama_ibu;
    public $nik_ibu;
    public $tanggal_lahir_ibu;
    public $tempat_lahir_ibu;
    public $pendidikan_ibu;
    public $pekerjaan_ibu;
    public $penghasilan_ibu;
    public $telepon_ibu;
    public $email_ibu;

    // Step 5: Data Wali (Optional)
    public $nama_wali_murid;
    public $nik_wali_murid;
    public $tanggal_lahir_wali;
    public $tempat_lahir_wali;
    public $pendidikan_wali;
    public $pekerjaan_wali;
    public $penghasilan_wali;
    public $telepon_wali;
    public $email_wali;

    // Step 6: Upload Berkas
    public $akta_kelahiran;
    public $kartu_nisn;
    public $kartu_keluarga;
    public $ktp_ortu;
    public $ijazah;
    public $rapor;
    public $pas_foto;
    public $surat_mutasi_pindah;
    public $bukti_pembayaran;

    public function mount()
    {
        // Check if user already has registration
        $existingPendaftaran = Pendaftaran::where('user_id', Auth::id())->first();
        Log::info('RegistrationWizard mount', [
            'user_id' => Auth::id(),
            'has_existing' => $existingPendaftaran ? true : false
        ]);
        
        if ($existingPendaftaran) {
            Log::info('Redirecting to profile - user already registered');
            $this->redirectRoute('user.profile');
        }
    }

    public function handleSubmit()
    {
        Log::info('handleSubmit called', [
            'currentStep' => $this->currentStep,
            'totalSteps' => $this->totalSteps
        ]);
        
        if ($this->currentStep === $this->totalSteps) {
            // Last step - submit the form
            return $this->submit();
        } else {
            // Not last step - go to next
            $this->nextStep();
        }
    }

    public function nextStep()
    {
        Log::info('nextStep called', ['currentStep' => $this->currentStep]);
        
        $this->validateCurrentStep();
        
        if ($this->currentStep < $this->totalSteps) {
            $this->currentStep++;
            Log::info('Moved to next step', ['newStep' => $this->currentStep]);
        }
    }

    public function previousStep()
    {
        if ($this->currentStep > 1) {
            $this->currentStep--;
        }
    }

    public function goToStep($step)
    {
        if ($step >= 1 && $step <= $this->totalSteps && $step <= $this->currentStep) {
            $this->currentStep = $step;
        }
    }

    protected function validateCurrentStep()
    {
        // Step 5 (Wali) dan Step 6 (Upload) tidak perlu validasi
        if ($this->currentStep == 5 || $this->currentStep == 6) {
            return; // Skip validation
        }

        $rules = [];

        switch ($this->currentStep) {
            case 1:
                $rules = [
                    'jenjang_pendidikan' => 'required|in:SMP,SMA',
                    'jenis_pendaftaran' => 'required|in:Baru,Pindahan',
                    'ijazah_pendidikan' => 'required|in:SMP FORMAL,SMA FORMAL,PAKET B,PAKET C',
                ];
                break;
            case 2:
                $rules = [
                    'nama_lengkap' => 'required|string|max:255',
                    'jenis_kelamin' => 'required|in:ikhwan,akhwat',
                    'nomer_nik' => 'required|string|max:20',
                    'tempat_lahir' => 'required|string|max:100',
                    'tanggal_lahir' => 'required|date',
                    'alamat_lengkap' => 'required|string',
                    'rt' => 'required|string|max:5',
                    'rw' => 'required|string|max:5',
                    'nama_kelurahan' => 'required|string|max:100',
                    'kecamatan' => 'required|string|max:100',
                    'kabupaten' => 'required|string|max:100',
                    'provinsi' => 'required|string|max:100',
                    'nama_asal_sekolah' => 'required|string|max:255',
                    'tempat_tinggal' => 'required',
                    'moda_transportasi' => 'required',
                    'nomor_telepon' => 'required|string|max:20',
                ];
                break;
            case 3:
                $rules = [
                    'anak_ke' => 'required|integer|min:1',
                ];
                break;
            case 4:
                $rules = [
                    'nama_ayah' => 'required|string|max:255',
                    'nik_ayah' => 'required|string|max:20',
                    'tanggal_lahir_ayah' => 'required|date',
                    'tempat_lahir_ayah' => 'required|string|max:100',
                    'pendidikan_ayah' => 'required',
                    'pekerjaan_ayah' => 'required',
                    'penghasilan_ayah' => 'required',
                    'telepon_ayah' => 'required|string|max:20',
                    'nama_ibu' => 'required|string|max:255',
                    'nik_ibu' => 'required|string|max:20',
                    'tanggal_lahir_ibu' => 'required|date',
                    'tempat_lahir_ibu' => 'required|string|max:100',
                    'pendidikan_ibu' => 'required',
                    'pekerjaan_ibu' => 'required',
                    'penghasilan_ibu' => 'required',
                    'telepon_ibu' => 'required|string|max:20',
                ];
                break;
        }

        // Validate if rules exist
        if (!empty($rules)) {
            $this->validate($rules);
        }
    }

    public function submit()
    {
        Log::info('submit() method called', [
            'user_id' => Auth::id(),
            'currentStep' => $this->currentStep
        ]);
        
        $this->validateCurrentStep();

        try {
            Log::info('Starting DB transaction');
            DB::beginTransaction();

            // Step 1: Create Pendaftaran
            $pendaftaran = Pendaftaran::create([
                'user_id' => Auth::id(),
                'no_peserta' => Pendaftaran::generateNomorPeserta(),
                'jenjang_pendidikan' => $this->jenjang_pendidikan,
                'jenis_pendaftaran' => $this->jenis_pendaftaran,
                'ijazah_pendidikan' => $this->ijazah_pendidikan,
                'catatan' => $this->catatan_pendaftaran,
            ]);

            // Step 2: Create Peserta Didik
            $pesertaDidik = PesertaDidik::create([
                'pendaftaran_id' => $pendaftaran->id,
                'nama_lengkap' => $this->nama_lengkap,
                'jenis_kelamin' => $this->jenis_kelamin,
                'nomer_nisn' => $this->nomer_nisn,
                'nomer_nik' => $this->nomer_nik,
                'tempat_lahir' => $this->tempat_lahir,
                'tanggal_lahir' => $this->tanggal_lahir,
                'agama' => $this->agama,
                'alamat_lengkap' => $this->alamat_lengkap,
                'rt' => $this->rt,
                'rw' => $this->rw,
                'nama_dusun' => $this->nama_dusun,
                'nama_kelurahan' => $this->nama_kelurahan,
                'kecamatan' => $this->kecamatan,
                'kabupaten' => $this->kabupaten,
                'provinsi' => $this->provinsi,
                'kode_pos' => $this->kode_pos,
                'nama_asal_sekolah' => $this->nama_asal_sekolah,
                'tempat_tinggal' => $this->tempat_tinggal,
                'moda_transportasi' => $this->moda_transportasi,
                'nomor_telepon' => $this->nomor_telepon,
            ]);

            // Step 3: Create Data Periodik
            $dataPeriodik = DataPeriodik::create([
                'peserta_id' => $pesertaDidik->id,
                'tinggi_badan' => $this->tinggi_badan,
                'berat_badan' => $this->berat_badan,
                'jumlah_saudara_kandung' => $this->jumlah_saudara_kandung,
                'anak_ke' => $this->anak_ke,
                'jarak_tempuh_sekolah' => $this->jarak_tempuh_sekolah,
                'waktu_tempuh_sekolah' => $this->waktu_tempuh_sekolah,
            ]);

            // Step 4: Create Orang Tua
            $orangTua = OrangTua::create([
                'peserta_id' => $pesertaDidik->id,
                'nama_ayah' => $this->nama_ayah,
                'nik_ayah' => $this->nik_ayah,
                'tanggal_lahir_ayah' => $this->tanggal_lahir_ayah,
                'tempat_lahir_ayah' => $this->tempat_lahir_ayah,
                'pendidikan_ayah' => $this->pendidikan_ayah,
                'pekerjaan_ayah' => $this->pekerjaan_ayah,
                'penghasilan_ayah' => $this->penghasilan_ayah,
                'telepon_ayah' => $this->telepon_ayah,
                'email_ayah' => $this->email_ayah,
                'nama_ibu' => $this->nama_ibu,
                'nik_ibu' => $this->nik_ibu,
                'tanggal_lahir_ibu' => $this->tanggal_lahir_ibu,
                'tempat_lahir_ibu' => $this->tempat_lahir_ibu,
                'pendidikan_ibu' => $this->pendidikan_ibu,
                'pekerjaan_ibu' => $this->pekerjaan_ibu,
                'penghasilan_ibu' => $this->penghasilan_ibu,
                'telepon_ibu' => $this->telepon_ibu,
                'email_ibu' => $this->email_ibu,
            ]);

            // Step 5: Create Wali Murid (only if data provided)
            $waliMurid = null;
            if ($this->nama_wali_murid || $this->nik_wali_murid) {
                $waliMurid = WaliMurid::create([
                    'peserta_id' => $pesertaDidik->id,
                    'nama_wali_murid' => $this->nama_wali_murid,
                    'nik_wali_murid' => $this->nik_wali_murid,
                    'tanggal_lahir_wali' => $this->tanggal_lahir_wali,
                    'tempat_lahir_wali' => $this->tempat_lahir_wali,
                    'pendidikan_wali' => $this->pendidikan_wali,
                    'pekerjaan_wali' => $this->pekerjaan_wali,
                    'penghasilan_wali' => $this->penghasilan_wali,
                    'telepon_wali' => $this->telepon_wali,
                    'email_wali' => $this->email_wali,
                ]);
            }

            // Step 6: Handle File Uploads
            $berkasPaths = [];
            if ($this->akta_kelahiran) {
                $berkasPaths['akta_kelahiran'] = $this->akta_kelahiran->store('berkas/akta', 'public');
            }
            if ($this->kartu_nisn) {
                $berkasPaths['kartu_nisn'] = $this->kartu_nisn->store('berkas/nisn', 'public');
            }
            if ($this->kartu_keluarga) {
                $berkasPaths['kartu_keluarga'] = $this->kartu_keluarga->store('berkas/kk', 'public');
            }
            if ($this->ktp_ortu) {
                $berkasPaths['ktp_ortu'] = $this->ktp_ortu->store('berkas/ktp', 'public');
            }
            if ($this->ijazah) {
                $berkasPaths['ijazah'] = $this->ijazah->store('berkas/ijazah', 'public');
            }
            if ($this->rapor) {
                $berkasPaths['rapor'] = $this->rapor->store('berkas/rapor', 'public');
            }
            if ($this->pas_foto) {
                $berkasPaths['pas_foto'] = $this->pas_foto->store('berkas/foto', 'public');
            }
            if ($this->surat_mutasi_pindah && $this->jenis_pendaftaran === 'Pindahan') {
                $berkasPaths['surat_mutasi_pindah'] = $this->surat_mutasi_pindah->store('berkas/mutasi', 'public');
            }
            if ($this->bukti_pembayaran && $this->jenis_pendaftaran === 'Pembayaran') {
                $berkasPaths['bukti_pembayaran'] = $this->bukti_pembayaran->store('berkas/pembayaran', 'public');
            }

            $berkasPeserta = BerkasPeserta::create([
                'peserta_id' => $pesertaDidik->id,
                ...$berkasPaths
            ]);

            // Create Relasi ID
            $relasiId = RelasiId::create([
                'user_id' => Auth::id(),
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

            Log::info('Registration successful', [
                'user_id' => Auth::id(),
                'no_peserta' => $pendaftaran->no_peserta,
                'pendaftaran_id' => $pendaftaran->id
            ]);

            // Send notification
            Auth::user()->notify(new RegistrationSuccess($pendaftaran));

            // Flash success message
            session()->flash('success', 'Pendaftaran berhasil disimpan dengan No. Peserta: ' . $pendaftaran->no_peserta);
            
            // Dispatch JavaScript redirect event as backup
            $this->dispatch('registration-complete', 
                noPeserta: $pendaftaran->no_peserta,
                redirectUrl: route('user.profile')
            );
            
            Log::info('Redirecting to profile page');
            
            // Redirect directly to profile page
            return redirect()->route('user.profile');

        } catch (\Exception $e) {
            DB::rollBack();
            
            $errorMsg = 'Terjadi kesalahan: ' . $e->getMessage();
            Log::error('Registration error', [
                'user_id' => Auth::id(),
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);
            
            session()->flash('error', $errorMsg);
            
            // Dispatch error event to show in UI
            $this->dispatch('registration-error', message: $errorMsg);
        }
    }

    public function render()
    {
        return view('livewire.registration-wizard');
    }
}
