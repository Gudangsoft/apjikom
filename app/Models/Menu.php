<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{

    use HasUlids;
    
    protected $table = 'menu';

    protected $guarded = [];

    protected $hidden = [
        'created_at',
        'updated_at'
    ];

    public function children()
    {
        return $this->hasMany(Menu::class,'parent_id')->orderBy('sort_order');
    }

}
