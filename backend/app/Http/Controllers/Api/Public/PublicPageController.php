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
        
        // In preview mode or if not strictly production, allow viewing drafts
        if (!$request->has('preview')) {
            $query->where('status', 'Published');
        }

        $page = $query->with(['blocks' => function ($q) {
            $q->orderBy('order', 'asc');
        }])->first();

        if (!$page) {
            // Also fallback check without published constraint for editor preview
            $page = Page::where('slug', $slug)->with(['blocks' => function ($q) {
                $q->orderBy('order', 'asc');
            }])->first();

            if (!$page) {
                return response()->json([
                    'success' => false,
                    'message' => 'Page not found.',
                ], 404);
            }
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
