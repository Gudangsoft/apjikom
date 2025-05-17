<?php

namespace App\Http\Controllers\Super\Trash;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;


class RestoreTrash extends Controller
{
    public function __invoke(Request $request,$model,$id)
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

        $found = $modelclass::onlyTrashed()->findOrFail($id);

        return response()->noContent($found->restore()?204:200);
    }
}
