<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PengumumanHasil;
use App\Models\Pendaftaran;

class AnnouncementController extends Controller
{
    public function index()
    {
        $pendaftaran = Pendaftaran::where('user_id', auth()->id())->first();
        $pengumuman = null;

        if ($pendaftaran && $pendaftaran->pesertaDidik) {
            $pengumuman = PengumumanHasil::where('peserta_id', $pendaftaran->pesertaDidik->id)->first();
        }

        return view('user.announcement', compact('pendaftaran', 'pengumuman'));
    }

    public function check(Request $request)
    {
        $request->validate([
            'no_peserta' => 'required|string',
        ]);

        $pendaftaran = Pendaftaran::where('no_peserta', $request->no_peserta)->first();
        
        if (!$pendaftaran) {
            return back()->with('error', 'Nomor peserta tidak ditemukan.');
        }

        if (!$pendaftaran->pesertaDidik) {
            return back()->with('error', 'Data peserta tidak lengkap.');
        }

        $pengumuman = PengumumanHasil::where('peserta_id', $pendaftaran->pesertaDidik->id)->first();

        if (!$pengumuman) {
            return back()->with('info', 'Pengumuman untuk nomor peserta ' . $request->no_peserta . ' belum tersedia.');
        }

        return view('user.announcement-result', compact('pendaftaran', 'pengumuman'));
    }
}

