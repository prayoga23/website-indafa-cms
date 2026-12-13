<?php

namespace App\Support;

use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class PublicStorageHelper
{
    /**
     * Validate a single uploaded file before Laravel's file rules run (or in plain Request controllers),
     * returning a clear Indonesian error message when PHP rejects the upload (e.g., ini size limit).
     */
    public static function validateUploadedFile(Request $request, string $key, string $label = 'File', int $maxMb = 10): ?string
    {
        if (! $request->files->has($key)) {
            return null;
        }

        $files = $request->files->get($key);
        $fileList = is_array($files) ? $files : [$files];

        foreach ($fileList as $file) {
            if (! $file instanceof UploadedFile) {
                continue;
            }

            if ($file->isValid()) {
                continue;
            }

            return self::formatUploadError($file, $label, $maxMb);
        }

        return null;
    }

    /**
     * Format a low-level PHP upload error into a readable Indonesian message.
     */
    public static function formatUploadError(UploadedFile $file, string $label = 'File', int $maxMb = 10): string
    {
        return match ($file->getError()) {
            UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => "Ukuran {$label} melebihi batas upload server (" . ini_get('upload_max_filesize') . "). Kompres atau pilih file di bawah {$maxMb}MB.",
            UPLOAD_ERR_PARTIAL => "Upload {$label} terhenti sebelum selesai. Silakan ulangi upload.",
            UPLOAD_ERR_NO_TMP_DIR, UPLOAD_ERR_CANT_WRITE, UPLOAD_ERR_EXTENSION => "Server gagal menulis {$label} sementara. Silakan hubungi administrator.",
            default => "Gagal mengupload {$label}: " . $file->getErrorMessage(),
        };
    }

    /**
     * Store an uploaded file on the public disk and mirror it to public/storage when not symlinked.
     */
    public static function storePublic(UploadedFile $file, string $directory, string $label = 'File', int $maxMb = 10): string
    {
        if (! $file->isValid()) {
            throw new \RuntimeException(self::formatUploadError($file, $label, $maxMb));
        }

        $path = $file->store(trim($directory, '/'), 'public');
        if ($path === false || $path === '') {
            throw new \RuntimeException("Gagal menyimpan {$label} ke direktori penyimpanan.");
        }

        self::mirror($path);

        return $path;
    }

    /**
     * Store a replacement file first, then safely remove the previous file from disk and mirror.
     */
    public static function replacePublic(UploadedFile $file, string $directory, ?string $oldPath = null, string $label = 'File', int $maxMb = 10): string
    {
        $newPath = self::storePublic($file, $directory, $label, $maxMb);

        if ($oldPath && $oldPath !== $newPath) {
            self::deletePublic($oldPath);
        }

        return $newPath;
    }

    /**
     * Mirror a stored public-disk file to public/storage when public/storage is a real directory.
     */
    public static function mirror(?string $relativePath): void
    {
        $cleanPath = self::normalizeRelativePath($relativePath);
        if ($cleanPath === null) {
            return;
        }

        $publicStorageRoot = public_path('storage');
        if (is_link($publicStorageRoot)) {
            return;
        }

        $diskPath = Storage::disk('public')->path($cleanPath);
        $src = is_file($diskPath) ? $diskPath : storage_path('app/public/' . $cleanPath);
        if (! is_file($src)) {
            return;
        }

        $dest = $publicStorageRoot . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $cleanPath);
        $dir = dirname($dest);
        if (! is_dir($dir)) {
            @mkdir($dir, 0755, true);
        }

        @copy($src, $dest);
    }

    /**
     * Delete a file from both the public disk and any non-symlink public/storage mirror.
     */
    public static function deletePublic(?string $relativePath): void
    {
        $cleanPath = self::normalizeRelativePath($relativePath);
        if ($cleanPath === null) {
            return;
        }

        if (Storage::disk('public')->exists($cleanPath)) {
            Storage::disk('public')->delete($cleanPath);
        }

        $publicStorageRoot = public_path('storage');
        if (! is_link($publicStorageRoot)) {
            $mirrorPath = $publicStorageRoot . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $cleanPath);
            if (is_file($mirrorPath)) {
                @unlink($mirrorPath);
            }
        }
    }

    /**
     * Generate consistent Indonesian validation error messages for FormRequests.
     *
     * @param  array<string, array{label: string, max_mb?: int}>  $fields
     * @return array<string, string>
     */
    public static function validationMessages(array $fields): array
    {
        $messages = [];
        $iniLimit = ini_get('upload_max_filesize') ?: '2M';

        foreach ($fields as $field => $meta) {
            $label = $meta['label'] ?? 'File';
            $maxMb = $meta['max_mb'] ?? 10;

            $messages["{$field}.uploaded"] = "Upload {$label} gagal karena ukuran file melebihi batas upload server ({$iniLimit}) atau koneksi terputus. Kompres gambar/file lalu coba lagi.";
            $messages["{$field}.required"] = "{$label} wajib diupload.";
            $messages["{$field}.file"] = "{$label} harus berupa file yang valid.";
            $messages["{$field}.image"] = "{$label} harus berupa file gambar yang valid.";
            $messages["{$field}.mimes"] = "Format file {$label} tidak didukung.";
            $messages["{$field}.max"] = "Ukuran {$label} tidak boleh melebihi {$maxMb}MB.";
        }

        return $messages;
    }

    private static function normalizeRelativePath(?string $relativePath): ?string
    {
        if (empty($relativePath)) {
            return null;
        }

        if (str_starts_with($relativePath, 'http://') || str_starts_with($relativePath, 'https://')) {
            return null;
        }

        $clean = ltrim(str_replace('\\', '/', trim($relativePath)), '/');
        if ($clean === '' || str_contains($clean, '..')) {
            return null;
        }

        return $clean;
    }
}
