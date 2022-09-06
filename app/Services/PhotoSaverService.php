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
        if (!in_array($accountType, ['student', 'personnel'])) {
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

    public function getPhotoName(): string
    {
        $hashName = $this->photo->hashName();
        return Str::beforeLast($hashName, '.');
    }

    public function save(): void
    {
        if (!$this->photo) {
            throw new \Exception('Trying to save unspecified photo.');
        }

        $photoDimensions = config('image.dimensions');
        foreach ($photoDimensions as $key => $dimensions) {

            ['width' => $width, 'height' => $height, 'type' => $type] = $dimensions;

            $img = Image::make($this->photo)
                ->resize($width, $height)
                ->encode($type, 75);

            $savePath = storage_path("app/photos/{$this->accountType}/{$key}/");
            if (!File::exists($savePath)) File::makeDirectory($savePath, 0777, true);

            $fileHashName = $this->photo->hashName();
            $newFileName = preg_replace('/\..+$/', '.jpg', $fileHashName);

            $img->save($savePath . $newFileName);
        }
    }
}
