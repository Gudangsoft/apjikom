<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;

class WebConfiguration extends Model
{
    use HasUlids;

    protected $table='web_configuration';

    protected $guarded = [];

    protected $hidden = [
        'id',
        'created_at',
        'updated_at',
        'deleted_at'
    ];

    public function getRouteKeyName():string
    {
        return 'key';
    }

    /** function */

    public function get($key):?string
    {
        $config = $this->where('key',$key)->first();

        return $config ? $config->value : null;

    }
}
