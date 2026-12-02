<?php

namespace App\Http\Controllers\Api\Public;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\Http\Request;

class PublicPageController extends Controller
{
    /**
     * List all published pages (Read-only for frontend).
     */
    public function index()
    {
        $pages = Page::where('status', 'Published')
            ->with(['blocks' => function ($query) {
                $query->orderBy('order', 'asc');
            }])
            ->get();

        return response()->json([
            'success' => true,
            'data' => $pages,
        ]);
    }

    /**
     * Get single published page by slug (Read-only for frontend).
     */
    public function showBySlug(Request $request, string $slug)
    {
        $query = Page::where('slug', $slug);
        
        // Only allow viewing Draft pages if explicit preview parameter is provided (e.g. from CMS preview mode: ?preview=true)
        $isPreview = $request->boolean('preview') || $request->get('preview') === 'true' || $request->get('preview') === '1';
        if (!$isPreview) {
            $query->where('status', 'Published');
        }

        $page = $query->with(['blocks' => function ($q) {
            $q->orderBy('order', 'asc');
        }])->first();

        if (!$page) {
            return response()->json([
                'success' => false,
                'message' => 'Page not found or is currently not published.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $page,
        ]);
    }

    /**
     * Get published page by template (e.g. Home, Services, About, etc.).
     */
    public function showByTemplate(string $template)
    {
        $page = Page::where('template', $template)
            ->where('status', 'Published')
            ->with(['blocks' => function ($query) {
                $query->orderBy('order', 'asc');
            }])
            ->first();

        if (!$page) {
            return response()->json([
                'success' => false,
                'message' => "Page with template '{$template}' not found.",
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $page,
        ]);
    }
}
