<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PengumumanHasil;
use App\Models\Pendaftaran;
use App\Notifications\AnnouncementPublished;
use Illuminate\Support\Facades\Notification;

class AnnouncementController extends Controller
{
    public function index()
    {
        $pengumuman = PengumumanHasil::with(['pesertaDidik', 'pesertaDidik.pendaftaran'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('admin.announcement.index', compact('pengumuman'));
    }

    public function create()
    {
        return view('admin.announcement.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'pendaftaran_id' => 'required|exists:pendaftaran,id',
            'status_seleksi' => 'required|in:Diterima,Tidak Diterima,Cadangan',
            'tanggal_pengumuman' => 'required|date',
            'keterangan' => 'nullable|string',
        ]);

        // Ambil pendaftaran dengan relasi
        $pendaftaran = Pendaftaran::with(['user', 'pesertaDidik'])->find($request->pendaftaran_id);
        
        if (!$pendaftaran || !$pendaftaran->pesertaDidik) {
            return redirect()->back()->with('error', 'Data peserta tidak ditemukan.');
        }

        $pengumuman = PengumumanHasil::updateOrCreate(
            ['peserta_id' => $pendaftaran->pesertaDidik->id],
            [
                'status_seleksi' => $request->status_seleksi,
                'catatan' => $request->keterangan,
            ]
        );

        // Kirim notifikasi ke user
        if ($pendaftaran->user) {
            $pendaftaran->user->notify(new AnnouncementPublished($pengumuman, $pendaftaran));
        }

        return redirect()->route('admin.announcement.index')->with('success', 'Pengumuman berhasil disimpan dan notifikasi terkirim.');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:csv,txt|max:2048',
        ]);

        try {
            $file = $request->file('file');
            $handle = fopen($file->getRealPath(), 'r');
            
            // Skip header row
            $header = fgetcsv($handle);
            
            $successCount = 0;
            $errorCount = 0;
            $errorDetails = [];
            $rowNumber = 1; // Start from 1 
            
            while (($row = fgetcsv($handle)) !== false) {
                $rowNumber++;
                
                // Skip empty rows (starting )
                if (empty($row[0]) || str_starts_with(trim($row[0]), '#')) {
                    continue;
                }
                
                try {
                    $noPeserta = trim($row[0]);
                    
                    // Find pendaftaran by no_peserta
                    $pendaftaran = Pendaftaran::where('no_peserta', $noPeserta)->first();
                    
                    if (!$pendaftaran) {
                        $errorCount++;
                        $errorDetails[] = "Baris {$rowNumber}: No. Peserta '{$noPeserta}' tidak ditemukan";
                        continue;
                    }
                    
                    // Get peserta_id
                    $pesertaId = $pendaftaran->pesertaDidik?->id;
                    
                    if (!$pesertaId) {
                        $errorCount++;
                        $errorDetails[] = "Baris {$rowNumber}: Data peserta didik untuk '{$noPeserta}' tidak lengkap";
                        continue;
                    }
                    
                    // Validate status_seleksi
                    $statusSeleksi = trim($row[1] ?? 'Diterima');
                    if (!in_array($statusSeleksi, ['Diterima', 'Tidak Diterima', 'Cadangan'])) {
                        $errorCount++;
                        $errorDetails[] = "Baris {$rowNumber}: Status seleksi '{$statusSeleksi}' tidak valid";
                        continue;
                    }
                    
                    // Create or update pengumuman
                    $pengumuman = PengumumanHasil::updateOrCreate(
                        ['peserta_id' => $pesertaId],
                        [
                            'status_seleksi' => $statusSeleksi,
                            'catatan' => $row[2] ?? null,
                        ]
                    );
                    
                    // Kirim notifikasi ke user
                    if ($pendaftaran->user) {
                        $pendaftaran->user->notify(new AnnouncementPublished($pengumuman, $pendaftaran));
                    }
                    
                    $successCount++;
                } catch (\Exception $e) {
                    $errorCount++;
                    $errorDetails[] = "Baris {$rowNumber}: {$e->getMessage()}";
                }
            }
            
            fclose($handle);
            
            $message = "Import selesai: {$successCount} berhasil";
            if ($errorCount > 0) {
                $message .= ", {$errorCount} gagal";
                
                // Show first 5 errors
                if (count($errorDetails) > 0) {
                    $message .= "\n\nDetail error (5 pertama):\n";
                    $message .= implode("\n", array_slice($errorDetails, 0, 5));
                    
                    if (count($errorDetails) > 5) {
                        $message .= "\n... dan " . (count($errorDetails) - 5) . " error lainnya";
                    }
                }
            }

            if ($successCount > 0) {
                return redirect()->back()->with('success', $message);
            } else {
                return redirect()->back()->with('error', $message);
            }
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal import data: ' . $e->getMessage());
        }
    }

    public function downloadTemplate()
    {
        // Get ALL pendaftar yang sudah diverifikasi
        $verifiedRegistrations = Pendaftaran::with(['pesertaDidik', 'konfirmasiPemberkasan'])
            ->whereHas('konfirmasiPemberkasan', function($q) {
                $q->where('status', 'Terverifikasi');
            })
            ->get();
        
        $filename = 'template_pengumuman_' . date('Ymd_His') . '.csv';
        
        // Create CSV content with comma delimiter (standard)
        $csv = [];
        
        // Petunjuk pengisian
        $csv[] = "# PETUNJUK PENGISIAN:";
        $csv[] = "# 1. Kolom status_seleksi HARUS diisi dengan salah satu: Diterima, Cadangan, Tidak Diterima";
        $csv[] = "# 2. Huruf besar/kecil harus PERSIS sama (contoh: Diterima bukan diterima atau DITERIMA)";
        $csv[] = "# 3. Kolom catatan boleh kosong atau diisi keterangan tambahan";
        $csv[] = "# 4. HAPUS semua baris yang diawali tanda # sebelum import";
        $csv[] = "# 5. Template ini berisi SEMUA pendaftar yang SUDAH TERVERIFIKASI";
        $csv[] = "#";
        
        // Header
        $csv[] = "no_peserta,status_seleksi,catatan";
        
        // Data pendaftar terverifikasi
        if ($verifiedRegistrations->count() > 0) {
            foreach ($verifiedRegistrations as $pendaftaran) {
                $csv[] = $pendaftaran->no_peserta . ",,";  // Kosongkan status dan catatan
            }
        } else {
            // Sample data if no verified registrations
            $csv[] = '20250001,Diterima,Selamat! Anda diterima sebagai siswa baru';
            $csv[] = '20250002,Cadangan,Anda masuk daftar cadangan';
            $csv[] = '20250003,Tidak Diterima,Mohon maaf Anda belum diterima tahun ini';
        }
        
        $content = implode("\n", $csv);
        
        return response($content)
            ->header('Content-Type', 'text/csv; charset=UTF-8')
            ->header('Content-Disposition', "attachment; filename=\"{$filename}\"");
    }
}

