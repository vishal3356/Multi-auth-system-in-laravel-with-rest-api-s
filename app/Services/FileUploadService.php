<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\Eloquent\Model;
use Exception;

class FileUploadService
{
    /**
     * Handle file upload dynamically for any model & column.
     *
     * @param  \Illuminate\Http\UploadedFile|null $file
     * @param  Model $model
     * @param  string $column
     * @param  string $folder
     * @return string|null
     */
    public function uploadFile($file, Model $model, string $column, string $folder = 'uploads'): ?string
    {
        try {
            if (!$file) {
                return $model->{$column}; // nothing uploaded, keep old
            }

            // Check if old file exists and delete
            if ($model->{$column} && Storage::disk('public')->exists($model->{$column})) {
                Storage::disk('public')->delete($model->{$column});
            }

            // Ensure folder exists (storage handles it automatically)
            $path = $file->store($folder, 'public');

            // Update DB column dynamically
            $model->update([
                $column => $path,
            ]);

            return $path;
        } catch (Exception $e) {
            Log::error("File upload failed: " . $e->getMessage());

            throw new Exception("File upload failed. Please try again.");
        }
    }

    /**
     * Delete file from storage and optionally clear column.
     */
    public function deleteFile(Model $model, string $column, bool $clearColumn = true): bool
    {
        try {
            if ($model->{$column} && Storage::disk('public')->exists($model->{$column})) {
                Storage::disk('public')->delete($model->{$column});
            }

            // if ($clearColumn) {
            //     $model->update([$column => null]);
            // }

            return true;
        } catch (Exception $e) {
            Log::error("File deletion failed: " . $e->getMessage());
            return false;
        }
    }

}