<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Models\Pendaftaran;
use App\Models\PesertaDidik;
use Barryvdh\DomPDF\Facade\Pdf;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class RegistrationCardController extends Controller
{
    public function download()
    {
        $pendaftaran = Pendaftaran::where('user_id', auth()->id())->first();
        
        if (!$pendaftaran) {
            return redirect()->route('user.profile')->with('error', 'Data pendaftaran tidak ditemukan.');
        }

        $pesertaDidik = $pendaftaran->pesertaDidik;
        
        if (!$pesertaDidik) {
            return redirect()->route('user.profile')->with('error', 'Data peserta didik tidak lengkap.');
        }

        // Generate QR Code (optional - fallback if imagick not installed)
        $qrCode = null;
        try {
            if (class_exists('Imagick')) {
                $qrCode = base64_encode(QrCode::format('png')->size(200)->generate($pendaftaran->no_peserta));
            }
        } catch (\Exception $e) {
            // QR Code generation failed, continue without it
            Log::warning('QR Code generation failed: ' . $e->getMessage());
        }

        // Get pas foto from berkas_peserta
        $pasFoto = null;
        $berkas = $pesertaDidik->berkasPeserta;
        if ($berkas && $berkas->pas_foto) {
            $fotoPath = storage_path('app/public/' . $berkas->pas_foto);
            if (file_exists($fotoPath)) {
                $imageData = file_get_contents($fotoPath);
                $base64 = base64_encode($imageData);
                $mimeType = mime_content_type($fotoPath);
                $pasFoto = 'data:' . $mimeType . ';base64,' . $base64;
            }
        }

        $data = [
            'pendaftaran' => $pendaftaran,
            'peserta' => $pesertaDidik,
            'qrCode' => $qrCode,
            'pasFoto' => $pasFoto,
        ];

        $pdf = Pdf::loadView('pdf.registration-card', $data);
        $pdf->setPaper('A4', 'portrait');
        
        return $pdf->download('kartu-pendaftaran-' . $pendaftaran->no_peserta . '.pdf');
    }

    public function view()
    {
        $pendaftaran = Pendaftaran::where('user_id', auth()->id())->first();
        
        if (!$pendaftaran) {
            return redirect()->route('user.profile')->with('error', 'Data pendaftaran tidak ditemukan.');
        }

        $pesertaDidik = $pendaftaran->pesertaDidik;
        
        if (!$pesertaDidik) {
            return redirect()->route('user.profile')->with('error', 'Data peserta didik tidak lengkap.');
        }

        // Generate QR Code (optional - fallback if imagick not installed)
        $qrCode = null;
        try {
            if (class_exists('Imagick')) {
                $qrCode = base64_encode(QrCode::format('png')->size(200)->generate($pendaftaran->no_peserta));
            }
        } catch (\Exception $e) {
            // QR Code generation failed, continue without it
            Log::warning('QR Code generation failed: ' . $e->getMessage());
        }

        // Get pas foto from berkas_peserta
        $pasFoto = null;
        $berkas = $pesertaDidik->berkasPeserta;
        if ($berkas && $berkas->pas_foto) {
            $fotoPath = storage_path('app/public/' . $berkas->pas_foto);
            if (file_exists($fotoPath)) {
                $imageData = file_get_contents($fotoPath);
                $base64 = base64_encode($imageData);
                $mimeType = mime_content_type($fotoPath);
                $pasFoto = 'data:' . $mimeType . ';base64,' . $base64;
            }
        }

        $data = [
            'pendaftaran' => $pendaftaran,
            'peserta' => $pesertaDidik,
            'qrCode' => $qrCode,
            'pasFoto' => $pasFoto,
        ];

        return view('pdf.registration-card', $data);
    }
}
