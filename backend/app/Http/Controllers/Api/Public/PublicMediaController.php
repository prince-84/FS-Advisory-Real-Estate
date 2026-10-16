<?php

namespace App\Http\Controllers\Api\Public;

use App\Http\Controllers\Controller;
use App\Models\MediaFile;
use Illuminate\Http\Request;

class PublicMediaController extends Controller
{
    public function index()
    {
        $media = MediaFile::orderBy('created_at', 'desc')->get();
        return response()->json([
            'success' => true,
            'data' => $media,
        ]);
    }
}
