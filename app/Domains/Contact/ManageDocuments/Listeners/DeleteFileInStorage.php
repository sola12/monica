<?php

namespace App\Domains\Contact\ManageDocuments\Listeners;

use App\Domains\Contact\ManageDocuments\Events\FileDeleted;
use App\Models\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class DeleteFileInStorage
{
    public File $file;

    public function handle(FileDeleted $event)
    {
        $this->file = $event->file;
        $this->deleteFile();
    }

    private function deleteFile(): void
    {
        try {
            // Extract path from the URL
            // original_url format: https://minio.../monica/uploads/uuid.ext
            $url = $this->file->original_url;
            $parsed = parse_url($url);
            $path = ltrim($parsed['path'], '/');

            // Remove bucket name from path if present
            $bucket = config('filesystems.disks.s3.bucket');
            if (str_starts_with($path, $bucket . '/')) {
                $path = substr($path, strlen($bucket) + 1);
            }

            if (Storage::disk('s3')->exists($path)) {
                Storage::disk('s3')->delete($path);
            }
        } catch (\Exception $e) {
            Log::error('Failed to delete file from storage: ' . $e->getMessage(), [
                'file_uuid' => $this->file->uuid,
                'original_url' => $this->file->original_url,
            ]);
        }
    }
}
