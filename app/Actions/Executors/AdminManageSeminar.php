<?php

namespace App\Actions\Executors;

use App\Models\User;
use Illuminate\Http\Request;

class AdminManageSeminar{

    public function seminarPage(Request $request,User $user,$menu)
    {
        return view('admin.profiles')->with('menu',$menu);
    }

}