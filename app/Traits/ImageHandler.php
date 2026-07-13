<?php

namespace App\Traits;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Facades\Image;

trait ImageHandler
{
    private function saveImage($request, $fn, $prefix = '', $file = null)
    {
        $file           = $file ?? $request->file($fn);
        $imageDir       = 'app/public/img/';
        $imageName      = (!empty($prefix) ? $prefix . '_' : '') . Str::random(30) . '.' . $file->getClientOriginalExtension();
        $fsPath         = $imageDir . $imageName;
        $image          = Image::make($file->getRealPath());

        $image->resize(1600, 1600, function ($constraint) {
            $constraint->aspectRatio();
            $constraint->upsize();
        });

        $image->save(storage_path($fsPath), 70);

        if (filesize(storage_path($fsPath)) > filesize($file->getRealPath())) {
            $fsPathNew = Str::replace('app/', '', $fsPath);
            unlink(storage_path($fsPath));
            Storage::disk('local')->put($fsPathNew, file_get_contents($file));
        }

        return $imageName;
    }

    private function saveVideo($request, $fn, $prefix = '', $file = null)
    {
        $file = $file ?? $request->file($fn);

        if (empty($file) || !$file->isValid()) {
            throw new \RuntimeException('Video upload failed or the file is invalid.');
        }

        $videoDir       = 'public/video/';
        $videoName      = (!empty($prefix) ? $prefix . '_' : '') . Str::random(30) . '.' . $file->getClientOriginalExtension();
        $fsPath         = $videoDir . $videoName;

        Storage::disk('local')->put($fsPath, file_get_contents($file->getRealPath()));

        return $videoName;
    }

    private function saveBatchImages($request, $fn, $prefix = '')
    {
        $imageNames = [];

        foreach ($request->file($fn) as $i => $img) {
            $imageNames[] = $this->saveImage($request, null, $prefix, file: $img);
        }

        return $imageNames;
    }

    private function deleteImageIfExists($fn)
    {
        $imageDir = 'app/public/img/';

        if (!empty($fn) && File::exists(storage_path($imageDir . $fn))) {
            File::delete(storage_path($imageDir . $fn));
        }
    }

    private function deleteVideoIfExists($fn)
    {
        $fileDir = 'app/public/video/';

        if (!empty($fn) && File::exists(storage_path($fileDir . $fn))) {
            File::delete(storage_path($fileDir . $fn));
        }
    }

    private function saveDoc($request, $fn, $prefix = '', $file = null)
    {
        $file           = $file ?? $request->file($fn);
        $docDir         = 'public/doc/';
        $docName        = (!empty($prefix) ? $prefix . '_' : '') . Str::random(30) . '.' . $file->getClientOriginalExtension();
        $fsPath         = $docDir . $docName;

        Storage::disk('local')->put($fsPath, file_get_contents($file));

        return $docName;
    }

    private function deleteDocIfExists($fn)
    {
        $docDir = 'app/public/doc/';

        if (!empty($fn) && File::exists(storage_path($docDir . $fn))) {
            File::delete(storage_path($docDir . $fn));
        }
    }
}
