<?php

namespace App\Models;

use App\Contracts\HasActivityRecordInterface;
use App\Facades\Utils;
use App\Http\Requests\AsosiasiRequest;
use App\Logging\HasActivityRecord;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Facades\Auth;

class Asosiasi extends Model implements HasActivityRecordInterface
{
    /** @use HasFactory<\Database\Factories\AsosiasiFactory> */
    use HasFactory,HasUlids,HasActivityRecord;

    protected $table = 'asosiasi';

    protected $guarded = [];

    protected $hidden = [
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
            'upload_by'=>$user->id
        ]);

        if(!$saved)return null;

        $update = $this->update([
            'logo'=>$saved->id
        ]);

        return $update ? $disk->url($path) :null;

    }

    public function checkImageDeskripsi(array $links)
    {
        $images = $this->image()->select(['id','path'])->where('category','deskripsi')->get();
        
        if($images->count())
        {
            $path = $images->pluck('path')->toArray();

            $foundMissing =$this->findMissingImage($links,$path);
                    
            if($foundMissing)
            {
                $id = $images->filter(function($data)use($foundMissing){
                        return in_array($data['path'],$foundMissing);
                })->pluck('id')->toArray();

                $this->image()->whereIn('id',$id)->delete();

                Image::disk()->delete($foundMissing);
            } 

            $foundMatch = $this->findMatchImage($links,$path);

            if(!$foundMatch)
            {
                $this->deleteImageIfExists();
            }            
        }
    }

    protected function findMatchImage(array $links,array $images)
    {
        $lists = array_map(fn($image) => "/assets/".$image,$images);

        $matches = array_filter($links, function($link) use ($lists) {
            $path = parse_url($link, PHP_URL_PATH);
            return in_array($path, $lists);
        });

        if ($matches) {
            $matchedPaths = array_map(fn($link) => parse_url($link, PHP_URL_PATH), $matches);
            
            return array_map(fn($path) => preg_replace('/^\/assets\//', '', $path), $matchedPaths);
        }

    }

    public function deleteImageIfExists()
    {
        $images = $this->image()->select(['id','path'])->where('category','deskripsi')->get();
        
        if($images->count())
        {
            $id = $images->pluck('id')->toArray();

            $this->image()->whereIn('id',$id)->delete();

            $images->map(function($data){
                Image::disk()->delete($data['path']);
            });
        }
    }

    protected function findMissingImage(array $links,array $images):array
    {
        $lists = array_map(fn($image) => "/assets/".$image,$images);
        
        $matches = array_filter($links, function($link) use ($lists) {
            $path = parse_url($link, PHP_URL_PATH);
            return in_array($path, $lists);
        });
        
        if ($matches) {
            $matchedPaths = array_map(fn($link) => parse_url($link, PHP_URL_PATH), $matches);
            $notMatched = array_diff($lists, $matchedPaths);
            
            return array_map(fn($path) => preg_replace('/^\/assets\//', '', $path), $notMatched);
        }
        
        return [];   
    }

    public function logPath():string
    {
        $path = "asosiasi/$this->id";

        return storage_path('app/logs/'.$path.'/laravel.log');
    }

    public function generateCode():string
    {
        return  'AS'.fake()->randomNumber(8,true);
    }

    public function createAsosiasi(AsosiasiRequest $data)
    {
        $value = $data->validated();

        change_key($value,'tipe_asosiasi','tipe_asosiasi_id');

        $value['kode']=$this->generateCode();
        
        return $this->create($value);
    }

    public function savedImage($path,?string $category=null)
    {
        $data = [
            'path'=>$path,
            'upload_by'=>Auth::user()->id
        ];

        if($category)
        {
            $data['category']=$category;
        }

        $this->image()->create($data);

        return $this;
    }

    public function imagePath():string
    {
        return 'asosiasi/'.$this->id;
    }
}
