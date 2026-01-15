<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\RegistrationService;
use App\Services\VerificationService;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    protected $registrationService;
    protected $verificationService;

    public function __construct(
        RegistrationService $registrationService,
        VerificationService $verificationService
    ) {
        $this->registrationService = $registrationService;
        $this->verificationService = $verificationService;
    }

    /**
     * Display admin dashboard.
     */
    public function index(): View
    {
        // Get statistics dri services
        $registrationStats = $this->registrationService->getStatistics();
        $verificationStats = $this->verificationService->getStatistics();

        $stats = [
            'total_pendaftar' => $registrationStats['total'],
            'total_user' => User::where('role', 'user')->count(),
            'menunggu_verifikasi' => $verificationStats['menunggu'],
            'sudah_diverifikasi' => $verificationStats['terverifikasi'],
        ];

        // Get recent registrations
        $pendaftaranTerbaru = $registrationStats['recent'];

        // Get statistics  jenjang
        $statistikJenjang = $registrationStats['by_jenjang'];
        
        // Get statistics by jenjang for chart (timeline data - last 7 days)
        $chartData = \App\Models\Pendaftaran::selectRaw('DATE(created_at) as date, jenjang_pendidikan, COUNT(*) as total')
            ->where('created_at', '>=', now()->subDays(6))
            ->groupBy('date', 'jenjang_pendidikan')
            ->orderBy('date')
            ->get();
        
        // Prepare data chart
        $dates = [];
        for ($i = 6; $i >= 0; $i--) {
            $dates[] = now()->subDays($i)->format('Y-m-d');
        }
        
        // Get jenjang exist
        $allJenjang = \App\Models\Pendaftaran::distinct()
            ->pluck('jenjang_pendidikan')
            ->toArray();
        
        // Initialize datasets each jenjang
        $datasets = [];
        foreach ($allJenjang as $jenjang) {
            $data = [];
            foreach ($dates as $date) {
                $found = $chartData->where('date', $date)
                    ->where('jenjang_pendidikan', $jenjang)
                    ->first();
                $data[] = $found ? $found->total : 0;
            }
            $datasets[] = [
                'label' => $jenjang,
                'data' => $data,
            ];
        }
        
        // Format dates for display
        $labels = array_map(function($date) {
            return \Carbon\Carbon::parse($date)->format('d M');
        }, $dates);

        return view('admin.dashboard', compact(
            'stats', 
            'pendaftaranTerbaru', 
            'statistikJenjang',
            'labels',
            'datasets'
        ));
    }
}

