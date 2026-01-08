<?php

if (!function_exists('uploadFilePublic')) {
    /**
     * Upload file to public storage
     * 
     * @param \Illuminate\Http\UploadedFile $file The uploaded file
     * @param string $directory Directory path within public storage (e.g., 'barang', 'products/images')
     * @param string|null $customName Custom filename without extension (optional)
     * @param bool $preserveOriginalName Whether to preserve original filename (default: false)
     * @return array ['success' => bool, 'filename' => string|null, 'path' => string|null, 'url' => string|null, 'message' => string]
     */
    function uploadFilePublic($file, string $directory, ?string $customName = null, bool $preserveOriginalName = false): array
    {
        try {
            // Validate file
            if (!$file || !$file->isValid()) {
                return [
                    'success' => false,
                    'filename' => null,
                    'path' => null,
                    'url' => null,
                    'message' => 'File tidak valid atau tidak ditemukan'
                ];
            }

            // Clean directory path
            $directory = trim($directory, '/');
            $storagePath = "public/{$directory}";

            // Create directory if not exists
            if (!\Illuminate\Support\Facades\Storage::exists($storagePath)) {
                \Illuminate\Support\Facades\Storage::makeDirectory($storagePath);
            }

            // Generate filename
            $extension = $file->getClientOriginalExtension();

            if ($preserveOriginalName) {
                $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
                $filename = \Illuminate\Support\Str::slug($originalName) . '_' . time() . '.' . $extension;
            } elseif ($customName) {
                $filename = $customName . '.' . $extension;
            } else {
                $filename = uniqid() . '_' . time() . '.' . $extension;
            }

            // Store file
            $path = $file->storeAs($storagePath, $filename);

            if (!$path) {
                return [
                    'success' => false,
                    'filename' => null,
                    'path' => null,
                    'url' => null,
                    'message' => 'Gagal menyimpan file'
                ];
            }

            // Generate public URL
            $url = \Illuminate\Support\Facades\Storage::url($path);

            return [
                'success' => true,
                'filename' => $filename,
                'path' => $path,
                'url' => $url,
                'message' => 'File berhasil diupload'
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'filename' => null,
                'path' => null,
                'url' => null,
                'message' => 'Error: ' . $e->getMessage()
            ];
        }
    }
}

if (!function_exists('uploadFilePrivate')) {
    /**
     * Upload file to private storage
     * 
     * @param \Illuminate\Http\UploadedFile $file The uploaded file
     * @param string $directory Directory path within private storage (e.g., 'documents', 'invoices')
     * @param string|null $customName Custom filename without extension (optional)
     * @param bool $preserveOriginalName Whether to preserve original filename (default: false)
     * @return array ['success' => bool, 'filename' => string|null, 'path' => string|null, 'message' => string]
     */
    function uploadFilePrivate($file, string $directory, ?string $customName = null, bool $preserveOriginalName = false): array
    {
        try {
            // Validate file
            if (!$file || !$file->isValid()) {
                return [
                    'success' => false,
                    'filename' => null,
                    'path' => null,
                    'message' => 'File tidak valid atau tidak ditemukan'
                ];
            }

            // Clean directory path
            $directory = trim($directory, '/');
            $storagePath = "private/{$directory}";

            // Create directory if not exists
            if (!\Illuminate\Support\Facades\Storage::exists($storagePath)) {
                \Illuminate\Support\Facades\Storage::makeDirectory($storagePath);
            }

            // Generate filename
            $extension = $file->getClientOriginalExtension();

            if ($preserveOriginalName) {
                $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
                $filename = \Illuminate\Support\Str::slug($originalName) . '_' . time() . '.' . $extension;
            } elseif ($customName) {
                $filename = $customName . '.' . $extension;
            } else {
                $filename = uniqid() . '_' . time() . '.' . $extension;
            }

            // Store file
            $path = $file->storeAs($storagePath, $filename);

            if (!$path) {
                return [
                    'success' => false,
                    'filename' => null,
                    'path' => null,
                    'message' => 'Gagal menyimpan file'
                ];
            }

            return [
                'success' => true,
                'filename' => $filename,
                'path' => $path,
                'message' => 'File berhasil diupload'
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'filename' => null,
                'path' => null,
                'message' => 'Error: ' . $e->getMessage()
            ];
        }
    }
}

if (!function_exists('deleteFilePublic')) {
    /**
     * Delete file from public storage
     * 
     * @param string $path File path or filename
     * @param string|null $directory Directory if only filename is provided
     * @return bool
     */
    function deleteFilePublic(string $path, ?string $directory = null): bool
    {
        try {
            // If only filename provided, construct full path
            if ($directory && !str_contains($path, '/')) {
                $directory = trim($directory, '/');
                $path = "public/{$directory}/{$path}";
            }

            // Remove 'public/' prefix if path already includes it
            if (!str_starts_with($path, 'public/')) {
                $path = "public/{$path}";
            }

            if (\Illuminate\Support\Facades\Storage::exists($path)) {
                return \Illuminate\Support\Facades\Storage::delete($path);
            }

            return false;
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Error deleting public file: ' . $e->getMessage());
            return false;
        }
    }
}

