<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class LibrariesController extends Controller
{
    public function index(Request $request)
    {
        /** @var App\Models\User $user */
        $user = Auth::user();

        /** @var \Illuminate\Filesystem\FilesystemAdapter $disk */
        $disk = Storage::disk('assets');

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
