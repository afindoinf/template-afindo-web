<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class PrivateFileController extends Controller
{
    /**
     * Download private file
     */
    public function download(Request $request, string $type, string $filename)
    {
        // Validasi akses user berdasarkan tipe file
        if (!$this->userCanAccessFile($type, $filename)) {
            abort(403, 'Unauthorized access');
        }

        $path = "{$type}/{$filename}";

        $response = downloadPrivateFile($path);

        if (!$response) {
            abort(404, 'File not found');
        }

        return $response;
    }

    /**
     * View/display private file (redirect to temporary URL)
     */
    public function view(Request $request, string $type, string $filename)
    {
        // Validasi akses user
        if (!$this->userCanAccessFile($type, $filename)) {
            abort(403, 'Unauthorized access');
        }

        $path = "{$type}/{$filename}";

        // Generate temporary URL valid for 30 minutes
        $url = getPrivateFileUrl($path, 30);

        if (!$url) {
            abort(404, 'File not found');
        }

        return redirect($url);
    }

    /**
     * Get user profile photo
     */
    public function userPhoto(Request $request, string $filename)
    {
        // User hanya bisa akses foto sendiri, kecuali admin
        if (!Auth::check()) {
            abort(401, 'Unauthenticated');
        }

        $user = Auth::user();

        // Admin bisa akses semua foto
        // User biasa hanya bisa akses foto sendiri
        if ($user->KodeLevel != 1) { // Bukan admin
            if ($user->FotoProfile !== $filename) {
                abort(403, 'Unauthorized access');
            }
        }

        $path = "user-photos/{$filename}";

        $response = downloadPrivateFile($path);

        if (!$response) {
            abort(404, 'File not found');
        }

        return $response;
    }

    /**
     * Get temporary URL for user profile photo
     */
    public function userPhotoUrl(Request $request, string $filename)
    {
        // User hanya bisa akses foto sendiri, kecuali admin
        if (!Auth::check()) {
            abort(401, 'Unauthenticated');
        }

        $user = Auth::user();

        // Admin bisa akses semua foto
        // User biasa hanya bisa akses foto sendiri
        if ($user->KodeLevel != 1) { // Bukan admin
            if ($user->FotoProfile !== $filename) {
                abort(403, 'Unauthorized access');
            }
        }

        $path = "user-photos/{$filename}";

        // Generate temporary URL valid for 60 minutes
        $url = getPrivateFileUrl($path, 60);

        if (!$url) {
            abort(404, 'File not found');
        }

        return redirect($url);
    }

    /**
     * Check if user can access file
     */
    private function userCanAccessFile(string $type, string $filename): bool
    {
        if (!Auth::check()) {
            return false;
        }

        $user = Auth::user();

        // Admin bisa akses semua file
        if ($user->KodeLevel == 1) {
            return true;
        }

        // Validasi berdasarkan tipe file
        switch ($type) {
            case 'user-photos':
                // User hanya bisa akses foto sendiri
                return $user->FotoProfile === $filename;

            case 'member-docs':
                // Cek apakah user adalah owner dokumen
                return $this->isDocumentOwner($filename);

            default:
                // Tipe file lain, default deny
                return false;
        }
    }

    /**
     * Check if user is document owner
     */
    private function isDocumentOwner(string $filename): bool
    {
        // Logic untuk cek ownership dokumen member
        // Bisa disesuaikan dengan kebutuhan
        $member = \App\Models\MstPerson::where(function ($query) use ($filename) {
            $query->where('FileNPWP', $filename)
                ->orWhere('FileKTP', $filename)
                ->orWhere('FileSIA', $filename)
                ->orWhere('FileSIPA', $filename)
                ->orWhere('FileCDOB', $filename)
                ->orWhere('FileSpesimen', $filename);
        })->first();

        if (!$member) {
            return false;
        }

        // Cek apakah user terkait dengan member ini
        // Sesuaikan dengan logic bisnis Anda
        return Auth::user()->IDPerson === $member->IDPerson;
    }
}
