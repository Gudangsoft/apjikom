<?php

namespace App\Models;

use App\Contracts\ActivityRecordable;
use App\Contracts\Imageable;
use App\Facades\Utils;
use App\Traits\HasActivityRecord;
use App\Traits\HasTextEditor;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Asosiasi extends Model implements ActivityRecordable,Imageable
{
    /** @use HasFactory<\Database\Factories\AsosiasiFactory> */
    use HasFactory,HasUlids,HasActivityRecord,HasTextEditor;

    protected $table = 'asosiasi';

    protected $guarded = [];

    protected $hidden = [
        'takeLogo',
        'tipeAsosiasi',
        'created_at',
        'updated_at',
        'deleted_at'
    ];

    protected static $logEvents=['created','updated'];

    /** Relationship */

    public function log(): MorphMany
    {
        return $this->morphMany(ActivityRecord::class,'subject');
    }

    public function image():MorphMany
    {
        return $this->morphMany(Image::class,'imageable');
    }

    public function tipeAsosiasi() : BelongsTo
    {
        return $this->belongsTo(TipeAsosiasi::class,'tipe_asosiasi_id');
    }

    public function takeLogo():HasOne
    {
        return $this->hasOne(Image::class,'id','logo');
    }

    public function account()
    {
        return $this->belongsToMany(Account::class,'member_asosiasi','account_id','asosiasi_id')
                        ->withPivot('validate_at');
    }

    /** Scope Query */

    public function scopeSearch($query,$key)
    {
        return $query->where('nama','like','%'.$key.'%');
    }

    /** Function */

    public function updateLogo($image):?string
    {
        $disk = Image::disk();

        if($oldLogo=$this->takeLogo()->first())
        {
            $disk->delete($oldLogo->path);

            $oldLogo->delete();
        }

        $path = Utils::saveImageToAsset($image,$this->imagePath());

        if(!$path)return null;
        
        $saved = $this->image()->create([
            'category'=>'logo',
            'path'=>$path,
        ]);

        if(!$saved->exists)return null;

        $update = $this->update([
            'logo'=>$saved->id
        ]);

        return $update ? $disk->url($path) :null;

    }

    public function logPath():string
    {
        $path = "asosiasi/$this->id";

        return storage_path('app/logs/'.$path.'/laravel.log');
    }

    public function createAsosiasi(array $data)
    {
        $data['kode']=Utils::codeGenerator('AS');
        
        return $this->create($data);
    }

    public function imagePath():string
    {
        return 'asosiasi/'.$this->id;
    }
}
