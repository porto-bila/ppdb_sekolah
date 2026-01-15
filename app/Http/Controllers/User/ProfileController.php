<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pendaftaran;
use Illuminate\Support\Facades\Log;

class ProfileController extends Controller
{
    public function index()
    {
        $pendaftaran = Pendaftaran::where('user_id', auth()->id())
            ->with(['pesertaDidik', 'konfirmasiPemberkasan'])
            ->first();
        
        // Log for debugging
        Log::info('Profile accessed', [
            'user_id' => auth()->id(),
            'has_pendaftaran' => $pendaftaran ? true : false
        ]);
        
        return view('user.profile', compact('pendaftaran'));
    }
}
