<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class FileUploadController extends Controller
{
    public function upload(Request $request)
    {
        $request->validate([
            'file' => 'required|file|max:102400', // 100MB max
        ]);

        $file = $request->file('file');
        $uuid = (string) Str::uuid();
        $extension = $file->getClientOriginalExtension();
        $filename = $uuid . '.' . $extension;
        $path = 'uploads/' . $filename;

        Storage::disk('s3')->put($path, file_get_contents($file), 'public');

        $url = Storage::disk('s3')->url($path);

        return response()->json([
            'uuid' => $uuid,
            'name' => $file->getClientOriginalName(),
            'originalUrl' => $url,
            'cdnUrl' => $url,
            'mimeType' => $file->getMimeType(),
            'size' => $file->getSize(),
        ]);
    }
}
