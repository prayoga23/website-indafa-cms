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
     *
     * The Flysystem "public" disk silently returns false on most hosting misconfigurations
     * (missing directory, unwritable folder, non-standard filesystem). When that happens we
     * write the upload directly to storage/app/public so the feature keeps working instead of
     * failing with a generic error.
     */
    public static function storePublic(UploadedFile $file, string $directory, string $label = 'File', int $maxMb = 10): string
    {
        if (! $file->isValid()) {
            throw new \RuntimeException(self::formatUploadError($file, $label, $maxMb));
        }

        $directory = trim($directory, '/');
        self::ensurePublicDirectory($directory);

        // 1) Preferred path: Laravel's "public" disk (storage/app/public).
        try {
            $path = $file->store($directory, 'public');
        } catch (\Throwable $e) {
            $path = false;
        }

        // 2) Fallback: write directly so uploads keep working even on hostings where the
        //    Flysystem disk silently returns false or the storage symlink/dir is misconfigured.
        if (! is_string($path) || $path === '') {
            $path = self::storePublicDirectly($file, $directory);
        }

        if ($path === null || $path === '') {
            throw new \RuntimeException(self::storageFailureMessage($label, $directory));
        }

        $diskPath = Storage::disk('public')->path($path);
        $fullPath = is_file($diskPath) ? $diskPath : storage_path('app/public/' . $path);
        self::optimizeStoredImage($fullPath);

        self::mirror($path);

        return $path;
    }

    /**
     * Ensure storage/app/public and the requested sub-directory exist and are writable.
     *
     * @param  array<int, string>  $directories
     * @return array<string, mixed>
     */
    public static function ensureStorageReady(array $directories = []): array
    {
        self::ensurePublicDirectory('');

        foreach ($directories as $directory) {
            self::ensurePublicDirectory(trim((string) $directory, '/'));
        }

        $root = storage_path('app/public');

        return [
            'path' => $root,
            'exists' => is_dir($root),
            'writable' => is_dir($root) && is_writable($root),
            'free_space' => @disk_free_space($root) ?: null,
        ];
    }

    /**
     * Create (and try to make writable) a directory inside storage/app/public.
     */
    private static function ensurePublicDirectory(string $directory): string
    {
        $root = storage_path('app/public');
        $target = $directory === ''
            ? $root
            : $root . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $directory);

        foreach ([$root, $target] as $dir) {
            if (! is_dir($dir)) {
                @mkdir($dir, 0775, true);
            }
            if (is_dir($dir) && ! is_writable($dir)) {
                @chmod($dir, 0775);
            }
        }

        return $target;
    }

    /**
     * Direct write fallback used when the Flysystem "public" disk refuses to store the upload.
     *
     * Tries storage/app/public (the canonical disk root) first, then public/storage (the mirror
     * served directly by the web server), returning the relative path that succeeded.
     */
    private static function storePublicDirectly(UploadedFile $file, string $directory): ?string
    {
        $source = $file->getRealPath();
        if ($source === false || ! is_file($source)) {
            return null;
        }

        foreach (self::candidatePublicRoots() as $root) {
            $targetDir = $directory === ''
                ? $root
                : $root . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $directory);

            if (! is_dir($targetDir)) {
                @mkdir($targetDir, 0775, true);
            }
            if (! is_dir($targetDir) || ! is_writable($targetDir)) {
                continue;
            }

            $extension = strtolower($file->getClientOriginalExtension() ?: $file->extension() ?: 'dat');
            $name = bin2hex(random_bytes(16)) . '.' . $extension;
            $destination = $targetDir . DIRECTORY_SEPARATOR . $name;

            if (@move_uploaded_file($source, $destination) || @copy($source, $destination)) {
                return ($directory === '' ? '' : $directory . '/') . $name;
            }
        }

        return null;
    }

    /**
     * Public storage roots the web server can serve, in priority order.
     *
     * @return array<int, string>
     */
    private static function candidatePublicRoots(): array
    {
        $roots = [storage_path('app/public')];
        $mirror = public_path('storage');

        // A real public/storage directory is served directly; a symlink already resolves to
        // storage/app/public, so there is no need to write the same file twice.
        if (! is_link($mirror)) {
            $roots[] = $mirror;
        }

        return $roots;
    }

    /**
     * Build an actionable Indonesian error message describing why storing failed.
     */
    private static function storageFailureMessage(string $label, string $directory): string
    {
        $root = storage_path('app/public');
        $status = is_dir($root)
            ? (is_writable($root) ? 'ada dan dapat ditulis' : 'ada tetapi TIDAK dapat ditulis')
            : 'TIDAK ditemukan';

        return "Gagal menyimpan {$label} ke direktori penyimpanan (folder tujuan: '" . trim($directory, '/') . "')."
            . " Direktori '{$root}' {$status}."
            . " Batas server: upload_max_filesize=" . ini_get('upload_max_filesize')
            . ", post_max_size=" . ini_get('post_max_size') . "."
            . " Berikan izin tulis (chmod 775) pada folder storage lalu buka /clear-cache.";
    }

    /**
     * Store a replacement file first, then safely remove the previous file from disk and mirror.
     */
    /**
     * Store an uploaded image converted to high-quality WebP (up to 2560px HD, quality 90)
     * so hero banners remain crisp and sharp without blurry JPEG compression.
     * Falls back to storePublic() if GD WebP encoding is unavailable.
     */
    public static function storePublicAsWebp(
        UploadedFile $file,
        string $directory,
        string $label = 'File',
        int $maxMb = 10,
        int $maxDim = 2560,
        int $quality = 90
    ): string {
        if (! $file->isValid()) {
            throw new \RuntimeException(self::formatUploadError($file, $label, $maxMb));
        }

        $ext = strtolower($file->getClientOriginalExtension() ?: $file->extension() ?: '');
        $canWebp = function_exists('imagecreatetruecolor')
            && function_exists('imagewebp')
            && in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true);

        if (! $canWebp) {
            return self::storePublic($file, $directory, $label, $maxMb);
        }

        $sourcePath = $file->getRealPath();
        if ($sourcePath === false || ! is_file($sourcePath)) {
            return self::storePublic($file, $directory, $label, $maxMb);
        }

        try {
            $src = match ($ext) {
                'jpg', 'jpeg' => @imagecreatefromjpeg($sourcePath),
                'png' => @imagecreatefrompng($sourcePath),
                'webp' => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($sourcePath) : false,
                default => false,
            };

            if (! $src) {
                return self::storePublic($file, $directory, $label, $maxMb);
            }

            if (in_array($ext, ['jpg', 'jpeg'], true) && function_exists('exif_read_data')) {
                $exif = @exif_read_data($sourcePath);
                $orientation = is_array($exif) ? ($exif['Orientation'] ?? 1) : 1;
                $src = match ($orientation) {
                    3 => imagerotate($src, 180, 0) ?: $src,
                    6 => imagerotate($src, -90, 0) ?: $src,
                    8 => imagerotate($src, 90, 0) ?: $src,
                    default => $src,
                };
            }

            $width = imagesx($src);
            $height = imagesy($src);
            $newWidth = $width;
            $newHeight = $height;

            if ($width > $maxDim || $height > $maxDim) {
                if ($width >= $height) {
                    $newWidth = $maxDim;
                    $newHeight = (int) max(1, round($height * $maxDim / $width));
                } else {
                    $newHeight = $maxDim;
                    $newWidth = (int) max(1, round($width * $maxDim / $height));
                }
            }

            $dst = imagecreatetruecolor($newWidth, $newHeight);
            if (! $dst) {
                imagedestroy($src);
                return self::storePublic($file, $directory, $label, $maxMb);
            }

            imagealphablending($dst, false);
            imagesavealpha($dst, true);
            $transparent = imagecolorallocatealpha($dst, 255, 255, 255, 127);
            imagefilledrectangle($dst, 0, 0, $newWidth, $newHeight, $transparent);

            imagecopyresampled($dst, $src, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
            imagedestroy($src);

            ob_start();
            $ok = imagewebp($dst, null, $quality);
            $encoded = ob_get_clean();
            imagedestroy($dst);

            if (! $ok || ! is_string($encoded) || $encoded === '') {
                return self::storePublic($file, $directory, $label, $maxMb);
            }

            $directory = trim($directory, '/');
            self::ensurePublicDirectory($directory);
            $name = bin2hex(random_bytes(16)) . '.webp';
            $relativePath = ($directory === '' ? '' : $directory . '/') . $name;

            $stored = false;
            try {
                $stored = Storage::disk('public')->put($relativePath, $encoded);
            } catch (\Throwable) {
                $stored = false;
            }

            if (! $stored) {
                $targetDir = self::ensurePublicDirectory($directory);
                $stored = @file_put_contents($targetDir . DIRECTORY_SEPARATOR . $name, $encoded) !== false;
            }

            if (! $stored) {
                return self::storePublic($file, $directory, $label, $maxMb);
            }

            self::mirror($relativePath);

            return $relativePath;
        } catch (\Throwable) {
            return self::storePublic($file, $directory, $label, $maxMb);
        }
    }

    /**
     * Store a replacement image converted to HD WebP, then safely remove the previous file.
     */
    public static function replacePublicAsWebp(
        UploadedFile $file,
        string $directory,
        ?string $oldPath = null,
        string $label = 'File',
        int $maxMb = 10,
        int $maxDim = 2560,
        int $quality = 90
    ): string {
        $newPath = self::storePublicAsWebp($file, $directory, $label, $maxMb, $maxDim, $quality);

        if ($oldPath && $oldPath !== $newPath) {
            self::deletePublic($oldPath);
        }

        return $newPath;
    }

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

    /**
     * Downscale and re-encode oversized uploaded JPEG/PNG/WEBP images on the server so frontend loads stay fast.
     */
    private static function optimizeStoredImage(string $fullPath, int $maxDim = 1600, int $quality = 82): void
    {
        if (! is_file($fullPath) || ! function_exists('imagecreatetruecolor')) {
            return;
        }

        $ext = strtolower(pathinfo($fullPath, PATHINFO_EXTENSION));
        if (! in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) {
            return;
        }

        $origSize = @filesize($fullPath);
        $info = @getimagesize($fullPath);
        if (! is_array($info) || empty($info[0]) || empty($info[1])) {
            return;
        }

        [$width, $height] = [$info[0], $info[1]];
        $needsResize = ($width > $maxDim || $height > $maxDim);
        if (! $needsResize && $origSize !== false && $origSize <= 220 * 1024) {
            return;
        }

        try {
            $src = match ($ext) {
                'jpg', 'jpeg' => @imagecreatefromjpeg($fullPath),
                'png' => @imagecreatefrompng($fullPath),
                'webp' => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($fullPath) : false,
                default => false,
            };

            if (! $src) {
                return;
            }

            if (in_array($ext, ['jpg', 'jpeg'], true) && function_exists('exif_read_data')) {
                $exif = @exif_read_data($fullPath);
                $orientation = is_array($exif) ? ($exif['Orientation'] ?? 1) : 1;
                $src = match ($orientation) {
                    3 => imagerotate($src, 180, 0) ?: $src,
                    6 => imagerotate($src, -90, 0) ?: $src,
                    8 => imagerotate($src, 90, 0) ?: $src,
                    default => $src,
                };
                $width = imagesx($src);
                $height = imagesy($src);
            }

            $newWidth = $width;
            $newHeight = $height;
            if ($width > $maxDim || $height > $maxDim) {
                if ($width >= $height) {
                    $newWidth = $maxDim;
                    $newHeight = (int) max(1, round($height * $maxDim / $width));
                } else {
                    $newHeight = $maxDim;
                    $newWidth = (int) max(1, round($width * $maxDim / $height));
                }
            }

            $dst = imagecreatetruecolor($newWidth, $newHeight);
            if (! $dst) {
                imagedestroy($src);
                return;
            }

            if (in_array($ext, ['png', 'webp'], true)) {
                imagealphablending($dst, false);
                imagesavealpha($dst, true);
                $transparent = imagecolorallocatealpha($dst, 255, 255, 255, 127);
                imagefilledrectangle($dst, 0, 0, $newWidth, $newHeight, $transparent);
            }

            imagecopyresampled($dst, $src, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
            imagedestroy($src);

            ob_start();
            $ok = match ($ext) {
                'jpg', 'jpeg' => (function () use ($dst, $quality) {
                    imageinterlace($dst, true);
                    return imagejpeg($dst, null, $quality);
                })(),
                'png' => imagepng($dst, null, 9),
                'webp' => function_exists('imagewebp') ? imagewebp($dst, null, $quality) : false,
                default => false,
            };
            $encoded = ob_get_clean();
            imagedestroy($dst);

            if (! $ok || ! is_string($encoded) || $encoded === '') {
                return;
            }

            if ($needsResize || $origSize === false || strlen($encoded) < $origSize) {
                @file_put_contents($fullPath, $encoded);
            }
        } catch (\Throwable $e) {
            // Leave original uploaded file untouched if GD optimization encounters an unusual payload
        }
    }
}
