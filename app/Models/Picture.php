<?php

namespace App\Models;

use App\Facades\Utils;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Facades\Auth;

class Picture extends Model
{
    public const THUMBNAIL ='thumb-';
    public const PREVIEW ='preview-';

    use HasUlids,HasFactory;

    protected $guarded = [];

    protected $visible = [
        'id',
        'path'
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function($model){
            
            if(!$model->upload_by)
            {
                $model->upload_by = Auth::user()->id;
            }
        });
    }

    /** Relations */

    public function picturable():MorphTo
    {
        return $this->morphTo();
    }

    /** Function */

    /**
     * @return \Illuminate\Filesystem\FilesystemAdapter
     */
    public static function disk()
    {
        return Utils::assets();
    }


    /** Accessor & Mutators */

    public function getUrlAttribute()
    {
        return Picture::disk()->url($this->path);
    }

    public function getUrlPreviewAttribute()
    {
        return Picture::disk()->url($this->previewPath);
    }

    public function getUrlThumbnailAttribute()
    {
        return Picture::disk()->url($this->thumbnailPath);
    }

    public function getThumbnailPathAttribute()
    {
        return dirname($this->path).DIRECTORY_SEPARATOR.self::THUMBNAIL.basename($this->path);
    }

    public function getPreviewPathAttribute()
    {
        return dirname($this->path).DIRECTORY_SEPARATOR.self::PREVIEW.basename($this->path);
    }
}
