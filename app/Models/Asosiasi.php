<?php

namespace App\Models;

use App\Contracts\HasActivityRecordInterface;
use App\Http\Requests\AsosiasiRequest;
use App\Logging\HasActivityRecord;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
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

    /** Function */

    public function logPath()
    {
        $path = "asosiasi/$this->id";

        return storage_path('app/logs/'.$path.'/laravel.log');
    }

    public function generateCode()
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

    public function savedImage($path)
    {
        $this->image()->create([
            'path'=>$path,
            'upload_by'=>Auth::user()->id
        ]);

        return $this;
    }

    public function imagePath()
    {
        return 'asosiasi/'.$this->id;
    }
}
