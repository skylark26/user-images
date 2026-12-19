<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class ImageService
{
    public function upload($file)
    {
        if ($this->hasDuplicates($file)) {
            return false;
        }

        $image = $this->processImage($file);
        $hash = $this->getSha1Name($file);

        return $this->saveImage($image, $hash);
    }

    protected function processImage($image)
    {
        $userId = auth()->user()->id;
        return $image->store("images/$userId", 'public');
    }

    protected function saveImage($image, $hash)
    {
        return auth()->user()->images()->create(['filename' => $image, 'hash' => $hash]);
    }

    protected function hasDuplicates($file): bool
    {
        $sha1 = $this->getSha1Name($file);
        $checkDuplicates = auth()->user()->images()->where('hash', $sha1)->count();
        return $checkDuplicates > 0;
    }

    protected function getSha1Name($file): string
    {
        return sha1_file($file->getRealPath());
    }

    public function delete($image): bool
    {
        try {
            if (Storage::disk('public')->exists($image->filename)) {
                Storage::disk('public')->delete($image->filename);
            }
            $image->delete();
        } catch (\Exception $exception) {
            Log::error($exception->getMessage());
            return false;
        }

        return true;
    }
}
