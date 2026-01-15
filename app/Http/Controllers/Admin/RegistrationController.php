<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pendaftaran;
use App\Exports\RegistrationExport;
use App\Services\VerificationService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class RegistrationController extends Controller
{
    protected $verificationService;

    public function __construct(VerificationService $verificationService)
    {
        $this->verificationService = $verificationService;
    }

    public function index(Request $request)
    {
        $search = $request->get('search', '');
        $filterJenjang = $request->get('filterJenjang', '');
        $filterStatus = $request->get('filterStatus', '');
        $sortField = $request->get('sortField', 'created_at');
        
        $query = Pendaftaran::with(['pesertaDidik', 'konfirmasiPemberkasan.relasiId', 'user']);

        // Search
        if (!empty($search)) {
            $query->where(function($q) use ($search) {
                $q->where('no_peserta', 'like', '%' . $search . '%')
                  ->orWhereHas('pesertaDidik', function($q2) use ($search) {
                      $q2->where('nama_lengkap', 'like', '%' . $search . '%')
                         ->orWhere('nomer_nik', 'like', '%' . $search . '%');
                  })
                  ->orWhereHas('user', function($q3) use ($search) {
                      $q3->where('nama', 'like', '%' . $search . '%');
                  });
            });
        }

        // Filter by jenjang
        if (!empty($filterJenjang)) {
            $query->where('jenjang_pendidikan', $filterJenjang);
        }

        // Filter by status
        if (!empty($filterStatus)) {
            $query->whereHas('konfirmasiPemberkasan', function($q) use ($filterStatus) {
                $q->where('status', $filterStatus);
            });
        }

        // Sorting
        if ($sortField === 'nama') {
            $query->leftJoin('peserta_didik', 'pendaftaran.id', '=', 'peserta_didik.pendaftaran_id')
                  ->select('pendaftaran.*')
                  ->orderBy('peserta_didik.nama_lengkap', 'desc');
        } else {
            $query->orderBy($sortField, 'desc');
        }

        $pendaftaran = $query->paginate(10);

        if ($request->ajax()) {
            return view('admin.registration.table', compact('pendaftaran'))->render();
        }

        return view('admin.registration.index', compact('pendaftaran', 'search', 'filterJenjang', 'filterStatus', 'sortField'));
    }

    public function detail($id)
    {
        $details = $this->verificationService->getVerificationDetails($id);
        
        return view('admin.registration.detail', [
            'pendaftaran' => $details['pendaftaran'],
            'konfirmasi' => $details['konfirmasi'],
            'berkas' => $details['berkas'],
            'document_status' => $details['document_status'],
            'can_verify' => $details['can_verify'],
        ]);
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:Menunggu Verifikasi,Terverifikasi,Ditolak',
            'catatan_verifikasi' => 'nullable|string',
        ]);

        try {
            $this->verificationService->updateStatus(
                $id,
                $request->status,
                $request->catatan_verifikasi
            );

            return redirect()->back()->with('success', 'Status verifikasi berhasil diperbarui.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function verify(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:Terverifikasi,Ditolak',
            'catatan' => 'required_if:status,Ditolak|nullable|string',
        ]);

        try {
            $this->verificationService->updateStatus(
                $id,
                $request->status,
                $request->catatan
            );

            $message = $request->status === 'Terverifikasi' 
                ? 'Pendaftaran berhasil diverifikasi.' 
                : 'Pendaftaran ditolak.';

            return redirect()->back()->with('success', $message);
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function export(Request $request)
    {
        $filters = $request->only(['jenjang', 'status', 'search']);
        
        $exporter = new RegistrationExport($filters);
        return $exporter->export();
    }

    public function exportPdf($id)
    {
        $details = $this->verificationService->getVerificationDetails($id);
        $pendaftaran = $details['pendaftaran'];
        
        $data = [
            'pendaftaran' => $pendaftaran,
            'konfirmasi' => $details['konfirmasi'],
            'berkas' => $details['berkas'],
        ];

        $pdf = Pdf::loadView('admin.registration.pdf', $data);
        $pdf->setPaper('A4', 'portrait');
        
        return $pdf->download('detail-pendaftaran-' . $pendaftaran->no_peserta . '.pdf');
    }

    public function destroy($id)
    {
        try {
            $pendaftaran = Pendaftaran::findOrFail($id);
            
            // Hapus berkas file
            if ($pendaftaran->pesertaDidik && $pendaftaran->pesertaDidik->berkasPeserta) {
                $berkas = $pendaftaran->pesertaDidik->berkasPeserta;
                
                // Hapus semua file berkas
                $fileFields = [
                    'akta_kelahiran', 'kartu_nisn', 'kartu_keluarga', 
                    'ktp_ortu', 'ijazah', 'rapor', 'pas_foto', 
                    'surat_mutasi_pindah','bukti_pembayaran','formulir_pendaftaran'
                ];
                
                foreach ($fileFields as $field) {
                    if ($berkas->$field && Storage::disk('public')->exists($berkas->$field)) {
                        Storage::disk('public')->delete($berkas->$field);
                    }
                }
            }
            
            // Hapus pendaftaran (akan menghapus relasi lainnya)
            $pendaftaran->delete();
            
            return redirect()->route('admin.registration.index')
                ->with('success', 'Data pendaftaran berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal menghapus data pendaftaran: ' . $e->getMessage());
        }
    }
}
