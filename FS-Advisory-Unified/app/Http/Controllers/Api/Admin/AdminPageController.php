<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\PageBlock;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminPageController extends Controller
{
    /**
     * List all pages for CMS management (including drafts).
     */
    public function index()
    {
        $pages = Page::with(['blocks' => function ($query) {
            $query->orderBy('order', 'asc');
        }])->orderBy('created_at', 'desc')->get();

        return response()->json([
            'success' => true,
            'data' => $pages,
        ]);
    }

    /**
     * Get single page for CMS Editor.
     */
    public function show(string $id)
    {
        $page = Page::with(['blocks' => function ($query) {
            $query->orderBy('order', 'asc');
        }])->find($id);

        if (!$page) {
            return response()->json([
                'success' => false,
                'message' => 'Page not found.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $page,
        ]);
    }

    /**
     * Create a new custom page from CMS.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255',
            'template' => 'nullable|string',
            'status' => 'nullable|in:Published,Draft',
            'blocks' => 'nullable|array',
            'meta_title' => 'nullable|string',
            'metaTitle' => 'nullable|string',
            'meta_description' => 'nullable|string',
            'metaDescription' => 'nullable|string',
            'meta_keywords' => 'nullable|string',
            'metaKeywords' => 'nullable|string',
            'canonical_url' => 'nullable|string',
            'canonicalUrl' => 'nullable|string',
        ]);

        $slug = !empty($validated['slug']) ? Str::slug($validated['slug']) : Str::slug($validated['title']);
        $id = 'custom-' . Str::slug($validated['title']) . '-' . time();

        $page = Page::create([
            'id' => $id,
            'page_name' => $request->input('page_name') ?: $validated['title'],
            'title' => $request->input('page_name') ?: $validated['title'],
            'slug' => $slug,
            'status' => $validated['status'] ?? 'Draft',
            'template' => $validated['template'] ?? 'Custom',
            'is_fixed' => false,
            'author' => $request->user() ? $request->user()->name : 'FS Administrator',
            'last_edited' => 'Just now',
            'meta_title' => $request->input('meta_title') ?? $request->input('metaTitle'),
            'meta_description' => $request->input('meta_description') ?? $request->input('metaDescription'),
            'meta_keywords' => $request->input('meta_keywords') ?? $request->input('metaKeywords'),
            'canonical_url' => (function() use ($request, $slug) {
                $rawCan = trim($request->input('canonical_url') ?? $request->input('canonicalUrl') ?? '');
                if (!empty($rawCan) && (str_contains($rawCan, 'localhost') || str_contains($rawCan, '127.0.0.1'))) {
                    $parsed = parse_url($rawCan);
                    $p = $parsed['path'] ?? '/';
                    return 'https://fsadvisory.ae' . ($p === '/' ? '/' : '/' . trim($p, '/'));
                }
                return $rawCan ?: ('https://fsadvisory.ae/' . ltrim($slug, '/'));
            })(),
        ]);

        if (!empty($validated['blocks']) && is_array($validated['blocks'])) {
            foreach ($validated['blocks'] as $idx => $blockData) {
                PageBlock::create([
                    'id' => $blockData['id'] ?? ($page->id . '-block-' . ($idx + 1)),
                    'page_id' => $page->id,
                    'type' => $blockData['type'] ?? 'section',
                    'section_key' => $blockData['sectionKey'] ?? ($blockData['section_key'] ?? null),
                    'is_visible' => $blockData['isVisible'] ?? ($blockData['is_visible'] ?? true),
                    'order' => $idx + 1,
                    'content' => $blockData['content'] ?? [],
                ]);
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Page created successfully.',
            'data' => $page->load('blocks'),
        ], 201);
    }

    /**
     * Save / Update full page and all its blocks from CMS editor.
     */
    public function update(Request $request, string $id)
    {
        $page = Page::find($id);

        if (!$page) {
            return response()->json([
                'success' => false,
                'message' => 'Page not found.',
            ], 404);
        }

        $validated = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'slug' => 'sometimes|required|string|max:255',
            'status' => 'sometimes|required|in:Published,Draft',
            'template' => 'sometimes|required|string',
            'blocks' => 'nullable|array',
            'meta_title' => 'nullable|string',
            'metaTitle' => 'nullable|string',
            'meta_description' => 'nullable|string',
            'metaDescription' => 'nullable|string',
            'meta_keywords' => 'nullable|string',
            'metaKeywords' => 'nullable|string',
            'canonical_url' => 'nullable|string',
            'canonicalUrl' => 'nullable|string',
        ]);

        if (isset($validated['title']) || $request->has('page_name')) {
            $pName = $request->input('page_name') ?: ($validated['title'] ?? $page->title);
            $page->title = $pName;
            $page->page_name = $pName;
        }
        if (isset($validated['slug'])) {
            $page->slug = Str::slug($validated['slug']);
        }
        if (isset($validated['status'])) {
            $page->status = $validated['status'];
        }
        if (isset($validated['template'])) {
            $page->template = $validated['template'];
        }
        if ($request->has('meta_title') || $request->has('metaTitle')) {
            $page->meta_title = $request->input('meta_title') ?? $request->input('metaTitle');
        }
        if ($request->has('meta_description') || $request->has('metaDescription')) {
            $page->meta_description = $request->input('meta_description') ?? $request->input('metaDescription');
        }
        if ($request->has('meta_keywords') || $request->has('metaKeywords')) {
            $page->meta_keywords = $request->input('meta_keywords') ?? $request->input('metaKeywords');
        }
        if ($request->has('canonical_url') || $request->has('canonicalUrl')) {
            $rawCan = trim($request->input('canonical_url') ?? $request->input('canonicalUrl') ?? '');
            if (!empty($rawCan) && (str_contains($rawCan, 'localhost') || str_contains($rawCan, '127.0.0.1'))) {
                $parsed = parse_url($rawCan);
                $p = $parsed['path'] ?? '/';
                $rawCan = 'https://fsadvisory.ae' . ($p === '/' ? '/' : '/' . trim($p, '/'));
            }
            $page->canonical_url = $rawCan ?: null;
        }
        $page->last_edited = 'Just now';
        $page->save();

        // Update blocks if provided
        if ($request->has('blocks') && is_array($request->input('blocks'))) {
            // Remove old blocks not present in request
            $incomingBlockIds = array_column($request->input('blocks'), 'id');
            PageBlock::where('page_id', $page->id)->whereNotIn('id', array_filter($incomingBlockIds))->delete();

            foreach ($request->input('blocks') as $idx => $blockData) {
                $blockId = $blockData['id'] ?? ($page->id . '-b-' . ($idx + 1));
                PageBlock::updateOrCreate(
                    ['id' => $blockId],
                    [
                        'page_id' => $page->id,
                        'type' => $blockData['type'] ?? 'section',
                        'section_key' => $blockData['sectionKey'] ?? ($blockData['section_key'] ?? null),
                        'is_visible' => $blockData['isVisible'] ?? ($blockData['is_visible'] ?? true),
                        'order' => $idx + 1,
                        'content' => $blockData['content'] ?? [],
                    ]
                );
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Page updated successfully.',
            'data' => $page->load('blocks'),
        ]);
    }

    /**
     * Delete page (Checks is_fixed restriction).
     */
    public function destroy(string $id)
    {
        $page = Page::find($id);

        if (!$page) {
            return response()->json([
                'success' => false,
                'message' => 'Page not found.',
            ], 404);
        }

        if ($page->is_fixed) {
            return response()->json([
                'success' => false,
                'message' => 'Core fixed website pages cannot be deleted.',
            ], 422);
        }

        $page->delete();

        return response()->json([
            'success' => true,
            'message' => 'Page deleted successfully.',
        ]);
    }

    /**
     * Update page status toggle (Published / Draft).
     */
    public function updateStatus(Request $request, string $id)
    {
        $page = Page::find($id);

        if (!$page) {
            return response()->json([
                'success' => false,
                'message' => 'Page not found.',
            ], 404);
        }

        $validated = $request->validate([
            'status' => 'required|in:Published,Draft',
        ]);

        $page->status = $validated['status'];
        $page->last_edited = 'Just now';
        $page->save();

        return response()->json([
            'success' => true,
            'message' => "Page status updated to {$page->status}.",
            'data' => $page,
        ]);
    }
}
