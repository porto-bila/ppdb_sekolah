<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class RegistrationController extends Controller
{
    public function index()
    {
        // Check if user already has registration
        $pendaftaran = \App\Models\Pendaftaran::where('user_id', auth()->id())->first();
        
        if ($pendaftaran) {
            return redirect()->route('user.profile')
                ->with('info', 'Anda sudah melakukan pendaftaran.');
        }
        
        return view('user.registration');
    }
}
