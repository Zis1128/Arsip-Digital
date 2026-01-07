<?php

use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('welcome');
});



// QR Code Routes - Use Filament Auth
Route::middleware(['web'])->group(function () {
    
    // View QR Code Image (Public - no auth required)
    Route::get('/qr/{model}/{id}', function ($model, $id) {
        $modelClass = match($model) {
            'surat-masuk' => \App\Models\SuratMasuk::class,
            'surat-keluar' => \App\Models\SuratKeluar::class,
            'arsip-dokumen' => \App\Models\ArsipDokumen::class,
            default => abort(404),
        };
        
        $record = $modelClass::findOrFail($id);
        $qrPath = $record->getQrCodeUrl();
        
        if (!$qrPath) {
            abort(404, 'QR Code not found');
        }
        
        // Get file from storage
        $filename = $record->getQrCodeFilename();
        $path = storage_path('app/public/qrcodes/' . $filename);
        
        if (!file_exists($path)) {
            abort(404, 'QR Code file not found');
        }
        
        return response()->file($path);
    })->name('qr.view');
    
    // Download QR Label PDF (Requires Filament Auth)
    Route::get('/download/qr-label/{model}/{id}', function ($model, $id) {
        // Check if user is authenticated with Filament
        if (!auth()->guard('web')->check()) {
            return redirect('/admin/login');
        }
        
        $modelClass = match($model) {
            'surat-masuk' => \App\Models\SuratMasuk::class,
            'surat-keluar' => \App\Models\SuratKeluar::class,
            'arsip-dokumen' => \App\Models\ArsipDokumen::class,
            default => abort(404, 'Model not found'),
        };
        
        $record = $modelClass::findOrFail($id);
        
        // Check if QR exists
        if (!$record->getQrCodeUrl()) {
            abort(404, 'QR Code belum di-generate');
        }
        
        return $record->downloadQrCodeLabel();
    })->name('download.qr.label');
});

// Redirect root to Filament admin
Route::get('/', function () {
    return redirect('/admin');
});