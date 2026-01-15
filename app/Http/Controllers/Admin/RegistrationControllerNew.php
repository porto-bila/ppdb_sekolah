<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pendaftaran;
use App\Exports\RegistrationExport;
use Maatwebsite\Excel\Facades\Excel;
use App\Services\VerificationService;

class RegistrationController extends Controller
{
    protected $verificationService;

    public function __construct(VerificationService $verificationService)
    {
        $this->verificationService = $verificationService;
    }

    public function index()
    {
        return view('admin.registration.index');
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

    public function export(Request $request)
    {
        $filters = $request->only(['jenjang', 'status', 'search']);
        
        return Excel::download(
            new RegistrationExport($filters),
            'data-pendaftaran-' . date('Y-m-d') . '.xlsx'
        );
    }
}
