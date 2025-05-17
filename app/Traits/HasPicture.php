<?php

namespace App\Traits;

use App\Facades\Utils;
use App\Models\Picture;
use Illuminate\Database\Eloquent\Relations\MorphOne;

trait HasPicture{

    public function updatePicture($image,$category):Picture|null
    {
        $disk = Picture::disk();

        if($oldLogo=$this->picture)
        {
            $disk->delete($oldLogo->path);

            $oldLogo->delete();
        }

        $path = Utils::saveGraphicToAsset($image,$this->storagePath());

        if(!$path)return null;

        $saved = $this->picture()->create([
            'category'=>$category,
            'path'=>$path,
        ]);

        return $saved->exists ? $saved : null;

    }

    public function picture():MorphOne
    {
        return $this->morphOne(Picture::class,'picturable');
    }

}