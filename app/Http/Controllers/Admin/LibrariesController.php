<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LibrariesController extends Controller
{
    public function index(Request $request)
    {
        /** @var App\Models\User $user */
        $user = Auth::user();

        $images = $user->image()
            ->select(['id', 'path'])
            ->latest()
            ->paginate($request->limitPage());

        $images->getCollection()->transform(function ($data) {
            $data->path = $data->url;
            $data->thumbnail = $data->urlThumbnail;
            return $data;
        });

        return response()->json($images);
    }
}
