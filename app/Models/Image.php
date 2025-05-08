<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class Image extends Model
{
    /** @use HasFactory<\Database\Factories\ImageFactory> */
    use HasFactory,HasUlids;

    protected $guarded = [];

    protected static function boot()
    {
        parent::boot();

        static::creating(function($model){
            
            if(!$model->filename)
            {
                $model->filenameDefault($model);
            }

            if(!$model->upload_by)
            {
                $model->upload_by = Auth::user()->id;
            }

        });
    }

    /** Relations */

    public function imageable():MorphTo
    {
        return $this->morphTo();
    }

    /**Function */

    public function renameImage(string $filename) :bool
    {
        $exists = $this->query()
            ->type($this->attributes['imageable_id'], $this->attributes['imageable_type'])
            ->where('filename', $filename)
            ->where('id', '!=', $this->id)
            ->exists();
        
        if (!$exists) {
            return $this->update([
                'filename' => $filename,
                'updated_at' => now(),
            ]);
        }
        
        return false;
    }

    /**
     * @return \Illuminate\Filesystem\FilesystemAdapter
     */
    public static function disk()
    {
        return Storage::disk('assets');
    }

    /**
     * Kalo ada dalam satu detik user upload berkali-kali
     * berarti boot
     *  
     */

    public function filenameDefault($model) :void
    {
        $num = 1;
        $template = $model->filenameTemplate();
        
        $existingFilenames = $model->query()
            ->select('filename')
            ->type($model->imageable_id, $model->imageable_type)
            ->where('id','!=',$model->id)
            ->where('filename','LIKE',$template.'%')
            ->pluck('filename') 
            ->all();
        
        if(empty($existingFilenames))
        {
            $model->filename = $template.$num;
        }else
        {   
            do {
                $candidate = $template.$num;
                $num++;
            } while (in_array($candidate, $existingFilenames));
            
            $model->filename = $candidate;
        }
    }

    public function filenameTemplate():string
    {   
        $type = strtoupper(class_basename($this->imageable_type));

        return $type."_".date('Ymd_His')."_";
    }

    /** Scope Query */

    public function scopeType($query,$id,$type)
    {
        return $query->where('imageable_id',$id)
            ->where('imageable_type',$type);
    }

    /** Accessor & Mutators */

    public function getUrlAttribute()
    {
        return Image::disk()->url($this->path);
    }

    public function getThumbnailAttribute()
    {
        $name = 'thumb-'.basename($this->path);

        /** @var App\Models\User $user */
        $user = Auth::user();

        return Image::disk()->url($user->imagePath()."/$name");
    }
}
