<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class FileController extends Controller
{
    /**
     * Serve file dari storage with authentication check
     */
    public function show($path)
    {
        // Decode  path
        $filePath = base64_decode($path);
        
        // Check if file exists
        if (!Storage::disk('public')->exists($filePath)) {
            abort(404, 'File tidak ditemukan');
        }
        
        // Get file path
        $fullPath = Storage::disk('public')->path($filePath);
        
        // Get mime type
        $mimeType = mime_content_type($fullPath);
        
        // Stream file
        return response()->file($fullPath, [
            'Content-Type' => $mimeType,
        ]);
    }
}
