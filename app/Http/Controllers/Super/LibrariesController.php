<?php

namespace App\Http\Controllers\Super;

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
            $data->thumbnail = $data->urlThumbnail;
            $data->path = $data->url;
            return $data;
        });
        return response()->json($images);
    }
}
