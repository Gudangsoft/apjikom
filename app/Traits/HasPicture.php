<?php

namespace App\Traits;

use App\Facades\Utils;
use App\Models\Picture;
use Illuminate\Database\Eloquent\Relations\MorphMany;

trait HasPicture{

    public function updatePicture($image,$category,$optional =[]):Picture|null
    {
        $disk = Picture::disk();

        $available = [
            'preview'=>'previewPath',
            'thumbnail'=>'thumbnailPath'
        ];
        
        if($oldLogo=$this->picture()->where('category',$category)->get()->first())
        {
            foreach($optional as $data)
            {
                if(array_key_exists($data,$available))
                {
                    $disk->delete($oldLogo[$available[$data]]);
                }
            }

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

    public function picture():MorphMany
    {
        return $this->morphMany(Picture::class,'picturable');
    }

}