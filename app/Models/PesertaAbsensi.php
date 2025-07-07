<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;

class PesertaAbsensi extends Model
{
    use HasUlids;

    protected $table = 'peserta_absensi';

    protected $guarded=[];
}
