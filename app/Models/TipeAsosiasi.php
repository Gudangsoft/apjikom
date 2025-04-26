<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TipeAsosiasi extends Model
{
    /** @use HasFactory<\Database\Factories\TipeAsosiasiFactory> */
    use HasFactory,HasUlids;

    protected $table = 'tipe_asosiasi';

    protected $fillable = ['nama'];

    protected $hidden = [
        'created_at',
        'updated_at'
    ];
}
