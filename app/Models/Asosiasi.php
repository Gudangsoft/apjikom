<?php

namespace App\Models;

use App\Contracts\HasActivityRecordInterface;
use App\Contracts\HasImage;
use App\Facades\Utils;
use App\Logging\HasActivityRecord;
use App\Traits\HasTextEditor;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Facades\Auth;

class Asosiasi extends Model implements HasActivityRecordInterface,HasImage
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

    public function user() :BelongsTo
    {
        return $this->belongsTo(User::class,'created_by');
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

    /** Scope Query */

    public function scopeSearch($query,$key)
    {
        return $query->where('nama','like','%'.$key.'%');
    }

    /** Function */

    public function updateLogo($image):?string
    {
        $disk = Image::disk();
        
        /** @var App\Models\User $user */
        $user= Auth::user();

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

        if(!$saved)return null;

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
