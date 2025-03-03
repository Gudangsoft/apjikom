<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    protected $guarded =[];

    public function roleId(string $role){

        return $this->where(['name'=>$role])->first()->id ?? null;
        
    }
}
