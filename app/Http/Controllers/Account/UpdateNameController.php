<?php

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use App\Rules\FullName;
use Illuminate\Http\Request;

class UpdateNameController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        $validated = $request->validate([
            'name'=>['required','min:3','max:100',new FullName]
        ]);

        $code =  $request->user()?->updateName($validated['name']) ? 201 : 200;

        return response()->noContent($code);
        
    }
}
