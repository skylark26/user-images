<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;
use Intervention\Image\Format;
use Illuminate\Support\Str;

class ImageService
{
    const IMAGE_WIDTH = 1024;

    public function upload($file)
    {
        if ($this->hasDuplicates($file)) {
            return false;
        }

        $image = $this->processImage($file);
        $hash = $this->getSha1Name($file);

        return $this->saveImage($image, $hash);
    }

    protected function processImage($image): string
    {
        $userId = auth()->user()->id;
        $imageName = $image->store("images/$userId", 'public');

        $manager = ImageManager::usingDriver(Driver::class);
        $filePath = Storage::disk('public')->path($imageName);

        $image = $manager->decodePath($filePath);

        $mime = Storage::disk('public')->mimeType($imageName);
        if ($mime == 'image/png') {
            $image->encodeUsingFormat(Format::JPEG);

            $directory = pathinfo($imageName, PATHINFO_DIRNAME);
            $baseName  = pathinfo($imageName, PATHINFO_FILENAME);
            $newName = $directory . '/' . $baseName . '.jpg';

            Storage::disk('public')->delete($imageName);

            $imageName = $newName;
            $filePath = Storage::disk('public')->path($imageName);
        }

        $image = $image->scaleDown(width: self::IMAGE_WIDTH);
        $image->save($filePath, quality: 85);

        return $imageName;
    }

    protected function saveImage(string $image, string $hash)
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
