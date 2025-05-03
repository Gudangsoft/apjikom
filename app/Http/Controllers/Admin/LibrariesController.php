<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Image;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LibrariesController extends Controller
{
    public function index(Request $request)
    {
        /** @var App\Models\User $user */
        $user = Auth::user();

        $disk = Image::disk();

        $images = $user->image()
            ->select(['id', 'path'])
            ->latest()
            ->paginate($request->limitPage());

        $images->getCollection()->transform(function ($data) use ($disk) {
            $data->path = $disk->url($data->path);
            $data->thumbnail = $disk->url($data->thumbnail);
            return $data;
        });

        return response()->json($images);
    }
}
