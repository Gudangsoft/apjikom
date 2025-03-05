<?php

namespace App\Models;

use App\Utils\ActionablePermission;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;

class Role extends Model implements ActionablePermission
{
    use HasUlids;

    protected $guarded =[];

    public function roleId(string $role){

        return $this->where(['name'=>$role])->first()->id ?? null;
        
    }

    public function typeRole(string $role)
    {
        return $this->where(['name'=>$role])->first() ?? null;
    }

    public function getID()
    {
        return $this->id;

    }
}
