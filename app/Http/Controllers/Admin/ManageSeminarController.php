<?php

namespace App\Http\Controllers\Admin;

use App\Actions\Executors\AdminManageSeminar;
use App\Facades\Action;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class ManageSeminarController extends AdminRoot
{
    public function create(Request $request,User $user)
    {
        $menu = $this->menu();

        return Action::to([AdminManageSeminar::class,'seminarPage'],[$request,$user,$menu]);
    }
}
