<?php

namespace App\Models;

use App\Http\Requests\AsosiasiRequest;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Asosiasi extends Model
{
    /** @use HasFactory<\Database\Factories\AsosiasiFactory> */
    use HasFactory,HasUlids;

    protected $table = 'asosiasi';

    protected $guarded = [];

    protected $hidden = [
        'created_at',
        'updated_at',
        'deleted_at'
    ];

    public function generateCode()
    {
        return  'AS'.fake()->randomNumber(8,true);
    }

    public function createAsosiasi(AsosiasiRequest $data)
    {
        $value = $data->validDataKey();

        $value['kode']=$this->generateCode();

        $value['created_by']=request()->user()->id;

        return $this->create($value);
    }

    public function tipeAsosiasi() : BelongsTo
    {
        return $this->belongsTo(TipeAsosiasi::class,'tipe_asosiasi_id');
    }

    public function user() :BelongsTo
    {
        return $this->belongsTo(User::class,'created_by');
    }

    public function image():MorphMany
    {
        return $this->morphMany(Image::class,'imageable');
    }

    public function savedImage($path)
    {
        $this->image()->create([
            'path'=>$path,
            'upload_by'=>auth()->user()->id
        ]);

        return $this;
    }

    public function imagePath()
    {
        return 'asosiasi/'.$this->id;
    }
}
