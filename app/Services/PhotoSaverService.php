<?php

namespace App\Services;

use Illuminate\Support\Str;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Intervention\Image\Facades\Image;

class PhotoSaverService
{
    private string $accountType = 'personnel';
    private UploadedFile $photo;

    public function setAccountType(string $accountType): PhotoSaverService
    {
        if (!in_array($accountType, ['students', 'personnel'])) {
            throw new \Exception('Trying to save photo for invalid account type.');
        }
        $this->accountType = $accountType;
        return $this;
    }

    public function setPhoto(UploadedFile $photo): PhotoSaverService
    {
        $this->photo = $photo;
        return $this;
    }

    // Ensure photo name doesn't start with a dot and also remove the extension.
    public function getPhotoName(): string
    {
        // Get the hash name and strip the extension
        $fileName = Str::beforeLast($this->photo->hashName(), '.');

        // Ensure the filename doesn't start with a dot or invalid characters
        if (Str::startsWith($fileName, '.')) {
            // Regenerate a new hash name or trim the leading dot
            $fileName = ltrim($fileName, '.');
        }

        // Add a fallback check to ensure it's not empty or has unexpected characters
        if (empty($fileName)) {
            // Optionally regenerate a unique name if something goes wrong
            $fileName = Str::random(20); // Generate a random 20-character string
        }

        return $fileName;
    }

    public function save(): void
    {
        if (!$this->photo) {
            throw new \Exception('Trying to save unspecified photo.');
        }

        // Retrieve image dimensions from config
        $photoDimensions = config('image.dimensions');

        foreach ($photoDimensions as $key => $dimensions) {
            // print('key: ' . $key . ' dimensions: ' . json_encode($dimensions) . "\n");
            $width = $dimensions['width'] ?? null;
            $height = $dimensions['height'] ?? null;
            $type = $dimensions['type'] ?? 'jpg';

            // Use Intervention Image to resize while maintaining aspect ratio
            $img = Image::make($this->photo);

            if ($key === 'orig') {
                // For 'orig', we do not resize, just save the original image
                $img->encode($type, 75);
            } else {
                // Resize logic for other dimensions

                if ($width && $height) {
                    $img->resize($width, $height, function ($constraint) {
                        $constraint->aspectRatio(); // Maintain aspect ratio
                    });
                } elseif ($width) {
                    $img->resize($width, null, function ($constraint) {
                        $constraint->aspectRatio(); // Maintain aspect ratio
                    });
                } elseif ($height) {
                    $img->resize(null, $height, function ($constraint) {
                        $constraint->aspectRatio(); // Maintain aspect ratio
                    });
                }
    
                // Encode image with specified type and quality
                $img->encode($type, 75);
            }

            // Define the save path based on account type (personnel or students)
            $savePath = public_path("content/photos/{$this->accountType}/{$key}/");

            // Ensure the directory exists
            if (!File::exists($savePath)) {
                File::makeDirectory($savePath, 0777, true, true);
            }

            $fileName = $this->getPhotoName() . '.jpg';

            // Save the resized image in the specified path
            $img->save($savePath . $fileName);
        }
    }
}
