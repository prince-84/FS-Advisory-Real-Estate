<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\MediaFile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminMediaController extends Controller
{
    public function index()
    {
        $media = MediaFile::orderBy('created_at', 'desc')->get();
        return response()->json([
            'success' => true,
            'data' => $media,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:jpeg,png,jpg,gif,svg,webp,pdf|max:10240',
        ]);

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $filename = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
            
            // Store in storage/app/public/media
            $path = $file->storeAs('media', $filename, 'public');
            $url = Storage::disk('public')->url($path);
            
            $bytes = $file->getSize();
            $formattedSize = $bytes >= 1048576 
                ? number_format($bytes / 1048576, 1) . ' MB' 
                : number_format($bytes / 1024, 0) . ' KB';

            $mediaFile = MediaFile::create([
                'id' => 'med-' . time() . '-' . Str::random(5),
                'name' => $file->getClientOriginalName(),
                'url' => $url,
                'size' => $formattedSize,
                'type' => strtoupper($file->getClientOriginalExtension()),
                'uploaded_at' => 'Just now',
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Media file uploaded successfully.',
                'data' => $mediaFile,
            ], 201);
        }

        return response()->json([
            'success' => false,
            'message' => 'No file uploaded.',
        ], 400);
    }

    public function destroy(string $id)
    {
        $media = MediaFile::find($id);
        if ($media) {
            $parsedPath = parse_url($media->url, PHP_URL_PATH);
            if ($parsedPath && str_contains($parsedPath, '/storage/media/')) {
                $filename = basename($parsedPath);
                Storage::disk('public')->delete('media/' . $filename);
            }
            $media->delete();
        }
        return response()->json([
            'success' => true,
            'message' => 'Media deleted successfully.',
        ]);
    }
}