if (!function_exists('deleteFilePrivate')) {
    /**
     * Delete file from private storage
     * 
     * @param string $path File path or filename
     * @param string|null $directory Directory if only filename is provided
     * @return bool
     */
    function deleteFilePrivate(string $path, ?string $directory = null): bool
    {
        try {
            // If only filename provided, construct full path
            if ($directory && !str_contains($path, '/')) {
                $directory = trim($directory, '/');
                $path = "private/{$directory}/{$path}";
            }

            // Remove 'private/' prefix if path already includes it
            if (!str_starts_with($path, 'private/')) {
                $path = "private/{$path}";
            }

            if (\Illuminate\Support\Facades\Storage::exists($path)) {
                return \Illuminate\Support\Facades\Storage::delete($path);
            }

            return false;
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Error deleting private file: ' . $e->getMessage());
            return false;
        }
    }
}

if (!function_exists('getPrivateFileUrl')) {
    /**
     * Generate temporary URL for private file
     * 
     * @param string $path File path in private storage
     * @param int $expirationMinutes Expiration time in minutes (default: 60)
     * @return string|null
     */
    function getPrivateFileUrl(string $path, int $expirationMinutes = 60): ?string
    {
        try {
            // Remove 'private/' prefix if exists
            $path = str_replace('private/', '', $path);
            $fullPath = "private/{$path}";

            if (!\Illuminate\Support\Facades\Storage::exists($fullPath)) {
                return null;
            }

            // Generate temporary URL (valid for specified minutes)
            return \Illuminate\Support\Facades\Storage::temporaryUrl(
                $fullPath,
                now()->addMinutes($expirationMinutes)
            );
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Error generating private file URL: ' . $e->getMessage());
            return null;
        }
    }
}

if (!function_exists('downloadPrivateFile')) {
    /**
     * Download private file
     * 
     * @param string $path File path in private storage
     * @param string|null $downloadName Custom download filename (optional)
     * @return \Symfony\Component\HttpFoundation\StreamedResponse|null
     */
    function downloadPrivateFile(string $path, ?string $downloadName = null)
    {
        try {
            // Remove 'private/' prefix if exists
            $path = str_replace('private/', '', $path);
            $fullPath = "private/{$path}";

            if (!\Illuminate\Support\Facades\Storage::exists($fullPath)) {
                return null;
            }

            $filename = $downloadName ?? basename($path);

            return \Illuminate\Support\Facades\Storage::download($fullPath, $filename);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Error downloading private file: ' . $e->getMessage());
            return null;
        }
    }
}

if (!function_exists('fileExists')) {
    /**
     * Check if file exists in storage
     * 
     * @param string $path File path
     * @param string $visibility 'public' or 'private'
     * @return bool
     */
    function fileExists(string $path, string $visibility = 'public'): bool
    {
        try {
            $prefix = $visibility === 'private' ? 'private/' : 'public/';

            // Add prefix if not already present
            if (!str_starts_with($path, $prefix)) {
                $path = $prefix . $path;
            }

            return \Illuminate\Support\Facades\Storage::exists($path);
        } catch (\Exception $e) {
            return false;
        }
    }
}

if (!function_exists('getFileSize')) {
    /**
     * Get file size in bytes
     * 
     * @param string $path File path
     * @param string $visibility 'public' or 'private'
     * @return int|null File size in bytes or null if file doesn't exist
     */
    function getFileSize(string $path, string $visibility = 'public'): ?int
    {
        try {
            $prefix = $visibility === 'private' ? 'private/' : 'public/';

            if (!str_starts_with($path, $prefix)) {
                $path = $prefix . $path;
            }

            if (\Illuminate\Support\Facades\Storage::exists($path)) {
                return \Illuminate\Support\Facades\Storage::size($path);
            }

            return null;
        } catch (\Exception $e) {
            return null;
        }
    }
}

if (!function_exists('validateFileUpload')) {
    /**
     * Validate file upload
     * 
     * @param \Illuminate\Http\UploadedFile $file The uploaded file
     * @param array $allowedExtensions Allowed file extensions (e.g., ['jpg', 'png', 'pdf'])
     * @param int $maxSizeKB Maximum file size in KB (default: 2048 = 2MB)
     * @return array ['valid' => bool, 'message' => string]
     */
    function validateFileUpload($file, array $allowedExtensions = [], int $maxSizeKB = 2048): array
    {
        if (!$file || !$file->isValid()) {
            return [
                'valid' => false,
                'message' => 'File tidak valid atau tidak ditemukan'
            ];
        }

        // Check file size
        $fileSizeKB = $file->getSize() / 1024;
        if ($fileSizeKB > $maxSizeKB) {
            return [
                'valid' => false,
                'message' => "Ukuran file terlalu besar. Maksimal {$maxSizeKB}KB"
            ];
        }

        // Check file extension
        if (!empty($allowedExtensions)) {
            $extension = strtolower($file->getClientOriginalExtension());
            if (!in_array($extension, array_map('strtolower', $allowedExtensions))) {
                $allowed = implode(', ', $allowedExtensions);
                return [
                    'valid' => false,
                    'message' => "Ekstensi file tidak diizinkan. Hanya: {$allowed}"
                ];
            }
        }

        return [
            'valid' => true,
            'message' => 'File valid'
        ];
    }
}
