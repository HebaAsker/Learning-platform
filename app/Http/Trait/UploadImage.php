<?php

namespace App\Http\Trait;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;



trait UploadImage
{
    public function uploadImage($file , $folder = 'uplouds')
    {
        $fileName = time(). '_' .Str::random(10). '.' .  $file->getClientOriginalExtension();
        return $file->storeAs($folder, $fileName ,'public');
    }


    public function deleteImage($path)
    {
        if($path && Storage::disk('public')->exists($path))
            {
                Storage::disk('public')->delete($path);
            }
    }
}
