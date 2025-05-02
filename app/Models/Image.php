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

    public function imageable():MorphTo
    {
        return $this->morphTo();
    }

    /**Function */

    protected function disk()
    {
        /** @var \Illuminate\Filesystem\FilesystemAdapter $disk */
        $disk = Storage::disk('assets');

        return $disk;
    }

    /** Accessor & Mutators */

    public function getUrlAttribute()
    {
        return $this->disk()->url($this->path);
    }

    public function getThumbnailAttribute()
    {
        $name = 'thumb-'.basename($this->path);

        /** @var App\Models\User $user */
        $user = Auth::user();

        return $this->disk()->url($user->imagePath()."/$name");
    }
}
