<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;

class FileStorageService
{
    protected $disk = 'public';

    /**
     * Store PDF file
     */
    public function storePdf(string $content, string $filename, ?int $userId = null): string
    {
        $path = $this->getPdfPath($userId);
        $fullPath = $path . '/' . $filename;

        Storage::disk($this->disk)->put($fullPath, $content);

        return $fullPath;
    }

    /**
     * Store PDF from file path
     */
    public function storePdfFromFile(string $filePath, ?int $userId = null): string
    {
        $filename = basename($filePath);
        $content = file_get_contents($filePath);

        return $this->storePdf($content, $filename, $userId);
    }

    /**
     * Delete PDF file
     */
    public function deletePdf(string $path): bool
    {
        if (Storage::disk($this->disk)->exists($path)) {
            return Storage::disk($this->disk)->delete($path);
        }

        return false;
    }

    /**
     * Get temporary URL for file
     */
    public function getTemporaryUrl(string $path, int $minutes = 60): string
    {
        if ($this->disk === 's3') {
            return Storage::disk($this->disk)->temporaryUrl($path, now()->addMinutes($minutes));
        }

        // For local/public disk, return public URL
        return Storage::disk($this->disk)->url($path);
    }

    /**
     * Get PDF path for user
     */
    protected function getPdfPath(?int $userId = null): string
    {
        if ($userId) {
            return 'exports/users/' . $userId;
        }

        return 'exports/temp';
    }

    /**
     * Store uploaded file
     */
    public function storeUploadedFile(UploadedFile $file, string $directory = 'uploads', ?int $userId = null): string
    {
        $path = $userId ? $directory . '/' . $userId : $directory;

        return $file->store($path, $this->disk);
    }

    /**
     * Delete old files (cleanup)
     */
    public function cleanupOldFiles(int $days = 7): int
    {
        $files = Storage::disk($this->disk)->allFiles('exports');
        $deleted = 0;

        foreach ($files as $file) {
            $lastModified = Storage::disk($this->disk)->lastModified($file);

            if (now()->timestamp - $lastModified > ($days * 86400)) {
                if (Storage::disk($this->disk)->delete($file)) {
                    $deleted++;
                }
            }
        }

        return $deleted;
    }

    /**
     * Get file size
     */
    public function getFileSize(string $path): int
    {
        return Storage::disk($this->disk)->size($path);
    }

    /**
     * Check if file exists
     */
    public function exists(string $path): bool
    {
        return Storage::disk($this->disk)->exists($path);
    }

    /**
     * Get file content
     */
    public function getContent(string $path): ?string
    {
        if ($this->exists($path)) {
            return Storage::disk($this->disk)->get($path);
        }

        return null;
    }

    /**
     * Copy file
     */
    public function copy(string $from, string $to): bool
    {
        return Storage::disk($this->disk)->copy($from, $to);
    }

    /**
     * Move file
     */
    public function move(string $from, string $to): bool
    {
        return Storage::disk($this->disk)->move($from, $to);
    }
}
