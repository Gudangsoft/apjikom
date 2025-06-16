<?php

namespace App\Traits;

use App\Facades\Utils;
use App\Models\Picture;
use Illuminate\Database\Eloquent\Relations\MorphMany;

trait HasPicture{

    public function updatePictureString($content,$filename,$category,$optional=[])
    {
        $disk = Picture::disk();

        $available = [
            'preview'=>'previewPath',
            'thumbnail'=>'thumbnailPath'
        ];

        if($oldData=$this->picture()->where('category',$category)->get()->first())
        {
            foreach($optional as $data)
            {
                if(array_key_exists($data,$available))
                {
                    $disk->delete($oldData[$available[$data]]);
                }
            }

            $disk->delete($oldData->path);

            $oldData->delete();
        }

        $path = Utils::saveGraphicToAsset($content,$this->storagePath(),$filename);

        if(!$path)return null;

        $saved = $this->picture()->create([
            'category'=>$category,
            'path'=>$path,
        ]);

        return $saved->exists ? $saved : null;
    }

    public function updatePicture($image,$category,$optional =[]):Picture|null
    {
        $disk = Picture::disk();

        $available = [
            'preview'=>'previewPath',
            'thumbnail'=>'thumbnailPath'
        ];
        
        if($oldData=$this->picture()->where('category',$category)->get()->first())
        {
            foreach($optional as $data)
            {
                if(array_key_exists($data,$available))
                {
                    $disk->delete($oldData[$available[$data]]);
                }
            }

            $disk->delete($oldData->path);

            $oldData->delete();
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