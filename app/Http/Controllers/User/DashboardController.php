<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pendaftaran;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $pendaftaran = Pendaftaran::with([
            'pesertaDidik',
            'konfirmasiPemberkasan',
            'pengumumanHasil'
        ])->where('user_id', $user->id)->first();

        // Statistics for user dashboard
        $stats = [
            'status_pendaftaran' => $pendaftaran ? 'Sudah Mendaftar' : 'Belum Mendaftar',
            'status_verifikasi' => $pendaftaran && $pendaftaran->konfirmasiPemberkasan 
                ? $pendaftaran->konfirmasiPemberkasan->status 
                : 'Belum Diverifikasi',
            'status_pengumuman' => $pendaftaran && $pendaftaran->pengumumanHasil 
                ? $pendaftaran->pengumumanHasil->status_seleksi 
                : 'Belum Ada',
            'jenjang' => $pendaftaran ? $pendaftaran->jenjang_pendidikan : '-',
        ];

        return view('user.dashboard', compact('user', 'pendaftaran', 'stats'));
    }
}
