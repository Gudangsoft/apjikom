<?php

namespace App\Http\Controllers\Super\Trash;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ListTrash extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request,$model)
    {
        $allowedModel = ['asosiasi','sempro'];

        if(!in_array($model,$allowedModel))
        {
            return response()->noContent(404);
        }
        
        $modelclass = 'App\\Models\\'.Str::studly($model);

        if(!class_exists($modelclass))
        {
            return response()->noContent(404);
        }

        $data=$modelclass::query()
                ->onlyTrashed()
                ->latest()
                ->paginate($request->limitPage());

        return response()->json($data);
                
    }
}
